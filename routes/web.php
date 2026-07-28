<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PersonelController;
use App\Http\Controllers\ArizaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RolYonetimiController;

/*
|--------------------------------------------------------------------------
| 1. HERKESE AÇIK ROTALAR
|--------------------------------------------------------------------------
*/
Route::get('/giris', [AuthController::class, 'girisEkrani'])->name('login');
Route::post('/giris-yap', [AuthController::class, 'girisYap']);
Route::get('/cagri-merkezi', [ArizaController::class, 'cagriMerkeziIndex']);
Route::post('/cagri-kaydet', [ArizaController::class, 'cagriKaydet']);

/*
|--------------------------------------------------------------------------
| 2. KİLİTLİ ROTALAR — sadece giriş kontrolü (herkese açık, ortak alan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        if (auth()->check()) {
            $user = auth()->user();
            
            // Kullanıcının sahip olduğu ilk yetkili sayfaya yönlendir
            if ($user->izniVarMi('admin_dashboard')) {
                return redirect('/admin-dashboard');
            } elseif ($user->izniVarMi('muhendis_paneli')) {
                return redirect('/muhendis-paneli');
            } elseif ($user->izniVarMi('harita_goruntule')) {
                return redirect('/harita');
            } elseif ($user->izniVarMi('envanter_goruntule')) {
                return redirect('/envanter-yonetimi');
            } elseif ($user->izniVarMi('personel_goruntule')) {
                return redirect('/personel');
            } elseif ($user->izniVarMi('ariza_olustur')) {
                return redirect('/ariza-olustur');
            } elseif ($user->izniVarMi('rol_yonetimi')) {
                return redirect('/rol-yonetimi');
            }
            
            // Hiçbir sayfa yetkisi yoksa
            abort(403, 'Sisteme giriş yaptınız ancak herhangi bir paneli görüntüleme yetkiniz bulunmamaktadır. Lütfen sistem yöneticinizle iletişime geçin.');
        }
        return redirect('/giris');
    });

    Route::get('/cikis', [AuthController::class, 'cikis']);

    // --- SAHA (MÜHENDİS/TEKNİSYEN) İZİNLİ ROTALAR ---
    Route::middleware('izin:muhendis_paneli')->group(function () {
        Route::get('/muhendis-paneli', [ArizaController::class, 'muhendisListesi']);
    });

    Route::middleware('izin:ariza_basla')->group(function () {
        Route::post('/ariza-basla/{id}', [ArizaController::class, 'iseBasla']);
    });

    Route::middleware('izin:ariza_tamamla')->group(function () {
        Route::post('/ariza-tamamla/{id}', [ArizaController::class, 'tamamla']);
    });

    Route::middleware('izin:ariza_beklet')->group(function () {
        Route::post('/ariza-beklet/{id}', [ArizaController::class, 'beklemeyeAl']);
    });

    // Konum güncelleme herkese (giriş yapmış herkes kendi konumunu gönderebilir)
    Route::post('/konum-guncelle', [ArizaController::class, 'konumGuncelle']);

    Route::middleware('izin:harita_goruntule')->group(function () {
        Route::post('/optimize-rota', [ArizaController::class, 'optimizeRota']);
        Route::get('/personellerin-konumlari', [DashboardController::class, 'personelKonumlari']);
    });

    Route::middleware('izin:malzeme_talep')->group(function () {
        Route::post('/malzeme-talep', [ArizaController::class, 'malzemeTalep']);
    });

    // Canlı kontrol ve konum-talep-kontrol — giriş yapmış herkes için (bildirim amaçlı, izin gerektirmez)
    Route::get('/canli-kontrol', [ArizaController::class, 'canliGorevKontrol']);
    Route::get('/konum-talep-kontrol', [ArizaController::class, 'konumTalepKontrol']);

    // --- PERSONEL YÖNETİMİ ---
    Route::middleware('izin:personel_goruntule')->group(function () {
        Route::get('/personel', [PersonelController::class, 'index']);
    });

    Route::middleware('izin:personel_ekle')->group(function () {
        Route::post('/personel-ekle', [PersonelController::class, 'ekle']);
        Route::post('/personel/ekle', [PersonelController::class, 'ekle']);
    });

    Route::middleware('izin:personel_sil')->group(function () {
        Route::post('/personel/sil/{id}', [PersonelController::class, 'sil']);
    });

    // --- ADMİN DASHBOARD VE ARIZA YÖNETİMİ ---
    Route::middleware('izin:admin_dashboard')->group(function () {
        Route::get('/admin-dashboard', [DashboardController::class, 'index']);
    });

    Route::middleware('izin:ariza_olustur')->group(function () {
        Route::get('/ariza-olustur', [ArizaController::class, 'olusturForm']);
        Route::post('/ariza-kaydet', [ArizaController::class, 'kaydet']);
    });

    Route::middleware('izin:harita_goruntule')->group(function () {
        Route::get('/harita', [DashboardController::class, 'harita']);
    });

    Route::middleware('izin:ariza_otomatik_ata')->group(function () {
        Route::post('/ariza/otomatik-ata/{id}', [ArizaController::class, 'otomatikAta']);
    });

    Route::middleware('izin:ariza_gecmisi')->group(function () {
        Route::get('/ariza-gecmisi', [ArizaController::class, 'arizaGecmisi']);
    });

    Route::middleware('izin:ariza_sil')->group(function () {
        Route::post('/ariza-sil/{id}', [ArizaController::class, 'arizaSil']);
    });

    // --- ENVANTER VE MALZEME YÖNETİMİ ---
    Route::middleware('izin:envanter_goruntule')->group(function () {
        Route::get('/envanter-yonetimi', [ArizaController::class, 'envanterYonetimi']);
    });

    Route::middleware('izin:envanter_ekle')->group(function () {
        Route::post('/envanter-ekle', [ArizaController::class, 'envanterEkle']);
    });

    Route::middleware('izin:envanter_sil')->group(function () {
        Route::post('/envanter-sil/{id}', [ArizaController::class, 'envanterSil']);
    });

    Route::middleware('izin:talep_durum_guncelle')->group(function () {
        Route::post('/talep-durum/{id}/{durum}', [ArizaController::class, 'talepDurumGuncelle']);
    });

    Route::middleware('izin:envanter_stok_artir')->group(function () {
        Route::post('/envanter-stok-artir/{id}', [ArizaController::class, 'stokArtir']);
    });

    // --- KONUM TALEP SİSTEMİ (Admin/Yönetici) ---
    Route::middleware('izin:konum_talep_et')->group(function () {
        Route::post('/konum-talep-et/{id}', [ArizaController::class, 'konumTalepEt']);
        Route::get('/personel-konum/{id}', [ArizaController::class, 'personelKonum']);
    });

    // --- ROL VE YETKİ YÖNETİMİ (yalnızca ileride oluşturacağımız ekran) ---
    Route::middleware('izin:rol_yonetimi')->group(function () {
    Route::get('/rol-yonetimi', [RolYonetimiController::class, 'index']);
    Route::get('/rol-izinleri/{id}', [RolYonetimiController::class, 'rolIzinleri']);
    Route::post('/rol-ekle', [RolYonetimiController::class, 'rolEkle']);
    Route::post('/rol-sil/{id}', [RolYonetimiController::class, 'rolSil']);
    Route::post('/rol-izin-guncelle/{id}', [RolYonetimiController::class, 'izinGuncelle']);
    });

});