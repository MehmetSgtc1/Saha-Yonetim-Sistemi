<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CihazLog extends Model
{
    use HasFactory;

    // İşlemciye tablonun gerçek adını zorluyoruz
    protected $table = 'cihaz_loglari';

    // Bu log kaydı TEK BİR cihaza aittir
    public function cihaz()
    {
        return $this->belongsTo(Cihaz::class, 'cihaz_id', 'id');
    }

    // Bu log kaydını TEK BİR kullanıcı (mühendis) oluşturmuştur
    public function kullanici()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}