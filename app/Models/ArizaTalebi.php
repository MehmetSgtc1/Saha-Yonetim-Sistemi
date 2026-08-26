<?php
namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class ArizaTalebi extends Model
{
    use SoftDeletes;

    protected $table = 'ariza_talepleri';
    
    protected $fillable = [
    'user_id', 
    'sorun_tanimi', 
    'durum', 
    'il',          // EKLENDİ
    'ilce',        // EKLENDİ
    'acik_adres',  // EKLENDİ
    'nokta_tipi',  // EKLENDİ
    'lat',         // EKLENDİ
    'lng',         // EKLENDİ
    'cozum_notu', 
    'is_bitis_saati', 
    'ekip_sayisi', 
    'ekip_uyeleri'
];

    
    public function malzemeler() {
        return $this->belongsToMany(Malzeme::class, 'ariza_malzemeleri', 'ariza_id', 'malzeme_id')
                    ->withPivot('miktar')
                    ->withTimestamps();
    }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }

    // Arızanın atandığı veya çözen personeli (User) bağlayan ilişki
    public function kullanici()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Arızanın ilgili olduğu cihazı bağlayan ilişki
    public function cihaz()
    {
        return $this->belongsTo(Cihaz::class, 'cihaz_id');
    }
}