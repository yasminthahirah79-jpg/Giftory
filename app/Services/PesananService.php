<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\KartuUcapan;
use App\Models\Pembayaran;
use App\Models\Penawaran;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatus;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Seluruh perubahan status pesanan, pembayaran, dan pengiriman lewat service ini.
 * Setiap transisi berjalan dalam transaksi database (dengan lockForUpdate) dan dicatat
 * ke tabel riwayat_status. Status pesanan, pembayaran, dan pengiriman dikelola terpisah.
 */
class PesananService
{
    // Status pesanan (kolom pesanan.status)
    public const DIAJUKAN = 'Diajukan';
    public const DITINJAU = 'Ditinjau';
    public const MENUNGGU_PERSETUJUAN = 'Menunggu Persetujuan';
    public const DISETUJUI = 'Disetujui';
    public const DIPRODUKSI = 'Diproduksi';
    public const SIAP_DIKIRIM = 'Siap Dikirim';
    public const DIKIRIM = 'Dikirim';
    public const SELESAI = 'Selesai';
    public const DIBATALKAN = 'Dibatalkan';

    // Status pembayaran (kolom pembayaran.status_pembayaran)
    public const BAYAR_MENUNGGU = 'Menunggu Pembayaran';
    public const BAYAR_VERIFIKASI = 'Menunggu Verifikasi';
    public const BAYAR_BERHASIL = 'Berhasil';
    public const BAYAR_DITOLAK = 'Ditolak';

    /** Status yang masih boleh dibatalkan oleh Customer (selama pembayaran belum terverifikasi). */
    public const BISA_BATAL_CUSTOMER = [self::DIAJUKAN, self::DITINJAU, self::MENUNGGU_PERSETUJUAN];

    /** Status yang masih boleh dibatalkan oleh Admin. */
    public const BISA_BATAL_ADMIN = [self::DIAJUKAN, self::DITINJAU, self::MENUNGGU_PERSETUJUAN, self::DISETUJUI];

    // ------------------------------------------------------------------ pembuatan

