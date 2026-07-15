<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bolge; // Master Çipimiz
use App\Models\Cihaz; // Slave Çipimiz
use App\Models\CihazLog; // BU SATIRI EKLEMEYİ UNUTMA!

class CihazController extends Controller
{
    // Ana sayfada cihaz kayıt formunu gösterecek fonksiyon
    public function formGoster()
    {
        // Formdaki açılır liste için tüm bölgeleri veritabanından çekiyoruz
        $bolgeler = Bolge::all(); 
        
        // Verileri 'cihaz_form' adındaki ekrana yolluyoruz
        return view('cihaz_form', compact('bolgeler'));
    }
    // Cihazı veritabanına kaydeden fonksiyon
    public function kaydet(Request $request)
    {
        // 1. FİLTRE (Fotoğraf eklendi)
        $request->validate([
            'isim' => 'required|min:3',
            'seri_no' => 'required|unique:cihazlar,seri_no', 
            'durum' => 'required',
            'bolge_id' => 'required|exists:bolgeler,id',
            'fotograf' => 'image|mimes:jpeg,png,jpg|max:2048' // Sadece 2MB'a kadar resim dosyaları
        ]);

        $yeniCihaz = new Cihaz();
        $yeniCihaz->isim = $request->isim;
        $yeniCihaz->seri_no = $request->seri_no;
        $yeniCihaz->durum = $request->durum;
        $yeniCihaz->bolge_id = $request->bolge_id;

        // 2. FOTOĞRAF İŞLEME DEVRESİ
        // Eğer formdan 'fotograf' adında bir dosya sinyali geldiyse:
        if ($request->hasFile('fotograf')) {
            // Dosyayı 'public/cihaz_resimleri' klasörüne kaydet ve yolunu al
            $dosyaYolu = $request->file('fotograf')->store('cihaz_resimleri', 'public');
            // Bu yolu veritabanındaki pime yaz
            $yeniCihaz->fotograf = $dosyaYolu;
        }

        $yeniCihaz->save();

        return redirect('/cihaz-listesi');
    }

    // Cihazları veritabanından çekip ekrana basan fonksiyon
    public function liste()
    {
        $tumCihazlar = Cihaz::all();
        return view('cihaz_liste', compact('tumCihazlar'));
    }
    // Cihazın durumunu güncelleyen ve log tutan fonksiyon
    public function durumGuncelle(Request $request, $id)
    {
        // 1. Cihazı bul
        $cihaz = Cihaz::find($id);
        
        $eskiDurum = $cihaz->durum;
        $yeniDurum = $request->yeni_durum;

        // 2. MANTIK KAPISI: Eğer adam aynı durumu seçip butona basarsa boşuna log tutma!
        // Sadece durum gerçekten değiştiyse devreye gir:
        if ($eskiDurum != $yeniDurum) {
            
            // --- A) KARA KUTUYA YAZMA İŞLEMİ ---
            $log = new CihazLog();
            $log->cihaz_id = $cihaz->id;
            $log->user_id = auth()->user()->id; // İşlemi yapan aktif mühendisin ID'si!
            $log->eski_durum = $eskiDurum;
            $log->yeni_durum = $yeniDurum;
            $log->save();

            // --- B) CİHAZIN ANA DURUMUNU GÜNCELLEME İŞLEMİ ---
            $cihaz->durum = $yeniDurum;
            $cihaz->save();
        }

        return redirect('/cihaz-listesi');
    }
    public function detay($id)
    {
        // 1. İlgili cihazı ve onun geçmiş loglarını (tarihe göre sıralı) getir
        $cihaz = Cihaz::with(['loglar.kullanici'])->find($id);
        
        return view('cihaz_detay', compact('cihaz'));
    }

}