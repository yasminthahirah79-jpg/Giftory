<?php
namespace Database\Seeders;

use App\Models\KategoriEvent;
use App\Models\OpsiHadiah;
use App\Models\OpsiKemasan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\PesananService;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

/**
 * Data pesanan demo agar dashboard & halaman admin terisi dari database.
 * Semua transisi dijalankan lewat PesananService (aturan bisnis yang sama dengan aplikasi).
 * Dilewati bila sudah ada pesanan.
 */
class DemoPesananSeeder extends Seeder {
    public function run(PesananService $svc): void {
        if (Pesanan::exists()) {
            return;
        }
        $admin = User::where('email', 'amanda@giftory.id')->first();
        $u = fn ($e) => User::where('email', $e)->first();
        $kat = fn ($n) => KategoriEvent::where('nama_kategori', $n)->value('id_kategori');
        $produk = fn ($n) => Produk::where('nama_produk', $n)->first();
        $isi = fn (array $namaQty) => collect($namaQty)->mapWithKeys(fn ($q, $n) => [OpsiHadiah::where('nama', $n)->value('id_hadiah') => $q])->all();
        $kemasan = fn ($n) => OpsiKemasan::where('nama_kemasan', $n)->value('id_kemasan');
        $bukti = fn () => $this->fakeBukti();
        $tgl = fn (int $hari) => now()->addDays($hari)->toDateString();
        $dasar = fn (array $x) => $x + ['no_telepon_penerima' => '081398765432', 'alamat_pengiriman' => 'Jl. Melati No. 12, Kebayoran Baru, Jakarta Selatan 12130'];

        // #1 Selesai (Laras, siap pakai)
        $p = $svc->buatReady($u('laras@email.com'), $produk('Together, Always'), $dasar(['jumlah' => 2, 'id_kategori' => $kat('Wedding'), 'tanggal_dibutuhkan' => $tgl(1), 'nama_penerima' => 'Sinta Maharani']));
        $svc->kirimBukti($p, $u('laras@email.com'), 'transfer', $bukti(), 'Laras', now());
        $svc->verifikasiPembayaran($p, $admin, true, 'Nominal sesuai.');
        $svc->mulaiProduksi($p, $admin); $svc->siapKirim($p, $admin);
        $svc->kirim($p, $admin, 'JNE REG', 'JNE0099887766', null); $svc->terima($p, $u('laras@email.com'));

        // #2 Dikirim (Nadia, siap pakai) — menunggu konfirmasi pelanggan
        $p = $svc->buatReady($u('nadia@email.com'), $produk('The Serenity Box'), $dasar(['jumlah' => 1, 'id_kategori' => $kat("Mother's Day"), 'tanggal_dibutuhkan' => $tgl(3), 'nama_penerima' => 'Alya Rahma', 'isi_ucapan' => 'Terima kasih atas segala hal baik.', 'kartu_nama_penerima' => 'Alya', 'nama_pengirim' => 'Nadia']));
        $svc->kirimBukti($p, $u('nadia@email.com'), 'transfer', $bukti(), 'Nadia Putri', now());
        $svc->verifikasiPembayaran($p, $admin, true, 'Nominal sesuai dan bukti terbaca.');
        $svc->mulaiProduksi($p, $admin); $svc->siapKirim($p, $admin);
        $svc->kirim($p, $admin, 'JNE REG', 'JNE012345678901', null);

        // #3 Diproduksi (Arum, siap pakai)
        $p = $svc->buatReady($u('arum@email.com'), $produk('Rasa Nusantara'), $dasar(['jumlah' => 3, 'id_kategori' => $kat('Idul Fitri'), 'tanggal_dibutuhkan' => $tgl(5), 'nama_penerima' => 'Keluarga Besar']));
        $svc->kirimBukti($p, $u('arum@email.com'), 'qris', $bukti(), 'Arum', now());
        $svc->verifikasiPembayaran($p, $admin, true, null);
        $svc->mulaiProduksi($p, $admin);

        // #4 Siap dikirim (Dimas, siap pakai)
        $p = $svc->buatReady($u('dimas@email.com'), $produk('Sweet Congratulations'), $dasar(['jumlah' => 5, 'id_kategori' => $kat('Graduation'), 'tanggal_dibutuhkan' => $tgl(4), 'nama_penerima' => 'Wisudawan Teknik']));
        $svc->kirimBukti($p, $u('dimas@email.com'), 'transfer', $bukti(), 'Dimas', now());
        $svc->verifikasiPembayaran($p, $admin, true, null);
        $svc->mulaiProduksi($p, $admin); $svc->siapKirim($p, $admin);

        // #5 Disetujui, bukti menunggu verifikasi (Dimas, custom 50 hampers)
        $p = $svc->buatCustom($u('dimas@email.com'), $dasar(['id_kategori' => $kat('Corporate Gifts'), 'id_kemasan' => $kemasan('Ivory rigid box'), 'isi' => $isi(['Teh artisan Nusantara' => 1, 'Cookies almond' => 1]), 'jumlah' => 50, 'tanggal_dibutuhkan' => $tgl(10), 'nama_penerima' => 'Divisi HRD', 'catatan' => 'Logo perusahaan pada kartu.']));
        $svc->tinjau($p, $admin);
        $svc->kirimPenawaran($p, $admin, 9500000, 'Termasuk kartu ucapan dan kemasan individual.', $tgl(9));
        $svc->tanggapiPenawaran($p, $u('dimas@email.com'), 'setuju', null);
        $svc->kirimBukti($p, $u('dimas@email.com'), 'transfer', $bukti(), 'PT Dimas Sejahtera', now());

        // #6 Pembayaran ditolak (Arum, siap pakai)
        $p = $svc->buatReady($u('arum@email.com'), $produk('A Moment of Calm'), $dasar(['jumlah' => 1, 'id_kategori' => $kat('Anniversary'), 'tanggal_dibutuhkan' => $tgl(6), 'nama_penerima' => 'Bima']));
        $svc->kirimBukti($p, $u('arum@email.com'), 'transfer', $bukti(), 'Arum', now());
        $svc->verifikasiPembayaran($p, $admin, false, 'Nominal pada bukti tidak terbaca. Unggah foto yang jelas.');

        // #7 Custom menunggu persetujuan, penawaran versi 2 setelah revisi (Nadia)
        $p = $svc->buatCustom($u('nadia@email.com'), $dasar(['id_kategori' => $kat('Birthday'), 'id_kemasan' => $kemasan('Ivory rigid box'), 'isi' => $isi(['Teh artisan Nusantara' => 1, 'Madu hutan' => 1, 'Lilin lavender' => 1]), 'jumlah' => 10, 'tanggal_dibutuhkan' => $tgl(8), 'nama_penerima' => 'Alya Rahma', 'catatan' => 'Pita warna eggplant. Mohon dikemas untuk hadiah ulang tahun.', 'isi_ucapan' => 'Selamat ulang tahun! Semoga hal-hal baik selalu menemukanmu.', 'kartu_nama_penerima' => 'Alya', 'nama_pengirim' => 'Nadia']));
        $svc->tinjau($p, $admin);
        $svc->kirimPenawaran($p, $admin, 4000000, 'Penawaran awal.', $tgl(12));
        $svc->tanggapiPenawaran($p, $u('nadia@email.com'), 'revisi', 'Mohon sesuaikan kemasan agar total di bawah Rp4 juta.');
        $svc->kirimPenawaran($p, $admin, 3850000, 'Pita eggplant sesuai permintaan. Kartu ucapan termasuk dan setiap hampers dikemas individual.', $tgl(7));

        // #8 Custom baru diajukan (Rania)
        $svc->buatCustom($u('rania@email.com'), $dasar(['id_kategori' => $kat('Wedding'), 'id_kemasan' => $kemasan('Wicker keepsake basket'), 'isi' => $isi(['Cokelat Premium' => 1, 'Bunga Kering' => 1, 'Lilin lavender' => 1]), 'jumlah' => 25, 'tanggal_dibutuhkan' => $tgl(5), 'nama_penerima' => 'Tamu Undangan', 'catatan' => 'Tema ivory dan lilac.']));

        // #9 Custom sedang ditinjau (Dimas)
        $p = $svc->buatCustom($u('dimas@email.com'), $dasar(['id_kategori' => $kat('Christmas'), 'id_kemasan' => $kemasan('Round celebration box'), 'isi' => $isi(['Madu hutan' => 1, 'Cookies almond' => 2]), 'jumlah' => 20, 'tanggal_dibutuhkan' => $tgl(6), 'nama_penerima' => 'Tim Sales']));
        $svc->tinjau($p, $admin);

        // #10 Dibatalkan (Arum, custom ditolak)
        $p = $svc->buatCustom($u('arum@email.com'), $dasar(['id_kategori' => $kat('Valentine'), 'id_kemasan' => $kemasan('Ivory rigid box'), 'isi' => $isi(['Cokelat Premium' => 1]), 'jumlah' => 5, 'tanggal_dibutuhkan' => $tgl(14), 'nama_penerima' => 'Dika']));
        $svc->tinjau($p, $admin);
        $svc->kirimPenawaran($p, $admin, 1800000, null, $tgl(10));
        $svc->tanggapiPenawaran($p, $u('arum@email.com'), 'tolak', 'Rencana acara berubah.');
    }

