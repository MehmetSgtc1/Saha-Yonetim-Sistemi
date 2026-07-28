<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izinler';
    protected $fillable = ['kod', 'aciklama', 'grup'];

    // Bu izne sahip tüm roller
    public function roller()
    {
        return $this->belongsToMany(Rol::class, 'rol_izinleri', 'izin_id', 'rol_id');
    }
}