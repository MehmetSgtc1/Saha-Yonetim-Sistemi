<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArizaTalebi extends Model
{
    protected $table = 'ariza_talepleri';
    
    protected $fillable = [
        'bolge_id', 'cihaz_id', 'user_id', 'sorun_tanimi', 'baslangic_foto', 'bitis_foto', 
        'tahmini_sure', 'is_baslangic_saati', 'is_bitis_saati', 'ekip_sayisi', 
        'ekip_uyeleri', 'cozum_notu', 'durum'
    ];

    // Arızanın bağlı olduğu bölge
    public function bolge() {
        return $this->belongsTo(\App\Models\Bolge::class, 'bolge_id');
    }
    public function malzemeler() {
        return $this->belongsToMany(Malzeme::class, 'ariza_malzemeleri', 'ariza_id', 'malzeme_id')
                    ->withPivot('miktar')
                    ->withTimestamps();
    }
    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function cihaz() { return $this->belongsTo(Cihaz::class, 'cihaz_id'); }
}