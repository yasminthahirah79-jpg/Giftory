<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Penawaran extends Model {
    use HasFactory;
    protected $table = 'penawaran';
    protected $primaryKey = 'id_penawaran';
    protected $fillable = ['id_pesanan', 'versi', 'harga_total', 'estimasi_selesai', 'catatan_admin', 'catatan_customer', 'tanggal_respon'];
    protected function casts(): array { return ['estimasi_selesai' => 'date', 'tanggal_respon' => 'datetime', 'harga_total' => 'decimal:2']; }
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
}