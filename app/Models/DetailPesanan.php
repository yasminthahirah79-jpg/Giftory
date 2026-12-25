<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class DetailPesanan extends Model {
    use HasFactory;
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';
    protected $fillable = ['id_pesanan', 'id_produk', 'id_kemasan', 'jumlah', 'harga_satuan', 'catatan'];
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
    public function produk() { return $this->belongsTo(Produk::class, 'id_produk'); }
    public function opsiKemasan() { return $this->belongsTo(OpsiKemasan::class, 'id_kemasan'); }
    public function detailIsiCustom() { return $this->hasMany(DetailIsiCustom::class, 'id_detail'); }
}