<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roller';
    protected $fillable = ['isim'];

    // Bu rolün sahip olduğu tüm izinler (çoktan-çoğa ilişki)
    public function izinler()
    {
        return $this->belongsToMany(Izin::class, 'rol_izinleri', 'rol_id', 'izin_id');
    }

    // Bu role sahip tüm kullanıcılar (bire-çok ilişki)
    public function kullanicilar()
    {
        return $this->hasMany(User::class, 'rol_id');
    }

    // Bu rolün belirli bir izne sahip olup olmadığını kontrol eden yardımcı fonksiyon
    public function izniVarMi($izinKodu)
    {
        return $this->izinler()->where('kod', $izinKodu)->exists();
    }
}