    /** Pesanan hampers siap pakai: harga tetap, TANPA penawaran. Langsung berstatus Disetujui (menunggu pembayaran). */
    public function buatReady(User $user, Produk $produk, array $data): Pesanan
    {
        if (! $produk->is_active) {
            throw new DomainException(__('This product is not available.'));
        }

        return DB::transaction(function () use ($user, $produk, $data) {
            $jumlah = max(1, (int) $data['jumlah']);

            $pesanan = Pesanan::create([
                'user_id' => $user->id,
                'id_kategori' => $data['id_kategori'] ?? null,
                'jenis_pesanan' => 'ready',
                'tanggal_pesanan' => now()->toDateString(),
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? null,
                'nama_penerima' => $data['nama_penerima'],
                'no_telepon_penerima' => $data['no_telepon_penerima'] ?? null,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan' => $data['catatan'] ?? null,
                'status' => self::DISETUJUI,
                'harga_final' => $produk->harga * $jumlah,
            ]);

            DetailPesanan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_produk' => $produk->id_produk,
                'jumlah' => $jumlah,
                'harga_satuan' => $produk->harga,
            ]);

            $this->simpanKartu($pesanan, $data);
            $this->log($pesanan, 'pesanan', self::DISETUJUI, 'Pesanan hampers siap pakai dibuat. Menunggu pembayaran.', $user);

            return $pesanan;
        });
    }

    /** Permintaan custom hampers: harus melalui penawaran harga Admin. */
    public function buatCustom(User $user, array $data): Pesanan
    {
        return DB::transaction(function () use ($user, $data) {
            $pesanan = Pesanan::create([
                'user_id' => $user->id,
                'id_kategori' => $data['id_kategori'] ?? null,
                'jenis_pesanan' => 'custom',
                'tanggal_pesanan' => now()->toDateString(),
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? null,
                'nama_penerima' => $data['nama_penerima'],
                'no_telepon_penerima' => $data['no_telepon_penerima'] ?? null,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan' => $data['catatan'] ?? null,
                'status' => self::DIAJUKAN,
                'harga_final' => null,
            ]);

            $detail = DetailPesanan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_produk' => null,
                'id_kemasan' => $data['id_kemasan'],
                'jumlah' => max(1, (int) ($data['jumlah'] ?? 1)),
                'harga_satuan' => null,
            ]);

            foreach ($data['isi'] as $idHadiah => $qty) {
                if ((int) $qty > 0) {
                    $detail->detailIsiCustom()->create(['id_hadiah' => $idHadiah, 'jumlah' => (int) $qty]);
                }
            }

            $this->simpanKartu($pesanan, $data);
            $this->log($pesanan, 'pesanan', self::DIAJUKAN, 'Permintaan custom hampers dikirim.', $user);

            return $pesanan;
        });
    }

    /** Customer mengubah detail permintaan custom — hanya selama masih berstatus Diajukan. */
    public function ubahDetailCustom(Pesanan $pesanan, User $customer, array $data): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($customer, $data) {
            $this->pastikanCustom($p);
            $this->pastikanStatus($p, [self::DIAJUKAN]);
            $p->update([
                'id_kategori' => $data['id_kategori'] ?? null,
                'tanggal_dibutuhkan' => $data['tanggal_dibutuhkan'] ?? null,
                'nama_penerima' => $data['nama_penerima'],
                'no_telepon_penerima' => $data['no_telepon_penerima'] ?? null,
                'alamat_pengiriman' => $data['alamat_pengiriman'],
                'catatan' => $data['catatan'] ?? null,
            ]);
            $p->detailPesanan()->first()?->update(['jumlah' => max(1, (int) $data['jumlah'])]);
            if (! empty($data['isi_ucapan'])) {
                $p->kartuUcapan()->updateOrCreate(['id_pesanan' => $p->id_pesanan], [
                    'nama_penerima' => $data['kartu_nama_penerima'] ?? $data['nama_penerima'],
                    'isi_ucapan' => $data['isi_ucapan'],
                    'nama_pengirim' => $data['nama_pengirim'] ?? null,
                ]);
            } else {
                $p->kartuUcapan()->delete();
            }
            $this->log($p, 'pesanan', self::DIAJUKAN, 'Customer mengubah detail permintaan.', $customer);
        });
    }

    // ------------------------------------------------------------------ penawaran (custom)

    public function tinjau(Pesanan $pesanan, User $admin): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($admin) {
            $this->pastikanCustom($p);
            $this->pastikanStatus($p, [self::DIAJUKAN]);
            $p->update(['status' => self::DITINJAU]);
            $this->log($p, 'pesanan', self::DITINJAU, 'Permintaan sedang ditinjau Admin.', $admin);
        });
    }

    public function kirimPenawaran(Pesanan $pesanan, User $admin, float $harga, ?string $catatan, ?string $estimasiSelesai = null): Penawaran
    {
        return DB::transaction(function () use ($pesanan, $admin, $harga, $catatan, $estimasiSelesai) {
            $p = $this->locked($pesanan);
            $this->pastikanCustom($p);
            $this->pastikanStatus($p, [self::DIAJUKAN, self::DITINJAU]);
            if ($harga <= 0) {
                throw new DomainException(__('The quotation price must be greater than zero.'));
            }

            $versi = (int) $p->penawaran()->max('versi') + 1;
            $penawaran = $p->penawaran()->create([
                'versi' => $versi,
                'harga_total' => $harga,
                'estimasi_selesai' => $estimasiSelesai,
                'catatan_admin' => $catatan,
            ]);

            $p->update(['status' => self::MENUNGGU_PERSETUJUAN]);
            $this->log($p, 'pesanan', self::MENUNGGU_PERSETUJUAN, "Penawaran versi {$versi} dikirim ke Customer.", $admin);

            return $penawaran;
        });
    }

    /** Customer menanggapi penawaran: setuju | tolak | revisi. */
    public function tanggapiPenawaran(Pesanan $pesanan, User $customer, string $aksi, ?string $catatan): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($customer, $aksi, $catatan) {
            $this->pastikanCustom($p);
            $this->pastikanStatus($p, [self::MENUNGGU_PERSETUJUAN]);

            $penawaran = $p->penawaran()->orderByDesc('versi')->first();
            if (! $penawaran) {
                throw new DomainException(__('There is no quotation to respond to.'));
            }
            $penawaran->update(['tanggal_respon' => now(), 'catatan_customer' => $catatan]);

            match ($aksi) {
                'setuju' => $this->setujui($p, $penawaran, $customer),
                'tolak' => $this->batalkanInternal($p, $customer, 'Customer menolak penawaran.'),
                'revisi' => $this->revisi($p, $customer, $catatan),
                default => throw new DomainException(__('Unknown action.')),
            };
        });
    }

    private function setujui(Pesanan $p, Penawaran $penawaran, User $by): void
    {
        $p->update(['status' => self::DISETUJUI, 'harga_final' => $penawaran->harga_total]);
        $this->log($p, 'pesanan', self::DISETUJUI, 'Customer menyetujui penawaran. Menunggu pembayaran.', $by);
    }

    private function revisi(Pesanan $p, User $by, ?string $catatan): void
    {
        if (blank($catatan)) {
            throw new DomainException(__('Please describe the revision you need.'));
        }
        $p->update(['status' => self::DITINJAU]);
        $this->log($p, 'pesanan', self::DITINJAU, 'Customer meminta revisi penawaran: '.$catatan, $by);
    }

    // ------------------------------------------------------------------ pembayaran

    /** Customer mengunggah bukti pembayaran 100% dari total tagihan (manual, tanpa payment gateway). */
    public function kirimBukti(Pesanan $pesanan, User $customer, string $metode, UploadedFile $bukti, ?string $namaPengirim = null, ?string $waktuBayar = null): Pembayaran
    {
        return DB::transaction(function () use ($pesanan, $customer, $metode, $bukti, $namaPengirim, $waktuBayar) {
            $p = $this->locked($pesanan);
            $this->pastikanStatus($p, [self::DISETUJUI]);
            if ($p->harga_final === null) {
                throw new DomainException(__('The order has no final price yet.'));
            }

            $bayar = $p->pembayaran;
            if ($bayar && ! in_array($bayar->status_pembayaran, [self::BAYAR_MENUNGGU, self::BAYAR_DITOLAK], true)) {
                throw new DomainException(__('A payment proof has already been submitted for this order.'));
            }

            $path = $bukti->store('bukti-pembayaran', 'local');
            if ($bayar?->bukti_pembayaran) {
                Storage::disk('local')->delete($bayar->bukti_pembayaran);
            }

            $bayar = Pembayaran::updateOrCreate(
                ['id_pesanan' => $p->id_pesanan],
                [
                    'metode_pembayaran' => $metode,
                    'jumlah' => $p->harga_final,
                    'bukti_pembayaran' => $path,
                    'nama_pengirim' => $namaPengirim,
                    'waktu_pembayaran' => $waktuBayar ?: now(),
                    'status_pembayaran' => self::BAYAR_VERIFIKASI,
                    'catatan_verifikasi' => null,
                    'waktu_verifikasi' => null,
                ]
            );

            $this->log($p, 'pembayaran', self::BAYAR_VERIFIKASI, 'Bukti pembayaran diunggah ('.strtoupper($metode).').', $customer);

            return $bayar;
        });
    }

    public function verifikasiPembayaran(Pesanan $pesanan, User $admin, bool $terima, ?string $catatan): Pembayaran
    {
        return DB::transaction(function () use ($pesanan, $admin, $terima, $catatan) {
            $p = $this->locked($pesanan);
            $this->pastikanStatus($p, [self::DISETUJUI]);

            $bayar = $p->pembayaran;
            if (! $bayar || $bayar->status_pembayaran !== self::BAYAR_VERIFIKASI) {
                throw new DomainException(__('There is no payment waiting for verification.'));
            }
            if (! $terima && blank($catatan)) {
                throw new DomainException(__('Please give a reason for rejecting the payment.'));
            }

            $status = $terima ? self::BAYAR_BERHASIL : self::BAYAR_DITOLAK;
            $bayar->update([
                'status_pembayaran' => $status,
                'catatan_verifikasi' => $catatan,
                'waktu_verifikasi' => now(),
            ]);
            $this->log($p, 'pembayaran', $status, $terima ? 'Pembayaran diverifikasi Admin.' : 'Pembayaran ditolak: '.$catatan, $admin);

            return $bayar;
        });
    }

    // ------------------------------------------------------------------ produksi & pengiriman

    /** Produksi HANYA boleh dimulai setelah pembayaran terverifikasi. */
    public function mulaiProduksi(Pesanan $pesanan, User $admin): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($admin) {
            $this->pastikanStatus($p, [self::DISETUJUI]);
            if ($p->pembayaran?->status_pembayaran !== self::BAYAR_BERHASIL) {
                throw new DomainException(__('Production can only start after the payment is verified.'));
            }
            $p->update(['status' => self::DIPRODUKSI]);
            $this->log($p, 'pesanan', self::DIPRODUKSI, 'Produksi dimulai.', $admin);
        });
    }

    public function siapKirim(Pesanan $pesanan, User $admin): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($admin) {
            $this->pastikanStatus($p, [self::DIPRODUKSI]);
            $p->update(['status' => self::SIAP_DIKIRIM]);
            $this->log($p, 'pesanan', self::SIAP_DIKIRIM, 'Produksi selesai, pesanan siap dikirim.', $admin);
            $this->log($p, 'pengiriman', 'Disiapkan', 'Paket sedang disiapkan untuk pengiriman.', $admin);
        });
    }

    public function kirim(Pesanan $pesanan, User $admin, string $kurir, string $resi, ?string $tanggal): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($admin, $kurir, $resi, $tanggal) {
            $this->pastikanStatus($p, [self::SIAP_DIKIRIM]);
            $p->pengiriman()->updateOrCreate(
                ['id_pesanan' => $p->id_pesanan],
                ['kurir' => $kurir, 'no_resi' => $resi, 'tanggal_kirim' => $tanggal ?: now()->toDateString()]
            );
            $p->update(['status' => self::DIKIRIM]);
            $this->log($p, 'pesanan', self::DIKIRIM, "Pesanan dikirim via {$kurir} ({$resi}).", $admin);
            $this->log($p, 'pengiriman', 'Dikirim', "Kurir {$kurir}, resi {$resi}.", $admin);
        });
    }

    /** Customer mengonfirmasi penerimaan barang. */
    public function terima(Pesanan $pesanan, User $customer): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($customer) {
            $this->pastikanStatus($p, [self::DIKIRIM]);
            $p->pengiriman?->update(['tanggal_terima' => now()->toDateString()]);
            $p->update(['status' => self::SELESAI]);
            $this->log($p, 'pengiriman', 'Diterima', 'Customer mengonfirmasi barang diterima.', $customer);
            $this->log($p, 'pesanan', self::SELESAI, 'Pesanan selesai.', $customer);
        });
    }

    /** Penyelesaian manual oleh Admin (mis. Customer tidak mengonfirmasi). */
    public function selesaikanManual(Pesanan $pesanan, User $admin, ?string $keterangan): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($admin, $keterangan) {
            $this->pastikanStatus($p, [self::DIKIRIM]);
            $p->pengiriman?->update(['tanggal_terima' => now()->toDateString()]);
            $p->update(['status' => self::SELESAI]);
            $this->log($p, 'pengiriman', 'Diterima', 'Diselesaikan manual oleh Admin.', $admin);
            $this->log($p, 'pesanan', self::SELESAI, 'Diselesaikan manual oleh Admin. '.$keterangan, $admin);
        });
    }

    // ------------------------------------------------------------------ pembatalan

    public function batalkan(Pesanan $pesanan, User $oleh, ?string $alasan): Pesanan
    {
        return $this->transisi($pesanan, function (Pesanan $p) use ($oleh, $alasan) {
            if ($oleh->isAdmin()) {
                $this->pastikanStatus($p, self::BISA_BATAL_ADMIN);
            } else {
                $this->pastikanStatus($p, self::BISA_BATAL_CUSTOMER);
                if ($p->pembayaran?->status_pembayaran === self::BAYAR_BERHASIL) {
                    throw new DomainException(__('This order can no longer be cancelled because the payment has been verified.'));
                }
            }
            $this->batalkanInternal($p, $oleh, $alasan ?: 'Dibatalkan.');
        });
    }

    private function batalkanInternal(Pesanan $p, User $by, string $ket): void
    {
        $p->update(['status' => self::DIBATALKAN]);
        $this->log($p, 'pesanan', self::DIBATALKAN, $ket, $by);
    }

    // ------------------------------------------------------------------ util

    private function transisi(Pesanan $pesanan, \Closure $fn): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $fn) {
            $p = $this->locked($pesanan);
            $fn($p);

            return $p->refresh();
        });
    }

    private function locked(Pesanan $pesanan): Pesanan
    {
        return Pesanan::whereKey($pesanan->getKey())->lockForUpdate()->firstOrFail();
    }

    private function pastikanStatus(Pesanan $p, array $boleh): void
    {
        if (! in_array($p->status, $boleh, true)) {
            throw new DomainException(__('This action is not allowed for an order with status “:status”.', ['status' => __($p->status)]));
        }
    }

    private function pastikanCustom(Pesanan $p): void
    {
        if ($p->jenis_pesanan !== 'custom') {
            throw new DomainException(__('Ready-made orders do not go through a quotation.'));
        }
    }

    private function simpanKartu(Pesanan $pesanan, array $data): void
    {
        if (! empty($data['isi_ucapan'])) {
            KartuUcapan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'nama_penerima' => $data['kartu_nama_penerima'] ?? $data['nama_penerima'],
                'isi_ucapan' => $data['isi_ucapan'],
                'nama_pengirim' => $data['nama_pengirim'] ?? null,
            ]);
        }
    }

    private function log(Pesanan $p, string $jenis, string $status, ?string $ket, ?User $by): void
    {
        RiwayatStatus::create([
            'id_pesanan' => $p->id_pesanan,
            'jenis_status' => $jenis,
            'status' => $status,
            'keterangan' => $ket,
            'user_id' => $by?->id,
        ]);
    }
}
