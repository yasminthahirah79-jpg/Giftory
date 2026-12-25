<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class DetailIsiCustom extends Model {
    use HasFactory;
    protected $table = 'detail_isi_custom';
    protected $primaryKey = 'id_isi_custom';
    protected $fillable = ['id_detail', 'id_hadiah', 'jumlah'];
    public function detailPesanan() { return $this->belongsTo(DetailPesanan::class, 'id_detail'); }
    public function opsiHadiah() { return $this->belongsTo(OpsiHadiah::class, 'id_hadiah'); }
}