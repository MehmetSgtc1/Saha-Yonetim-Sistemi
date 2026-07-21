<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cihaz; 
use App\Models\CihazLog;

class CihazController extends Controller
{
    // Ana sayfada cihaz kayıt formunu gösterecek fonksiyon
    public function formGoster()
    {
        // Eski Bolge bağımlılığı kaldırıldı. Cihaz formu artık hatasız açılacak.
        return view('cihaz_form');
    }

    // Cihazı veritabanına kaydeden fonksiyon
    public function kaydet(Request $request)
    {
        // 1. FİLTRE (Doğrulama kuralları)
        $request->validate([
            'isim' => 'required|min:3',
            'seri_no' => 'required|unique:cihazlar,seri_no', 
            'durum' => 'required',
            'nokta_tipi' => 'required',
            'il' => 'required',
            'ilce' => 'required',
            'fotograf' => 'image|mimes:jpeg,png,jpg|max:2048' // Sadece 2MB'a kadar resim dosyaları
        ]);

        $yeniCihaz = new Cihaz();
        $yeniCihaz->isim = $request->isim;
        $yeniCihaz->seri_no = $request->seri_no;
        $yeniCihaz->durum = $request->durum;
        
        // Yeni eklediğimiz adres ve tip bilgileri
        $yeniCihaz->nokta_tipi = $request->nokta_tipi;
        $yeniCihaz->il = $request->il;
        $yeniCihaz->ilce = $request->ilce;

        // 2. FOTOĞRAF İŞLEME DEVRESİ
        if ($request->hasFile('fotograf')) {
            $dosyaYolu = $request->file('fotograf')->store('cihaz_resimleri', 'public');
            $yeniCihaz->fotograf = $dosyaYolu;
        }

        $yeniCihaz->save();

        return redirect('/cihaz-listesi')->with('basari', 'Cihaz başarıyla kaydedildi.');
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
        
        if (!$cihaz) {
            return redirect()->back()->with('hata', 'Cihaz bulunamadı.');
        }

        $eskiDurum = $cihaz->durum;
        $yeniDurum = $request->yeni_durum;

        // 2. MANTIK KAPISI: Eğer aynı durum seçildiyse boşuna log tutma
        if ($eskiDurum != $yeniDurum) {
            
            // --- A) KARA KUTUYA YAZMA İŞLEMİ ---
            $log = new CihazLog();
            $log->cihaz_id = $cihaz->id;
            $log->user_id = auth()->user()->id; // İşlemi yapan aktif kullanıcının ID'si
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
        // 1. İlgili cihazı ve onun geçmiş loglarını getir
        $cihaz = Cihaz::with(['loglar.kullanici'])->find($id);
        
        if (!$cihaz) {
            return redirect('/cihaz-listesi')->with('hata', 'Cihaz bulunamadı.');
        }

        return view('cihaz_detay', compact('cihaz'));
    }
}