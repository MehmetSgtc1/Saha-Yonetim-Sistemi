<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Malzeme;
use App\Models\ArizaTalebi;

class DashboardController extends Controller {
    
    public function index() {
        // 1. Üst Kısım İstatistikleri
        $toplamPersonel = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->count();
        
        // 2. Bekleyen Görevler ve Sahadaki Ekip
        $bekleyenTalepler = ArizaTalebi::with(['cihaz'])->whereNull('user_id')->get();
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        
        // 3. Stok Bilgileri ve Kritik Uyarılar
        $malzemeler = Malzeme::all(); 
        $kritikStoklar = Malzeme::where('stok_miktari', '<', 10)->get(); 

        // 4. İŞ GEÇMİŞİ
        $isGecmisi = ArizaTalebi::with(['user', 'cihaz'])->where('durum', 'Tamamlandı')->get();

        // 5. GRAFİK VERİLERİ 
        $bekleyenSayisi = ArizaTalebi::where('durum', 'Beklemede')->count();
        $islemdeSayisi = ArizaTalebi::where('durum', 'İşlemde')->count();
        $tamamlananSayisi = ArizaTalebi::where('durum', 'Tamamlandı')->count();

        // 6. PERFORMANS GRAFİĞİ İÇİN VERİ HAZIRLIĞI
        $performansIsimleri = [];
        $performansSayilari = [];

        // Her bir personelin adını ve "Tamamlandı" durumundaki iş sayısını dizilere aktarıyoruz
        foreach($personeller as $pers) {
            $performansIsimleri[] = $pers->name;
            $performansSayilari[] = ArizaTalebi::where('user_id', $pers->id)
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
            'performansIsimleri',
            'performansSayilari'
        ));
    }

    public function harita() {
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        
        // DÜZELTME 1: with('bolge') kaldırıldı. Koordinatlar artık direkt $ariza->lat şeklinde çekilecek.
        $arizalar = ArizaTalebi::where('durum', '!=', 'Tamamlandı')->get();

        // DÜZELTME 2: compact içinden olmayan 'bolgeler' değişkeni silindi.
        return view('harita', compact('personeller', 'arizalar'));
    }
}