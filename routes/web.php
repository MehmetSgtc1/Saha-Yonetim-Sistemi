<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CihazController;
use App\Models\User; // Sistemin varsayılan kullanıcı modeli
use App\Http\Controllers\AuthController; // Kullanıcı giriş/çıkış işlemlerini yöneten sınıf
use App\Http\Controllers\PersonelController;
use App\Http\Controllers\ArizaController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| KURULUM ROTASI
|--------------------------------------------------------------------------
| Sistemin ilk kurulumunda veritabanında yönetici kullanıcısı oluşturmak için 
| sadece 1 kere tarayıcıdan gidilmesi (çalıştırılması) gereken rota.
*/
Route::get('/kurulum1', function () {
    User::create([
        'name' => 'Sistem Yöneticisi',
        'email' => 'admin@test.com',
        'password' => bcrypt('123456') // bcrypt: Şifreyi veritabanında kırılmaz (hash) formata dönüştürür
    ]);
    return 'Yönetici hesabı başarıyla lehimlendi!';
});

/*
|--------------------------------------------------------------------------
| 1. HERKESE AÇIK ROTALAR (Giriş Yapılmadan Görülebilen Sayfalar)
|--------------------------------------------------------------------------
*/
// Kullanıcının giriş yapacağı form ekranını gösterir
Route::get('/giris', [AuthController::class, 'girisEkrani'])->name('login');

// Formdan gelen e-posta ve şifreyi kontrol edip sisteme giriş yaptırır
Route::post('/giris-yap', [AuthController::class, 'girisYap']);

// Müşterilerin/Kullanıcıların sisteme giriş yapmadan arıza kaydı bırakabileceği form ekranı
Route::get('/cagri-merkezi', [ArizaController::class, 'cagriMerkeziIndex']);

// Çağrı merkezinden (formdan) gelen arıza bilgilerini veritabanına kaydeder
Route::post('/cagri-kaydet', [ArizaController::class, 'cagriKaydet']);

