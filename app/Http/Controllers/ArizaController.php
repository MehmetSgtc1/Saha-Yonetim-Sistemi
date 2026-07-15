<?php

namespace App\Http\Controllers;

use App\Models\ArizaTalebi;
use App\Models\Cihaz;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Malzeme;

class ArizaController extends Controller
{
    // Mühendisin üzerindeki görevleri listele
    public function muhendisListesi() 
    {
        $arizalar = \App\Models\ArizaTalebi::where('user_id', auth()->id())
                               ->where('durum', '!=', 'Tamamlandı')
                               ->get();
                               
        // YENİ: Depodaki tüm malzemeleri mühendis paneline gönderiyoruz
        $malzemeler = \App\Models\Malzeme::all(); 
        
        return view('muhendis_paneli', compact('arizalar', 'malzemeler'));
    }

    // YENİ: Personelin anlık konumunu veritabanına kaydeder (Arka planda çalışır)
    public function konumGuncelle(Request $request) {
        if(auth()->check()) {
            auth()->user()->update([
                'lat' => $request->lat,
                'lng' => $request->lng
            ]);
            return response()->json(['status' => 'success']);
        }
    }

    // GÜNCELLEME: İşe başlandığında personeli "Meşgul" yapıyoruz
    public function iseBasla(Request $request, $id) {
        $ariza = ArizaTalebi::find($id);
        if ($ariza) {
            $path = $request->file('baslangic_foto')->store('arizalar', 'public');
            $ariza->update([
                'baslangic_foto' => $path,
                'tahmini_sure' => $request->tahmini_sure,
                'is_baslangic_saati' => \Carbon\Carbon::now(),
                'durum' => 'İşlemde'
            ]);
            
            // Personel işe başladığı an MEŞGUL oluyor
            auth()->user()->update(['durum' => 'Mesgul']); 
        }
        return redirect('/muhendis-paneli');
    }

    // GÜNCELLEME: Admin arıza atadığında personeli artık doğrudan meşgul YAPMIYORUZ.

    // GÖREV 2: İşi Bitirme (Bitiş Fotosu + Çözüm + Malzemeler)
    public function tamamla(Request $request, $id) 
    {
        $ariza = ArizaTalebi::find($id);
        
        if ($ariza) {
            $path = $request->file('bitis_foto')->store('arizalar', 'public');

            $ariza->update([
                'bitis_foto' => $path,
                'cozum_notu' => $request->cozum_notu,
                'is_bitis_saati' => Carbon::now(), // BİTİŞ SAATİNİ KAYDET
                'ekip_sayisi' => $request->ekip_sayisi,
                'ekip_uyeleri' => $request->ekip_uyeleri,
                'durum' => 'Tamamlandı'
            ]);

            // Malzemeleri stoktan düşme mantığı (Eğer formdan malzeme geldiyse)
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
    
    // ADMİN YÖNLENDİRME EKRANI
    public function olusturForm() {
        // Cihaz yerine 'bolge' ilişkisini çekiyoruz
        $bekleyenTalepler = \App\Models\ArizaTalebi::with('bolge')->whereNull('user_id')->get();
        $personeller = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
        return view('ariza_olustur', compact('bekleyenTalepler', 'personeller'));
    }

    // ADMİNİN HAVUZDAKİ ARIZAYA EKİP ATAMASI
    public function kaydet(Request $request) {
        $ariza = \App\Models\ArizaTalebi::find($request->ariza_id);
        if ($ariza) {
            $ariza->update([
                'user_id' => $request->user_id // Sadece ekip atanıyor, görev başlıyor!
            ]);
        }
        return redirect('/admin-dashboard')->with('success', 'Ekip başarıyla sahaya yönlendirildi.');
    }
    // DIŞARIDAN GELEN ARIZAYI HAVUZA AL
    public function cagriKaydet(Request $request) {
        \App\Models\ArizaTalebi::create([
            'bolge_id' => $request->bolge_id, // Artık doğrudan bölge kaydediliyor
            'sorun_tanimi' => $request->sorun_tanimi,
            'durum' => 'Beklemede',
            'user_id' => null 
        ]);
        return redirect('/cagri-merkezi')->with('success', 'Çağrı sisteme düştü, merkez ekibi yönlendirecek.');
    }
}