<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cihaz extends Model
{
    use HasFactory;
    protected $table = 'cihazlar'; // Sistem adını zorluyoruz

    public function bolge()
    {
        return $this->belongsTo(Bolge::class, 'bolge_id', 'id');
    }
    // Bir cihazın BİRDEN FAZLA log geçmişi olabilir
    public function loglar()
    {
        return $this->hasMany(CihazLog::class, 'cihaz_id', 'id');
    }
}