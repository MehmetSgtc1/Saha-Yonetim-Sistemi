<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Malzeme;
use App\Models\ArizaTalebi;

class DashboardController extends Controller {
   public function index() {
    // 1. Üst Kısım İstatistikleri
    $toplamPersonel = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])->count();
    
    // 2. Bekleyen Görevler ve Sahadaki Ekip
    $bekleyenTalepler = \App\Models\ArizaTalebi::with(['bolge', 'cihaz'])->whereNull('user_id')->get();
    $personeller = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
    
    // 3. Stok Bilgileri ve Kritik Uyarılar
    $malzemeler = \App\Models\Malzeme::all(); 
    $kritikStoklar = \App\Models\Malzeme::where('stok_miktari', '<', 10)->get(); 

    // 4. İŞ GEÇMİŞİ
    $isGecmisi = \App\Models\ArizaTalebi::with(['bolge', 'user', 'cihaz'])
                    ->where('durum', 'Tamamlandı')
                    ->orderBy('is_bitis_saati', 'desc')
                    ->get();

    // 5. GRAFİK VERİLERİ (Hata muhtemelen buranın compact'a eklenmemesinden kaynaklandı)
    $bekleyenSayisi = \App\Models\ArizaTalebi::where('durum', 'Beklemede')->count();
    $islemdeSayisi = \App\Models\ArizaTalebi::where('durum', 'İşlemde')->count();
    $tamamlananSayisi = \App\Models\ArizaTalebi::where('durum', 'Tamamlandı')->count();

    // 6. PERFORMANS GRAFİĞİ İÇİN VERİ HAZIRLIĞI
    $performansIsimleri = [];
    $performansSayilari = [];

    // Her bir personelin adını ve "Tamamlandı" durumundaki iş sayısını dizilere aktarıyoruz
    foreach($personeller as $pers) {
        $performansIsimleri[] = $pers->name;
        $performansSayilari[] = \App\Models\ArizaTalebi::where('user_id', $pers->id)
                                    ->where('durum', 'Tamamlandı')
                                    ->count();
    }

    return view('admin_dashboard', compact(
        'bekleyenTalepler', 
        'personeller', 
        'kritikStoklar', 
        'toplamPersonel', 
        'malzemeler',
        'isGecmisi',
        'bekleyenSayisi',
        'islemdeSayisi',
        'tamamlananSayisi',
        // AŞAĞIDAKİ İKİ DEĞİŞKENİ COMPACT İÇİNE EKLEMEYİ UNUTMA:
        'performansIsimleri',
        'performansSayilari'
    ));
}
    // app/Http/Controllers/DashboardController.php

public function harita() {
    $bolgeler = \App\Models\Bolge::all();
    $personeller = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
    
    // Hatanın sebebi burasıydı, $arizalar tanımlı değildi.
    $arizalar = \App\Models\ArizaTalebi::with('bolge')->where('durum', '!=', 'Tamamlandı')->get();

    return view('harita', compact('bolgeler', 'personeller', 'arizalar'));
}
}