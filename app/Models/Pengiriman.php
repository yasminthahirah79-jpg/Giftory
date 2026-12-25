<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Pengiriman extends Model {
    use HasFactory;
    protected $table = 'pengiriman';
    protected $primaryKey = 'id_pengiriman';
    protected $fillable = ['id_pesanan', 'kurir', 'no_resi', 'tanggal_kirim', 'tanggal_terima'];
    protected function casts(): array { return ['tanggal_kirim' => 'date', 'tanggal_terima' => 'date']; }
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
}