    /** Gambar bukti transfer contoh (PNG) yang dibuat dengan GD bila tersedia. */
    private function fakeBukti(): UploadedFile {
        $path = tempnam(sys_get_temp_dir(), 'bukti').'.png';
        if (function_exists('imagecreatetruecolor')) {
            $im = imagecreatetruecolor(480, 640);
            $bg = imagecolorallocate($im, 250, 247, 244); $ink = imagecolorallocate($im, 58, 26, 57); $em = imagecolorallocate($im, 32, 88, 67);
            imagefilledrectangle($im, 0, 0, 480, 640, $bg);
            imagefilledrectangle($im, 0, 0, 480, 92, $em);
            imagestring($im, 5, 24, 36, 'BUKTI TRANSFER (CONTOH)', imagecolorallocate($im, 255, 255, 255));
            foreach (['Transfer berhasil', 'Ke: Giftory Indonesia - BCA', 'Referensi: TRX-DEMO', 'Dokumen demo, bukan transaksi nyata'] as $i => $t) {
                imagestring($im, 4, 24, 140 + $i * 44, $t, $ink);
            }
            imagepng($im, $path);
            imagedestroy($im);
        } else {
            file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFAAH/Zk6yTAAAAABJRU5ErkJggg=='));
        }

        return new UploadedFile($path, 'bukti-transfer.png', 'image/png', null, true);
    }
}
