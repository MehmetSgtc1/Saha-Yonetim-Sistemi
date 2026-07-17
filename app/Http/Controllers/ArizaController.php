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

    public function iseBasla(Request $request, $id) {
        $ariza = ArizaTalebi::find($id);
        if ($ariza) {
            $path = $request->file('baslangic_foto')->store('arizalar', 'public');
            $ariza->update([
                'baslangic_foto' => $path,
                'tahmini_sure' => $request->tahmini_sure,
                'is_baslangic_saati' => Carbon::now(),
                'durum' => 'İşlemde'
            ]);
            auth()->user()->update(['durum' => 'Mesgul']); 
        }
        return redirect('/muhendis-paneli');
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
}