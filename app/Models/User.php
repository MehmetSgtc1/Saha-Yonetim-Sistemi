<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon; // Yaş hesabı için zaman kütüphanesi

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'rol', 'durum', 'dogum_tarihi','lat','lng'];

    // Yaş Hesaplayıcı
    public function getYasAttribute() {
        if (!$this->dogum_tarihi) return 'Belirtilmemiş';
        return Carbon::parse($this->dogum_tarihi)->age;
    }

    public function arizalar() {
        return $this->hasMany(ArizaTalebi::class, 'user_id');
    }
}