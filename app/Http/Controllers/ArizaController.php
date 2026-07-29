<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use App\Models\ArizaTalebi;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Malzeme;
use Illuminate\Support\Facades\DB;

/**
 * ARIZA VE SAHA OPERASYONLARI KONTROLCÜSÜ (ArizaController)
 * Projenin en büyük ve en önemli beynidir.
 * Çağrı merkezinden gelen talepler, mühendislerin saha görevleri,
 * GPS mesafe hesaplamaları, akıllı görev atamaları ve malzeme takibi burada gerçekleşir.
 */
class ArizaController extends Controller
{
    // --- ÇAĞRI MERKEZİ İŞLEMLERİ ---
    
    // Sadece sayfayı çağırıyoruz, veritabanından hiçbir şey çekmiyoruz!
    public function cagriMerkeziIndex()
    {
        return view('cagri_merkezi');
    }

    public function cagriKaydet(Request $request) {
        $request->validate([
            'il' => 'required|string|max:100',
            'ilce' => 'required|string|max:100',
            'acik_adres' => 'required|string|max:500',
            'sorun_tanimi' => 'required|string|max:1000',
            'nokta_tipi' => 'required|string|max:100',
        ]);

        $ariza = new \App\Models\ArizaTalebi();
        
        $ariza->il = $request->il;
        $ariza->ilce = $request->ilce;
        $ariza->acik_adres = $request->acik_adres;
        $ariza->sorun_tanimi = $request->sorun_tanimi;
        $ariza->durum = 'Beklemede';
        $ariza->user_id = null; 
        $ariza->nokta_tipi = $request->nokta_tipi;

        // Adresi otomatik olarak koordinata çevir
        $konum = $this->adresiKoordinataCevir($request->il, $request->ilce, $request->acik_adres);

        if ($konum['bulundu']) {
            $ariza->lat = $konum['lat'];
            $ariza->lng = $konum['lng'];
        } else {
            // Adres bulunamazsa, admin haritadan elle işaretleyebilsin diye 0 bırakıyoruz
            $ariza->lat = '0';
            $ariza->lng = '0';
        }
        
        $ariza->save();

        $mesaj = $konum['bulundu'] 
            ? '📞 Müşteri çağrısı sisteme eklendi ve konum otomatik olarak bulundu!' 
            : '📞 Müşteri çağrısı eklendi, ancak adres otomatik konumlandırılamadı — admin panelinden elle işaretlenmesi gerekebilir.';

        return redirect()->back()->with('basari', $mesaj);
    }

    // --- MÜHENDİS SAHA İŞLEMLERİ ---

    public function muhendisListesi() 
    {
        $arizalar = \App\Models\ArizaTalebi::with('cihaz')
                                        ->where('user_id', auth()->id())
                                        ->where('durum', '!=', 'Tamamlandı')
                                        ->get();
                                        
        $malzemeler = \App\Models\Malzeme::all(); 

        // --- BUGÜNKÜ GÖREVLERİM İSTATİSTİKLERİ ---
        $bugunTamamlanan = \App\Models\ArizaTalebi::where('user_id', auth()->id())
                                ->where('durum', 'Tamamlandı')
                                ->whereDate('updated_at', today())
                                ->count();

        $bekleyenGorev = \App\Models\ArizaTalebi::where('user_id', auth()->id())
                                ->whereIn('durum', ['Beklemede', 'İşlemde', 'Parça Bekliyor'])
                                ->count();

        $buAyTamamlanan = \App\Models\ArizaTalebi::where('user_id', auth()->id())
                                ->where('durum', 'Tamamlandı')
                                ->whereMonth('updated_at', now()->month)
                                ->whereYear('updated_at', now()->year)
                                ->count();
        
        return view('muhendis_paneli', compact('arizalar', 'malzemeler', 'bugunTamamlanan', 'bekleyenGorev', 'buAyTamamlanan'));
    }

