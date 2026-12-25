<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = ['name', 'email', 'password', 'role', 'no_telepon', 'alamat'];
    protected $hidden = ['password', 'remember_token'];
    
    protected function casts(): array {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function pesanan() { return $this->hasMany(Pesanan::class, 'user_id'); }
    public function riwayatStatus() { return $this->hasMany(RiwayatStatus::class, 'user_id'); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isCustomer(): bool { return $this->role === 'customer'; }
}