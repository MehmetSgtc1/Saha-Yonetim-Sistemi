<?php

namespace App\Http\Controllers;

use App\Models\ArizaTalebi;
use App\Models\Cihaz;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Malzeme;
use Illuminate\Support\Facades\DB; // DB kullanımını ekledik

class ArizaController extends Controller
{
    // --- ÇAĞRI MERKEZİ İŞLEMLERİ ---
    
    // 404 hatasını çözen fonksiyon: Çağrı merkezi sayfasını açar
    public function cagriMerkeziIndex()
    {
        $bolgeler = DB::table('bolgeler')->get();
        return view('cagri_merkezi', compact('bolgeler'));
    }

    // Çağrı kaydeden fonksiyon
    public function cagriKaydet(Request $request) {
        ArizaTalebi::create([
            'bolge_id' => $request->bolge_id,
            'sorun_tanimi' => $request->sorun_tanimi,
            'durum' => 'Beklemede',
            'user_id' => null 
        ]);
        return redirect('/cagri-merkezi')->with('success', 'Çağrı sisteme düştü, merkez ekibi yönlendirecek.');
    }

    // --- MÜHENDİS SAHA İŞLEMLERİ ---

    public function muhendisListesi() 
{
    // 'with' kısmına 'cihaz' eklediğinden emin ol
    $arizalar = \App\Models\ArizaTalebi::with(['cihaz', 'bolge'])
                                ->where('user_id', auth()->id())
                                ->where('durum', '!=', 'Tamamlandı')
                                ->get();
                                
    $malzemeler = \App\Models\Malzeme::all(); 
    
    return view('muhendis_paneli', compact('arizalar', 'malzemeler'));
}

    public function konumGuncelle(Request $request) {
        if(auth()->check()) {
            auth()->user()->update([
                'lat' => $request->lat,
                'lng' => $request->lng
            ]);
            return response()->json(['status' => 'success']);
        }
    }

    public function iseBasla(Request $request, $id) 
{
    $ariza = \App\Models\ArizaTalebi::with('bolge')->findOrFail($id);
    
    // 1. MÜHENDİSİN ANLIK KONUMUNU ALIYORUZ
    $muhendisLat = $request->lat;
    $muhendisLng = $request->lng;
    
    // 2. BÖLGENİN (ARIZANIN) KONUMUNU ALIYORUZ (SENİN SÜTUN İSİMLERİNLE)
    $bolgeLat = $ariza->bolge->lat;  // Güncellendi!
    $bolgeLng = $ariza->bolge->lng;  // Güncellendi!

    // KATI KURAL 1: Mühendisten konum gelmediyse (GPS kapalıysa vb.) İZİN VERME
    if (empty($muhendisLat) || empty($muhendisLng)) {
        return redirect()->back()->with('hata', '🔒 Güvenlik: Konumunuz alınamadığı için işleme başlanamaz. Lütfen GPS ayarlarınızı kontrol edin.');
    }

    // KATI KURAL 2: Bölgenin konumu sistemde kayıtlı değilse İZİN VERME
    if (empty($bolgeLat) || empty($bolgeLng)) {
        return redirect()->back()->with('hata', '🔒 Sistem Hatası: Arıza bölgesinin koordinatları eksik. Lütfen yöneticiye bildirin.');
    }

    // KATI KURAL 3: Mesafe Hesaplama ve Sınır Kontrolü
    $mesafe = $this->mesafeHesapla($muhendisLat, $muhendisLng, $bolgeLat, $bolgeLng);
    
    // Eğer 2 kilometreden (2000 metre) uzaksa KESİNLİKLE İZİN VERME!
    if ($mesafe > 2000) {
        $mesafeKm = round($mesafe / 1000, 1); 
        return redirect()->back()->with('hata', "🔒 Bölgeye Çok Uzaksınız! (Aranızdaki mesafe: $mesafeKm km). Görevi başlatmak için alana gitmelisiniz.");
    }

    // --- TÜM GÜVENLİK DUVARLARINI GEÇTİYSE İŞİ BAŞLAT ---
    $ariza->durum = 'İşlemde';
    // ... Varsa fotoğraf kaydetme kodların burada kalacak ...
    $ariza->save();

    return redirect()->back()->with('basari', 'Görevinize başarıyla başladınız. Kolay gelsin!');
}

// Controller'ın en altına şu Matematiksel Mesafe Hesaplama (Haversine) fonksiyonunu ekle:
private function mesafeHesapla($lat1, $lon1, $lat2, $lon2) {
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
    $c = 2 * asin(sqrt($a));
    $earthRadius = 6371000; // Dünya yarıçapı (metre)
    return $earthRadius * $c; // Metre cinsinden döner
}

    public function tamamla(Request $request, $id) 
    {
        $ariza = ArizaTalebi::find($id);
        
        if ($ariza) {
            $path = $request->file('bitis_foto')->store('arizalar', 'public');

            $ariza->update([
                'bitis_foto' => $path,
                'cozum_notu' => $request->cozum_notu,
                'is_bitis_saati' => Carbon::now(),
                'ekip_sayisi' => $request->ekip_sayisi,
                'ekip_uyeleri' => $request->ekip_uyeleri,
                'durum' => 'Tamamlandı'
            ]);

            if($request->has('malzemeler')) {
                foreach ($request->malzemeler as $malzemeId => $miktar) {
                    if ($miktar > 0) {
                        $ariza->malzemeler()->attach($malzemeId, ['miktar' => $miktar]);
                        Malzeme::find($malzemeId)->decrement('stok_miktari', $miktar);
                    }
                }
            }
            auth()->user()->update(['durum' => 'Musait']);
        }
        return redirect('/muhendis-paneli');
    }
    
    // --- ADMİN OPERASYON İŞLEMLERİ ---

    public function olusturForm() {
        $bekleyenTalepler = ArizaTalebi::with('bolge')->whereNull('user_id')->get();
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        return view('ariza_olustur', compact('bekleyenTalepler', 'personeller'));
    }

    public function kaydet(Request $request) {
        $ariza = ArizaTalebi::find($request->ariza_id);
        if ($ariza) {
            $ariza->update([
                'user_id' => $request->user_id
            ]);
        }
        return redirect('/admin-dashboard')->with('success', 'Ekip başarıyla sahaya yönlendirildi.');
    }
    public function beklemeyeAl(Request $request, $id) 
{
    $ariza = \App\Models\ArizaTalebi::findOrFail($id);
    
    // Durumu güncelliyoruz
    $ariza->durum = 'Parça Bekliyor'; 
    
    // Neden beklediğini çözüm notuna ön ek ile ekliyoruz
    $ariza->cozum_notu = "⏳ BEKLETİLİYOR: " . $request->bekleme_sebebi;
    $ariza->save();

    // İşlem bitince mühendisi kendi sayfasına geri gönderiyoruz
    return redirect()->back()->with('basari', 'Görev başarıyla beklemeye alındı.');
}
}