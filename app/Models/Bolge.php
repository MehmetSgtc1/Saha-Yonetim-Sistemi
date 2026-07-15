<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bolge extends Model
{
    use HasFactory;
    protected $table = 'bolgeler';
    
    // YENİ: Bu sütunlara dışarıdan veri girişi yapılabilir izni veriyoruz
    protected $fillable = ['isim', 'lat', 'lng']; 

    public function cihazlar()
    {
        return $this->hasMany(Cihaz::class, 'bolge_id', 'id');
    }
}