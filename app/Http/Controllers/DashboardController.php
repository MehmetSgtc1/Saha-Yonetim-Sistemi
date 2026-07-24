<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Malzeme;
use App\Models\ArizaTalebi;

class DashboardController extends Controller {
    
    /**
     * YÖNETİCİ GÖSTERGE PANELİ (Dashboard) - GET
     * Sistemin kalbi. Yöneticinin giriş yaptığında ilk gördüğü ekrandır.
     * Sistemdeki tüm önemli istatistikleri, personelleri ve arızaları toplayıp
     * 'admin_dashboard' isimli ekrana (view) gönderir.
     */
    public function index() {
        // 1. Üst Kısım İstatistikleri: Sistemde kayıtlı olan sahadaki toplam personel sayısını bulur
        $toplamPersonel = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->count();
        
        // 2. Bekleyen Görevler: Henüz hiçbir personele atanmamış, açıkta bekleyen arıza kayıtlarını çeker
        $bekleyenTalepler = ArizaTalebi::with(['cihaz'])->whereNull('user_id')->get();
        
        // 3. Sahadaki Ekip: Atama yapabilmek için "Mühendis" ve "Teknisyen" rolündeki personellerin listesini çeker
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        
        // 4. Stok Bilgileri ve Kritik Uyarılar
        $malzemeler = Malzeme::all(); // Depodaki tüm malzemeleri listeler
        
        // Stok miktarı 10'un altına düşen malzemeleri tespit eder (Uyarı vermek için kullanılır)
        $kritikStoklar = Malzeme::where('stok_miktari', '<', 10)->get(); 

        // 5. İŞ GEÇMİŞİ (Tamamlananlar): Geçmişe dönük raporlama için bitmiş görevleri listeler
        $isGecmisi = ArizaTalebi::with(['user', 'cihaz'])->where('durum', 'Tamamlandı')->get();

        // 6. GRAFİK VERİLERİ (Pasta Grafik İçin): İşlerin genel durum sayılarını bulur
        $bekleyenSayisi = ArizaTalebi::where('durum', 'Beklemede')->count();
        $islemdeSayisi = ArizaTalebi::where('durum', 'İşlemde')->count();
        $tamamlananSayisi = ArizaTalebi::where('durum', 'Tamamlandı')->count();

        // 7. PERFORMANS GRAFİĞİ İÇİN VERİ HAZIRLIĞI (Sütun Grafik İçin)
        // Hangi personelin kaç iş bitirdiğini grafiğe dökmek için boş diziler oluşturuyoruz
        $performansIsimleri = [];
        $performansSayilari = [];

        // Her bir personelin adını ve "Tamamlandı" durumundaki iş sayısını dizilere aktarıyoruz
        foreach($personeller as $pers) {
            $performansIsimleri[] = $pers->name; // X ekseni (İsimler)
            // Y ekseni (Çözdüğü iş sayısı)
            $performansSayilari[] = ArizaTalebi::where('user_id', $pers->id)
                                        ->where('durum', 'Tamamlandı')
                                        ->count();
        }

        // Topladığımız bu kocaman veri paketini 'admin_dashboard' sayfasına (view) paketleyip yolluyoruz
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

    /**
     * CANLI HARİTA EKRANI (GET)
     * Sahadaki ekipleri ve bekleyen arızaları Google Haritalar/Leaflet vb.
     * üzerinde göstermek için gerekli verileri çeken fonksiyondur.
     */
    public function harita() {
        // Haritada pimi (işareti) gösterilecek olan personeller
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        
        // Haritada pimi gösterilecek olan bitmemiş arızalar
        // DÜZELTME 1: Koordinatlar artık direkt $ariza->lat şeklinde çekilecek.
        $arizalar = ArizaTalebi::where('durum', '!=', 'Tamamlandı')->get();

        // DÜZELTME 2: compact içinden olmayan 'bolgeler' değişkeni silindi.
        // Bu verileri 'harita' sayfasına yolla
        return view('harita', compact('personeller', 'arizalar'));
    }
}