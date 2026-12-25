<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class OpsiKemasan extends Model {
    use HasFactory;
    protected $table = 'opsi_kemasan';
    protected $primaryKey = 'id_kemasan';
    protected $fillable = ['nama_kemasan', 'harga_tambahan', 'gambar', 'is_active'];
    public function detailPesanan() { return $this->hasMany(DetailPesanan::class, 'id_kemasan'); }
}