/*
|--------------------------------------------------------------------------
| 2. KİLİTLİ ROTALAR (Güvenlik Duvarı)
|--------------------------------------------------------------------------
| 'auth' middleware (ara katman) sayesinde, bu bloğun içindeki hiçbir rotaya/sayfaya 
| sisteme giriş yapmayan birisi ulaşamaz. URL'yi bilse bile giriş ekranına atılır.
*/
Route::middleware('auth')->group(function () {
    
    /* 
    * ANA SAYFA YÖNLENDİRİCİSİ ('/' rotası)
    * Kullanıcı 'siteadi.com/' adresine girdiğinde kim olduğuna bakıp ilgili panele yönlendirir.
    */
    Route::get('/', function () {
        // Eğer kullanıcı sisteme giriş yapmışsa (Oturum açıksa):
        if (auth()->check()) {
            $rol = auth()->user()->rol; // Veritabanındaki aktif kullanıcının rol kolonunu alıyoruz

            // Yöneticiyse (Admin) yönetim paneline gönder
            if ($rol == 'admin') {
                return redirect('/admin-dashboard'); 
            } 
            // Yönetici değilse (Mühendis/Teknisyen ise) sahadaki görev paneline gönder
            else {
                return redirect('/muhendis-paneli'); 
            }
        }
        // Eğer giriş yapmamışsa doğrudan Login ekranına gönder
        return redirect('/login');
    });
    
    // Yöneticinin sisteme yeni bir cihaz eklemesini sağlayan rota
    Route::post('/cihaz-kaydet', [CihazController::class, 'kaydet']);
    
    // Sistemdeki tüm kayıtlı cihazların listelendiği sayfayı getirir
    Route::get('/cihaz-listesi', [CihazController::class, 'liste']);
    
    // Bir cihazın (Örn: Bozuk, Çalışıyor) durumunu hızlıca güncellemeyi sağlar
    Route::post('/cihaz-guncelle/{id}', [CihazController::class, 'durumGuncelle']);
    
    // Cihazın geçmiş loglarını (kim ne zaman değiştirdi) ve detaylarını gösterir
    Route::get('/cihaz-detay/{id}', [CihazController::class, 'detay']);
    
    // Kullanıcının güvenli şekilde oturumunu kapatıp çıkış yapmasını sağlar
    Route::get('/cikis', [AuthController::class, 'cikis']);

    // --- PERSONEL YÖNETİMİ ROTALARI ---
    Route::get('/personel', [PersonelController::class, 'index']); // Personel listesi sayfası
    Route::post('/personel-ekle', [PersonelController::class, 'ekle']); // Yeni personel kaydı
    Route::post('/personel/ekle', [PersonelController::class, 'ekle']); // (Yedek rota)
    Route::get('/personel-sil/{id}', [PersonelController::class, 'sil']); // Personel kaydını siler
    Route::post('/personel/sil/{id}', [PersonelController::class, 'sil']); // (Yedek rota)
    
    // --- MÜHENDİS (SAHA) İŞLEMLERİ ROTALARI ---
    // Mühendisin üzerine atanmış kendi görevlerini gördüğü ekran
    Route::get('/muhendis-paneli', [ArizaController::class, 'muhendisListesi']);
    
    // Mühendisin arıza noktasına ulaştığında görevi "İşlemde" olarak başlattığı rota
    Route::post('/ariza-basla/{id}', [ArizaController::class, 'iseBasla']);
    
    // Mühendisin işi bitirip "Tamamlandı" olarak işaretlediği ve malzemeleri düştüğü rota
    Route::post('/ariza-tamamla/{id}', [ArizaController::class, 'tamamla']);

    // Eksik parça vb. durumlarda görevi "Beklemeye" aldığı rota
    Route::post('/ariza-beklet/{id}', [ArizaController::class, 'beklemeyeAl']);
    
    // Mühendisin arka planda anlık konum bilgisini sisteme gönderdiği rota
    Route::post('/konum-guncelle', [ArizaController::class, 'konumGuncelle']);
    
    // Yapay zeka ile mühendisin rotasını optimize eden (en kısa yol) rota
    Route::post('/optimize-rota', [ArizaController::class, 'optimizeRota']);
    
    // --- ADMİN (YÖNETİCİ) OPERASYON ROTALARI ---
    // Yöneticinin sisteme girdiği ana gösterge (istatistik) paneli
    Route::get('/admin-dashboard', [DashboardController::class, 'index']);

    // Yöneticinin yeni bir saha arızası (görev) oluşturduğu form ekranı
    Route::get('/ariza-olustur', [ArizaController::class, 'olusturForm']);

    // Yöneticinin oluşturduğu arızayı veritabanına kaydeden veya güncelleyen rota
    Route::post('/ariza-kaydet', [ArizaController::class, 'kaydet']);

    // Sahadaki ekipleri ve bekleyen arızaları canlı harita üzerinde gösteren sayfa
    Route::get('/harita', [DashboardController::class, 'harita']);

    // Arızayı yapay zeka algoritması ile mesafeye göre "En Yakın Müsait" personele otomatik atar
    Route::post('/ariza/otomatik-ata/{id}', [ArizaController::class, 'otomatikAta']);
    
    // Personele yeni görev atandığında ekrana anlık bildirim düşmesini sağlayan ajax rotası
    Route::get('/canli-kontrol', [ArizaController::class, 'canliGorevKontrol']);
    
    // Arıza Yönetimi ve Silme İşlemleri
    Route::get('/ariza-gecmisi', [ArizaController::class, 'arizaGecmisi']); // Tüm geçmiş işleri listeler
    Route::post('/ariza-sil/{id}', [ArizaController::class, 'arizaSil']); // Arızayı sistemden siler
    
    // --- ENVANTER VE MALZEME YÖNETİMİ ROTALARI ---
    // Yönetici için depo ve malzeme yönetim paneli
    Route::get('/envanter-yonetimi', [ArizaController::class, 'envanterYonetimi']);
    
    // Depoya yeni türde bir malzeme (Örn: Modem, Kablo) ekler
    Route::post('/envanter-ekle', [ArizaController::class, 'envanterEkle']);
    
    // Seçili malzemeyi depodan tamamen siler
    Route::post('/envanter-sil/{id}', [ArizaController::class, 'envanterSil']);
    
    // Sahadaki personelin yönetimden malzeme talep etmesini sağlar
    Route::post('/malzeme-talep', [ArizaController::class, 'malzemeTalep']);
    
    // Personelin yaptığı malzeme talebini adminin Onaylaması veya Reddetmesi
    Route::post('/talep-durum/{id}/{durum}', [ArizaController::class, 'talepDurumGuncelle']);
    
    // Var olan bir malzemenin sayısını (stok adedini) hızlıca artırmayı sağlar
    Route::post('/envanter-stok-artir/{id}', [ArizaController::class, 'stokArtir']);

});
