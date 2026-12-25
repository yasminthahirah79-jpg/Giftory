<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class OpsiHadiah extends Model {
    use HasFactory;
    protected $table = 'opsi_hadiah';
    protected $primaryKey = 'id_hadiah';
    protected $fillable = ['nama', 'deskripsi', 'harga_tambahan', 'gambar', 'is_active'];
    public function detailIsiCustom() { return $this->hasMany(DetailIsiCustom::class, 'id_hadiah'); }
}