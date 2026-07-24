<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cihaz; 
use App\Models\CihazLog;

class CihazController extends Controller
{
    /**
     * CİHAZ KAYIT FORMU (GET)
     * Sisteme yeni bir cihaz (modem, router vb.) eklemek için
     * gerekli olan HTML form sayfasını ekrana getirir.
     */
    public function formGoster()
    {
        return view('cihaz_form');
    }

    /**
     * CİHAZI VERİTABANINA KAYDETME (POST)
     * Formdan gelen verileri (isim, seri no, durum vb.) alır,
     * gerekli güvenlik kurallarından geçirir ve veritabanına kaydeder.
     */
    public function kaydet(Request $request)
    {
        // 1. FİLTRE (Doğrulama kuralları)
        // Formdan gelen verilerin boş olmamasını ve doğru formatta olmasını sağlar
        $request->validate([
            'isim' => 'required|min:3',
            'seri_no' => 'required|unique:cihazlar,seri_no', // Seri numarasının benzersiz olması zorunludur
            'durum' => 'required',
            'nokta_tipi' => 'required',
            'il' => 'required',
            'ilce' => 'required',
            'fotograf' => 'image|mimes:jpeg,png,jpg|max:2048' // Sadece maksimum 2MB'a kadar resim dosyaları kabul edilir
        ]);

        // Veritabanı modeli üzerinden yeni bir cihaz kaydı oluşturuyoruz
        $yeniCihaz = new Cihaz();
        $yeniCihaz->isim = $request->isim;
        $yeniCihaz->seri_no = $request->seri_no;
        $yeniCihaz->durum = $request->durum;
        
        // Yeni eklediğimiz adres ve tip bilgileri
        $yeniCihaz->nokta_tipi = $request->nokta_tipi;
        $yeniCihaz->il = $request->il;
        $yeniCihaz->ilce = $request->ilce;

        // 2. FOTOĞRAF İŞLEME DEVRESİ
        // Eğer kullanıcı bir fotoğraf yüklediyse, bunu sunucudaki 'cihaz_resimleri' klasörüne kaydet
        if ($request->hasFile('fotograf')) {
            $dosyaYolu = $request->file('fotograf')->store('cihaz_resimleri', 'public');
            $yeniCihaz->fotograf = $dosyaYolu;
        }

        // Cihaz verilerini kalıcı olarak veritabanına kaydet
        $yeniCihaz->save();

        // İşlem bittikten sonra cihazlar listesine yönlendir ve ekrana 'başarı' mesajı ver
        return redirect('/cihaz-listesi')->with('basari', 'Cihaz başarıyla kaydedildi.');
    }

    /**
     * CİHAZ LİSTELEME SAYFASI (GET)
     * Veritabanındaki tüm cihazları çeker ve tablo şeklinde gösterilmek üzere
     * 'cihaz_liste' isimli sayfaya (view) gönderir.
     */
    public function liste()
    {
        $tumCihazlar = Cihaz::all(); // Tüm cihazları veritabanından çek
        return view('cihaz_liste', compact('tumCihazlar')); // Blade dosyasına bu veriyi gönder
    }

    /**
     * CİHAZ DURUMU GÜNCELLEME (POST)
     * Belirli bir cihazın durumunu (Örn: "Aktif", "Arızalı") günceller
     * ve bu değişikliği 'kimin, ne zaman' yaptığını log (kayıt) altına alır.
     */
    public function durumGuncelle(Request $request, $id)
    {
        // 1. İşlem yapılacak cihazı veritabanında bul
        $cihaz = Cihaz::find($id);
        
        // Eğer cihaz bulunamazsa hata mesajıyla geri döndür
        if (!$cihaz) {
            return redirect()->back()->with('hata', 'Cihaz bulunamadı.');
        }

        $eskiDurum = $cihaz->durum;
        $yeniDurum = $request->yeni_durum;

        // 2. MANTIK KAPISI: Eğer aynı durum seçildiyse (değişiklik yoksa) boşuna veritabanına yazma
        if ($eskiDurum != $yeniDurum) {
            
            // --- A) KARA KUTUYA YAZMA İŞLEMİ (LOGLAMA) ---
            // Yapılan bu değişikliği log tablosuna kaydederek geçmişe dönük izlenebilirlik sağlar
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

    /**
     * CİHAZ DETAY VE LOG SAYFASI (GET)
     * Tıklanan cihazın tüm detaylarını ve bugüne kadar geçirdiği tüm
     * durum değişikliklerini (logları) kullanıcılarıyla birlikte ekrana basar.
     */
    public function detay($id)
    {
        // 1. İlgili cihazı ve onun geçmiş loglarını (kullanıcı bilgileriyle birlikte) getir
        $cihaz = Cihaz::with(['loglar.kullanici'])->find($id);
        
        if (!$cihaz) {
            return redirect('/cihaz-listesi')->with('hata', 'Cihaz bulunamadı.');
        }

        return view('cihaz_detay', compact('cihaz'));
    }
}