    public function konumGuncelle(Request $request) {
        if(auth()->check()) {

            $request->validate([
                'lat' => 'required|numeric|between:-90,90',
                'lng' => 'required|numeric|between:-180,180',
            ]);

            auth()->user()->update([
                'lat' => $request->lat,
                'lng' => $request->lng,
            ]);
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error'], 401);
    }
    public function personelKonum($id)
    {
        $user = \App\Models\User::findOrFail($id);
        return response()->json(['lat' => $user->lat, 'lng' => $user->lng]);
    }

    public function iseBasla(Request $request, $id) 
    {
        $ariza = \App\Models\ArizaTalebi::findOrFail($id); 
        // GÜVENLİK: Bu arıza gerçekten bu kullanıcıya mı atanmış?
        if ($ariza->user_id != auth()->id()) {
            abort(403, 'Bu arıza size atanmamış, işlem yapamazsınız.');
        }

        // 1. MÜHENDİSİN ANLIK KONUMUNU ALIYORUZ
        $muhendisLat = $request->lat;
        $muhendisLng = $request->lng;
        
        // 2. BÖLGENİN (ARIZANIN) KONUMUNU DİREKT TABLODAN ALIYORUZ
        $bolgeLat = $ariza->lat;  
        $bolgeLng = $ariza->lng; 

        // KATI KURAL 1: Mühendisten konum gelmediyse (GPS kapalıysa vb.) İZİN VERME
        if (empty($muhendisLat) || empty($muhendisLng)) {
            return redirect()->back()->with('hata', '🔒 Güvenlik: Konumunuz alınamadığı için işleme başlanamaz. Lütfen GPS ayarlarınızı kontrol edin.');
        }

        // KATI KURAL 2: Bölgenin konumu sistemde kayıtlı değilse İZİN VERME
        if (empty($bolgeLat) || empty($bolgeLng)) {
            return redirect()->back()->with('hata', '🔒 Sistem Hatası: Arıza noktasının koordinatları eksik. Lütfen yöneticiye bildirin.');
        }

        // KATI KURAL 3: Mesafe Hesaplama ve Sınır Kontrolü
        $mesafe = $this->mesafeHesapla($muhendisLat, $muhendisLng, $bolgeLat, $bolgeLng);
        
        // Eğer 2 kilometreden (2000 metre) uzaksa KESİNLİKLE İZİN VERME!
        if ($mesafe > 2000) {
            $mesafeKm = round($mesafe / 1000, 1); 
            return redirect()->back()->with('hata', "🔒 Hedef Noktaya Çok Uzaksınız! (Aranızdaki mesafe: $mesafeKm km). Görevi başlatmak için arıza konumuna gitmelisiniz.");
        }

        // --- TÜM GÜVENLİK DUVARLARINI GEÇTİYSE İŞİ BAŞLAT ---
    $ariza->durum = 'İşlemde';
    $ariza->save();

    // YENİ EKLENEN KOD: İşe başlayan personelin durumunu "Mesgul" yapıyoruz
    $user = auth()->user();
    $user->durum = 'Mesgul';
    $user->save();

    return redirect()->back()->with('basari', 'Görevinize başarıyla başladınız. Kolay gelsin!');
    }

    /**
     * HAVERSINE FORMÜLÜ İLE MESAFE HESAPLAMA
     * Verilen iki koordinat (enlem ve boylam) arasındaki kuş uçuşu mesafeyi metre cinsinden bulur.
     */
    private function mesafeHesapla($lat1, $lon1, $lat2, $lon2) {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * asin(sqrt($a));
        $earthRadius = 6371000; // Dünya yarıçapı (metre)
        return $earthRadius * $c; 
    }
    private function adresiKoordinataCevir($il, $ilce, $acikAdres)
{
    // Büyük harfli Türkçe metni normal (Title Case) hale getir - Nominatim daha iyi eşleştiriyor
    $il = mb_convert_case(mb_strtolower($il, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    $ilce = mb_convert_case(mb_strtolower($ilce, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');

    // Adresi temizle: kat, no, daire gibi Nominatim'in çözemediği detayları çıkar
    $temizAdres = preg_replace('/no\s*:?\s*\d+/i', '', $acikAdres);
    $temizAdres = preg_replace('/kat\s*:?\s*\d+/i', '', $temizAdres);
    $temizAdres = preg_replace('/daire\s*:?\s*\d+/i', '', $temizAdres);
    $temizAdres = preg_replace('/d\s*:\s*\d+/i', '', $temizAdres);
    $temizAdres = preg_replace('/iç\s*kapı\s*:?\s*\d+/i', '', $temizAdres);
    $temizAdres = preg_replace('/blok/i', '', $temizAdres);
    $temizAdres = trim($temizAdres);

    // 3 katmanlı fallback: tam adres -> ilçe/il -> sadece il (en kötü ihtimalde bile il merkezine düşsün)
    $sorgular = [
        "{$temizAdres}, {$ilce}, {$il}, Türkiye",
        "{$ilce}, {$il}, Türkiye",
        "{$il}, Türkiye",
    ];

    foreach ($sorgular as $sorgu) {
        try {
            $response = Http::withHeaders([
                'User-Agent' => 'StajSistemiFSM/1.0'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $sorgu,
                'format' => 'json',
                'limit' => 1,
                'countrycodes' => 'tr',
            ]);

            \Log::info('Nominatim isteği: ' . $sorgu);
            \Log::info('Nominatim cevabı: ' . $response->body());

            $sonuc = $response->json();

            if (!empty($sonuc)) {
                return [
                    'lat' => $sonuc[0]['lat'],
                    'lng' => $sonuc[0]['lon'],
                    'bulundu' => true,
                ];
            }
        } catch (\Exception $e) {
            \Log::error('Nominatim hatası: ' . $e->getMessage());
        }
    }

    return ['lat' => null, 'lng' => null, 'bulundu' => false];
}
    
    public function tamamla(Request $request, $id) 
    {
        $ariza = ArizaTalebi::find($id);
        
        if ($ariza) {
            if ($ariza->user_id != auth()->id()) {
            abort(403, 'Bu arıza size atanmamış, işlem yapamazsınız.');
            }
            // Fotoğraf kaydetme (varsa)
            if($request->hasFile('bitis_foto')) {
                $path = $request->file('bitis_foto')->store('arizalar', 'public');
                $ariza->bitis_foto = $path;
            }

            $ariza->update([
                'cozum_notu' => $request->cozum_notu,
                'is_bitis_saati' => Carbon::now(),
                'ekip_sayisi' => $request->ekip_sayisi,
                'ekip_uyeleri' => $request->ekip_uyeleri,
                'durum' => 'Tamamlandı'
            ]);

            // Malzeme stok düşme
            if($request->has('malzemeler')) {
                foreach ($request->malzemeler as $malzemeId => $miktar) {
                    if ($miktar > 0) {
                        $malzeme = Malzeme::find($malzemeId);
                        if ($malzeme) {
                            $ariza->malzemeler()->attach($malzemeId, ['miktar' => $miktar]);
                            $malzeme->decrement('stok_miktari', $miktar);
                        }
                    }
                }
            }
            auth()->user()->update(['durum' => 'Musait']);
        }
        return redirect('/muhendis-paneli')->with('basari', 'Görev başarıyla tamamlandı!');
    }
    
    // --- ADMİN OPERASYON İŞLEMLERİ ---

    public function olusturForm() {
        $bekleyenTalepler = ArizaTalebi::whereNull('user_id')->get();
        $personeller = User::whereHas('rol', function($q) {
            $q->whereIn('isim', ['Mühendis', 'Teknisyen']);
        })->get();
        return view('ariza_olustur', compact('bekleyenTalepler', 'personeller'));
    }

    // YENİ DİNAMİK ARIZA OLUŞTURMA VE GÜNCELLEME FONKSİYONU
    public function kaydet(Request $request) {
        
        $request->validate([
            "sorun_tanimi"=>"required|string|max:1000",
            "il"=>"required|string|max:25",
            "ilce"=>"required|string|max:50",
            "acik_adres"=>"required|string|max:1000",
            "lat"=>"nullable|numeric|between:-90,90",
            "lng"=>"nullable|numeric|between:-180,180",
        ]);
        // Eğer formdan bir çağrı (ariza_id) seçildiyse onu bul ve güncelle, seçilmediyse SIFIRDAN YENİ oluştur
        if ($request->filled('ariza_id')) {
            $ariza = \App\Models\ArizaTalebi::findOrFail($request->ariza_id);
        } else {
            $ariza = new \App\Models\ArizaTalebi();
            $ariza->durum = 'Beklemede';
        }
        
        $ariza->sorun_tanimi = $request->sorun_tanimi;
        $ariza->user_id = $request->user_id; // Seçilmezse null kalır
        
        // YENİ KONUM VERİLERİ (Formdan Gelenler)
        $ariza->il = $request->il;
        $ariza->ilce = $request->ilce;
        $ariza->acik_adres = $request->acik_adres;
        $ariza->nokta_tipi = $request->nokta_tipi;
        $ariza->lat = $request->lat;
        $ariza->lng = $request->lng;
        
        $ariza->save();

        return redirect('/admin-dashboard')->with('basari', 'Saha arızası ve hedef konumu başarıyla güncellendi/kaydedildi.');
    }

    public function beklemeyeAl(Request $request, $id) 
    {
        $ariza = ArizaTalebi::findOrFail($id);
        // GÜVENLİK: Bu arıza gerçekten bu kullanıcıya mı atanmış?
        if ($ariza->user_id != auth()->id()) {
            abort(403, 'Bu arıza size atanmamış, işlem yapamazsınız.');
        }
        $ariza->durum = 'Parça Bekliyor'; 
        $ariza->cozum_notu = "⏳ BEKLETİLİYOR: " . $request->bekleme_sebebi;
        $ariza->save();

        return redirect()->back()->with('basari', 'Görev başarıyla beklemeye alındı.');
 
        }
    /**
     * AKILLI GÖREV DAĞITIMI (EN YAKIN MÜSAİT EKİBİ BULMA ALGORİTMASI)
     * Manuel atama yapılmayan bir arızayı alır, sahadaki tüm "Müsait" personellerin
     * GPS konumlarını tarar, arıza noktasına en yakın olan personeli bulur ve görevi ona atar.
     */
    public function otomatikAta($id)
    {
        $ariza = \App\Models\ArizaTalebi::findOrFail($id);

        // 1. Güvenlik: Arızanın konumu yoksa işlem yapamayız
        if (empty($ariza->lat) || empty($ariza->lng)) {
            return redirect()->back()->with('hata', '🛑 Bu arızanın sistemde GPS koordinatı bulunmuyor. Lütfen haritadan konum güncelleyin.');
        }

        // 2. Sahadaki "Müsait" olan ve konumu bilinen personelleri getir
       $musaitPersoneller = \App\Models\User::whereHas('rol', function($q) {
                                    $q->whereIn('isim', ['Mühendis', 'Teknisyen']);
                                })
                                ->where('durum', 'Musait')
                                ->whereNotNull('lat')
                                ->whereNotNull('lng')
                                ->get();

        // Müsait kimse yoksa uyarı ver
        if ($musaitPersoneller->isEmpty()) {
            return redirect()->back()->with('hata', '⚠️ Şu anda sahada konumu bilinen müsait bir ekip bulunmuyor. Atama yapılamadı!');
        }

        $enYakinPersonel = null;
        $enKisaMesafe = PHP_FLOAT_MAX; // Sonsuzluk değeri ile başlatıyoruz

        // 3. Mesafe Tarama Döngüsü
        foreach ($musaitPersoneller as $personel) {
            // Zaten sistemde olan mesafeHesapla fonksiyonumuzu kullanıyoruz
            $mesafe = $this->mesafeHesapla($personel->lat, $personel->lng, $ariza->lat, $ariza->lng);
            
            // Eğer bu personelin mesafesi, şu ana kadarki en kısa mesafeden daha küçükse yeni şampiyon bu!
            if ($mesafe < $enKisaMesafe) {
                $enKisaMesafe = $mesafe;
                $enYakinPersonel = $personel;
            }
        }

        // 4. En Yakın Kişiyi Bulduk, Görevi Veriyoruz!
        if ($enYakinPersonel) {
            $ariza->user_id = $enYakinPersonel->id;
            $ariza->save();

            $mesafeKm = round($enKisaMesafe / 1000, 1); // Metreyi kilometreye çevir
            
            return redirect()->back()->with('basari', "🤖 Akıllı Atama Başarılı! Görev, arıza noktasına sadece {$mesafeKm} km uzaklıktaki müsait personel olan '{$enYakinPersonel->name}' adlı kişiye atandı.");
        }

        return redirect()->back()->with('hata', 'Sistemsel bir hata oluştu, atama yapılamadı.');
    }
    
    
    // --- GERÇEK ZAMANLI BİLDİRİM KONTROLÜ (AJAX) ---
    public function canliGorevKontrol()
    {
        // Kullanıcı giriş yapmamışsa iptal et
        if (!auth()->check()) return response()->json(['yeni_gorev' => false]);

        $kullaniciId = auth()->id();

        // Bu personele atanmış ama BİLDİRİMİ EKRANA DÜŞMEMİŞ yeni görevi bul
        $yeniGorev = \App\Models\ArizaTalebi::where('user_id', $kullaniciId)
            ->where('durum', 'Beklemede')
            ->where('bildirim_gonderildi', 0) // Sadece bildirimi gitmeyenler
            ->first();

        if ($yeniGorev) {
            // Bildirimi 'gönderildi' olarak işaretle (Sürekli ötmesini engeller)
            $yeniGorev->bildirim_gonderildi = 1;
            $yeniGorev->save();

            return response()->json([
                'yeni_gorev' => true,
                'mesaj' => 'Yeni Bir Saha Görevi Atandı!',
                'il_ilce' => $yeniGorev->il . ' / ' . $yeniGorev->ilce,
                'sorun' => $yeniGorev->sorun_tanimi
            ]);
        }

        return response()->json(['yeni_gorev' => false]);
    }
    /**
     * ÇOKLU GÖREV İÇİN ROTA OPTİMİZASYONU (TSP - Nearest Neighbor Algoritması)
     * Personelin üzerinde bekleyen birden fazla görev varsa, personelin mevcut konumundan
     * başlayarak sırasıyla en yakın noktalara gitmesini sağlayacak "en kısa rotayı" çizer.
     */
    public function optimizeRota(Request $request)
    {
        $user = auth()->user();
        $lat = $request->lat ?? $user->lat;
        $lng = $request->lng ?? $user->lng;

        if (!$lat || !$lng) {
            return response()->json(['error' => 'Konumunuz bulunamadı. Lütfen tarayıcıdan konum izni verin.']);
        }

        // Personelin üzerindeki "Bekleyen" görevleri çek
        $arizalar = \App\Models\ArizaTalebi::where('user_id', $user->id)
                        ->where('durum', 'Beklemede')
                        ->get();

        if ($arizalar->isEmpty()) {
            return response()->json(['rota' => []]);
        }

        // En Yakın Komşu Algoritması
        $rota = [];
        $currentLat = $lat;
        $currentLng = $lng;
        $kalanArizalar = $arizalar->toArray();

        // Tüm arızalar rotaya eklenene kadar döngüye devam et
        while (count($kalanArizalar) > 0) {
            $enKisaMesafe = PHP_FLOAT_MAX;
            $enYakinIndex = -1;

            foreach ($kalanArizalar as $index => $ariza) {
                // Önceden yazdığımız Haversine fonksiyonunu kullanıyoruz
                $mesafe = $this->mesafeHesapla($currentLat, $currentLng, $ariza['lat'], $ariza['lng']);
                
                if ($mesafe < $enKisaMesafe) {
                    $enKisaMesafe = $mesafe;
                    $enYakinIndex = $index;
                }
            }

            // En yakını bulduk, rotaya ekle
            $secilen = $kalanArizalar[$enYakinIndex];
            $rota[] = $secilen;

            // Yeni başlangıç noktamız artık bu arızanın konumu oldu
            $currentLat = $secilen['lat'];
            $currentLng = $secilen['lng'];

            // Eklenen arızayı kalanlar listesinden çıkar ki tekrar hesaplanmasın
            array_splice($kalanArizalar, $enYakinIndex, 1);
        }

        return response()->json(['rota' => $rota]);
    }
    // --- TÜM ARIZALARI LİSTELEME (YÖNETİCİ İÇİN) ---
    public function arizaGecmisi()
    {
        // Bekleyen ve İşlemde olan arızalar (Aktif)
        $aktifArizalar = \App\Models\ArizaTalebi::with('kullanici') // Atanan personeli de çekiyoruz
                            ->whereIn('durum', ['Beklemede', 'İşlemde'])
                            ->orderBy('created_at', 'desc')
                            ->get();

        // Tamamlanmış, Çözülmüş veya İptal edilmiş arızalar (Geçmiş)
        $gecmisArizalar = \App\Models\ArizaTalebi::with('kullanici')
                            ->whereNotIn('durum', ['Beklemede', 'İşlemde'])
                            ->orderBy('updated_at', 'desc')
                            ->get();

        return view('ariza_gecmisi', compact('aktifArizalar', 'gecmisArizalar'));
    }

    // --- ARIZA SİLME FONKSİYONU ---
    public function arizaSil($id)
    {
        $ariza = \App\Models\ArizaTalebi::find($id);

        if ($ariza) {
            $ariza->delete();
            return redirect()->back()->with('basari', 'Arıza kaydı silindi.');
        }

        return redirect()->back()->with('hata', 'Kayıt bulunamadı!');
    }
    // Personelin yönetimden malzeme talep etmesi
    public function malzemeTalep(Request $request)
    {
        $request->validate([
            'malzeme_adi' => 'required',
            'adet' => 'required|min:1',
        ]);

        $talep = new \App\Models\MalzemeTalebi();
        $talep->user_id = auth()->id();
        $talep->malzeme_adi = $request->malzeme_adi;
        $talep->adet = $request->adet;
        $talep->aciklama = $request->aciklama;
        $talep->save();

        return redirect()->back()->with('basari', '📦 Stok takviye talebiniz yönetim birimine başarıyla iletildi.');
    }
    // --- 1. GENEL ENVANTER SAYFASINI AÇMA ---
    public function envanterYonetimi()
    {
        // Tüm malzemeleri A'dan Z'ye sıralı getir
        $malzemeler = \App\Models\Malzeme::orderBy('isim', 'asc')->get();
        
        // Personelden gelen malzeme taleplerini, en yeni en üstte olacak şekilde getir
        $talepler = \App\Models\MalzemeTalebi::with('kullanici')->orderBy('created_at', 'desc')->get();

        return view('envanter_yonetimi', compact('malzemeler', 'talepler'));
    }

    // --- 2. YENİ ENVANTER EKLEME ---
    public function envanterEkle(Request $request)
    {
    $request->validate([
        'isim' => 'required|string|max:255',
        'stok_miktari' => 'required|numeric|min:1',
        'birim' => 'required|string|max:50',
    ]);

    $malzeme = new \App\Models\Malzeme();
    $malzeme->isim = $request->isim;
    $malzeme->stok_miktari = $request->stok_miktari;
    $malzeme->birim = $request->birim;
    $malzeme->save();

    return redirect()->back()->with('basari', 'Yeni malzeme başarıyla stoka eklendi.');
    }

    // --- 3. ENVANTER SİLME ---
    public function envanterSil($id)
    {
        $malzeme = \App\Models\Malzeme::find($id);

        if ($malzeme) {
            $malzeme->delete();
            return redirect()->back()->with('basari', 'Malzeme sistemden silindi.');
        }

        return redirect()->back()->with('hata', 'Silinmek istenen malzeme bulunamadı.');
    }

    // --- 4. PERSONEL TALEBİNİ ONAYLAMA VEYA REDDETME ---
    public function talepDurumGuncelle($id, $durum)
    {
        // Gelen durum parametresi 'Onaylandı' veya 'Reddedildi' olacak
        $talep = \App\Models\MalzemeTalebi::find($id);
        if($talep) {
            $talep->durum = $durum;
            $talep->save();
        }
        return redirect()->back()->with('basari', 'Personel talebi durumu güncellendi: ' . $durum);
    }
    // --- 5. MEVCUT ENVANTERİN STOKUNU HIZLICA ARTIRMA ---
    public function stokArtir(Request $request, $id)
    {   
        $request->validate([
        'eklenecek_miktar' => 'required|numeric|min:1',
        ]);
        $malzeme = \App\Models\Malzeme::find($id);
        if($malzeme && $request->eklenecek_miktar > 0) {
            $malzeme->stok_miktari += $request->eklenecek_miktar;
            $malzeme->save();
            return redirect()->back()->with('basari', $malzeme->isim . ' stokuna başarıyla ' . $request->eklenecek_miktar . ' ' . $malzeme->birim . ' eklendi.');
        }
        return redirect()->back()->with('hata', 'Stok artırma işlemi başarısız oldu.');
    }
    public function konumTalepEt($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->konum_talep_edildi = true;
        $user->save();

        return response()->json(['status' => 'talep gönderildi']);
    }
    public function konumTalepKontrol()
    {
        if (!auth()->check()) return response()->json(['talep' => false]);

        $user = auth()->user();
        return response()->json(['talep' => (bool) $user->konum_talep_edildi]);
    }
    
    
    
    
}