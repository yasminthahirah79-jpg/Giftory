<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class KategoriEvent extends Model {
    use HasFactory;
    protected $table = 'kategori_event';
    protected $primaryKey = 'id_kategori';
    protected $fillable = ['nama_kategori', 'deskripsi', 'gambar', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function produk() { return $this->hasMany(Produk::class, 'id_kategori'); }
    public function pesanan() { return $this->hasMany(Pesanan::class, 'id_kategori'); }
}