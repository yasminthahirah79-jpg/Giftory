<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class KartuUcapan extends Model {
    use HasFactory;
    protected $table = 'kartu_ucapan';
    protected $primaryKey = 'id_kartu';
    protected $fillable = ['id_pesanan', 'nama_penerima', 'isi_ucapan', 'nama_pengirim'];
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan'); }
}