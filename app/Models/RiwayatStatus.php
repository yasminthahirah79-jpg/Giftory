<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class RiwayatStatus extends Model {
    use HasFactory;
    protected $table = 'riwayat_status';
    protected $fillable = ['id_pesanan', 'jenis_status', 'status', 'keterangan', 'user_id'];
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
}