<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pembayaran extends Model {
    use HasFactory;
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $fillable = ['id_pesanan', 'metode_pembayaran', 'jumlah', 'bukti_pembayaran', 'nama_pengirim', 'waktu_pembayaran', 'status_pembayaran', 'catatan_verifikasi', 'waktu_verifikasi'];
    protected function casts(): array { return ['waktu_pembayaran' => 'datetime', 'waktu_verifikasi' => 'datetime', 'jumlah' => 'decimal:2']; }
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
}