<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Carbon\Carbon; // Yaş hesabı için zaman kütüphanesi
use App\Models\Rol;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'rol_id', 'durum', 'dogum_tarihi', 'lat', 'lng', 'konum_talep_edildi'];
    // Yaş Hesaplayıcı
    public function getYasAttribute() {
        if (!$this->dogum_tarihi) return 'Belirtilmemiş';
        return Carbon::parse($this->dogum_tarihi)->age;
    }

    public function arizalar() {
        return $this->hasMany(ArizaTalebi::class, 'user_id');
    }
    // Kullanıcının bağlı olduğu rol (bire-bir/çoka ait ilişki)
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    // Kullanıcının süper admin olup olmadığını kontrol eden yardımcı fonksiyon
    public function suparAdminMi()
    {
        return $this->email === 'admin@test.com' || ($this->rol && in_array(strtolower($this->rol->isim), ['admin', 'yonetici', 'yönetici']));
    }

    // Kullanıcının belirli bir izne sahip olup olmadığını kontrol eden merkezi fonksiyon
    public function izniVarMi($izinKodu)
    {
        if ($this->suparAdminMi()) {
            return true; // Süper admin her zaman her izne sahip
        }

        if (!$this->rol) {
            return false; // Rolü yoksa hiçbir izni yok
        }

        return $this->rol->izniVarMi($izinKodu);
    }
}