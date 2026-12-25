<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pesanan extends Model {
    use HasFactory;
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = ['user_id', 'id_kategori', 'jenis_pesanan', 'tanggal_pesanan', 'tanggal_dibutuhkan', 'nama_penerima', 'no_telepon_penerima', 'alamat_pengiriman', 'catatan', 'status', 'harga_final'];
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function kategoriEvent() { return $this->belongsTo(KategoriEvent::class, 'id_kategori'); }
    public function detailPesanan() { return $this->hasMany(DetailPesanan::class, 'id_pesanan'); }
    public function kartuUcapan() { return $this->hasOne(KartuUcapan::class, 'id_pesanan'); }
    public function penawaran() { return $this->hasMany(Penawaran::class, 'id_pesanan'); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'id_pesanan'); }
    public function pengiriman() { return $this->hasOne(Pengiriman::class, 'id_pesanan'); }
    public function riwayatStatus() { return $this->hasMany(RiwayatStatus::class, 'id_pesanan'); }

    protected function casts(): array
    {
        return ['tanggal_pesanan' => 'date', 'tanggal_dibutuhkan' => 'date', 'harga_final' => 'decimal:2'];
    }

    /** Kode pesanan yang tampil ke pengguna, mis. GFT-00012. */
    public function getKodeAttribute(): string
    {
        $tgl = ($this->tanggal_pesanan ?? $this->created_at ?? now())->format('ymd');

        return 'GFT-'.$tgl.'-'.str_pad((string) $this->id_pesanan, 3, '0', STR_PAD_LEFT);
    }

    /** Status pembayaran (terpisah dari status pesanan). */
    public function getStatusBayarAttribute(): string
    {
        if ($this->pembayaran) {
            return $this->pembayaran->status_pembayaran;
        }

        // Custom belum disetujui / pesanan batal tanpa pembayaran: belum ada tagihan.
        return $this->status === 'Disetujui' ? 'Menunggu Pembayaran' : 'Belum ada tagihan';
    }

    /** Status pengiriman (terpisah): diambil dari riwayat jenis "pengiriman" terakhir. */
    public function getStatusKirimAttribute(): string
    {
        $r = $this->relationLoaded('riwayatStatus')
            ? $this->riwayatStatus->where('jenis_status', 'pengiriman')->sortByDesc('id')->first()
            : $this->riwayatStatus()->where('jenis_status', 'pengiriman')->latest('id')->first();

        return $r?->status ?? 'Belum dikirim';
    }

    public function getPenawaranTerakhirAttribute(): ?Penawaran
    {
        return $this->relationLoaded('penawaran') ? $this->penawaran->sortByDesc('versi')->first() : $this->penawaran()->orderByDesc('versi')->first();
    }

    /** Perkiraan biaya dari opsi yang dipilih (referensi untuk Admin, bukan harga final). */
    public function getEstimasiAttribute(): float
    {
        $total = 0;
        foreach ($this->detailPesanan as $d) {
            $total += (($d->opsiKemasan->harga_tambahan ?? 0) + $d->detailIsiCustom->sum(fn ($i) => $i->jumlah * ($i->opsiHadiah->harga_tambahan ?? 0))) * $d->jumlah;
        }

        return (float) $total;
    }
}
