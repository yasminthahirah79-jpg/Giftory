<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Produk extends Model {
    use HasFactory;
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['id_kategori', 'nama_produk', 'deskripsi', 'harga', 'gambar', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function kategoriEvent() { return $this->belongsTo(KategoriEvent::class, 'id_kategori'); }
    public function detailPesanan() { return $this->hasMany(DetailPesanan::class, 'id_produk'); }
}