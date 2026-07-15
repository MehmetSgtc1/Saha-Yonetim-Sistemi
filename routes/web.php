<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CihazController;
use App\Models\User; // Sistemin varsayılan kullanıcı çipi
use App\Http\Controllers\AuthController; // Birazdan üreteceğimiz giriş işlemcisi
use App\Http\Controllers\BolgeController; // Sadece bu satır olmalı, farklı bir namespace varsa sil.
use App\Http\Controllers\PersonelController;
use App\Http\Controllers\ArizaController;


// SADECE 1 KERE ÇALIŞTIRACAĞIMIZ KURULUM ROTASI
Route::get('/kurulum1', function () {
    User::create([
        'name' => 'Sistem Yöneticisi',
        'email' => 'admin@test.com',
        'password' => bcrypt('123456') // bcrypt: Şifreyi kırılmaz bir koda dönüştürür
    ]);
    return 'Yönetici hesabı başarıyla lehimlendi!';
});
// 1. HERKESE AÇIK ROTALAR
Route::get('/giris', [AuthController::class, 'girisEkrani'])->name('login');
Route::post('/giris-yap', [AuthController::class, 'girisYap']);
Route::get('/kurulum', function () { /* kurulum kodların burada duruyor */ });

// 2. KİLİTLİ ROTALAR (Güvenlik Duvarı)
Route::middleware('auth')->group(function () {
    
    // ANA SAYFA: Cihaz kayıt formunu aç
    Route::get('/', [CihazController::class, 'formGoster']);
    // 1. Formdan gelen verileri kaydetme rotası (POST)
    Route::post('/cihaz-kaydet', [CihazController::class, 'kaydet']);
    
    // 2. Kaydedilen cihazları listeleme rotası (GET)
    Route::get('/cihaz-listesi', [CihazController::class, 'liste']);
    
    // Cihaz durumunu hızlı güncelleme rotası
    Route::post('/cihaz-guncelle/{id}', [CihazController::class, 'durumGuncelle']);
    
    Route::get('/cikis', [AuthController::class, 'cikis']);

    Route::get('/cihaz-detay/{id}', [CihazController::class, 'detay']);
    // Rota dosyasının en altına ekle:
    Route::get('/koordinat-guncelle', [App\Http\Controllers\BolgeController::class, 'bolgeleriGuncelle']);

    Route::get('/harita', [BolgeController::class, 'haritaGoster']);

    Route::get('/personel', [PersonelController::class, 'liste']);

    Route::post('/personel-ekle', [PersonelController::class, 'ekle']);
    
    Route::get('/muhendis-paneli', [ArizaController::class, 'muhendisListesi']);
    
    Route::post('/ariza-tamamla/{id}', [ArizaController::class, 'tamamla']);
    
    Route::get('/muhendis-paneli', [App\Http\Controllers\ArizaController::class, 'muhendisListesi']);
    
    Route::post('/ariza-basla/{id}', [App\Http\Controllers\ArizaController::class, 'iseBasla']);
    
    Route::post('/ariza-tamamla/{id}', [App\Http\Controllers\ArizaController::class, 'tamamla']);

    Route::get('/personel-sil/{id}', [App\Http\Controllers\PersonelController::class, 'sil']);
    
    // Admin'in Arıza Atama Sayfası (Formu Gösterme)
    Route::get('/ariza-olustur', [App\Http\Controllers\ArizaController::class, 'olusturForm']);

    // Form Post Edildiğinde Kaydetme İşlemi
    Route::post('/ariza-kaydet', [App\Http\Controllers\ArizaController::class, 'kaydet']);

    Route::get('/admin-dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware('auth');

    Route::post('/konum-guncelle', [App\Http\Controllers\ArizaController::class, 'konumGuncelle']);

    // Müşterilerin/Çağrı Merkezinin arıza bildirdiği sayfa
    Route::get('/cagri-merkezi', function () {
    $cihazlar = \App\Models\Cihaz::all();
    return view('cagri_merkezi', compact('cihazlar'));
    });

    // Gelen çağrıyı havuza kaydetme işlemi
    Route::post('/cagri-kaydet', [App\Http\Controllers\ArizaController::class, 'cagriKaydet']);

    Route::get('/cagri-merkezi', function () {
    $bolgeler = \DB::table('bolgeler')->get();
    return view('cagri_merkezi', compact('bolgeler'));
    });

    // Admin Canlı Harita İzleme Ekranı
Route::get('/harita', [App\Http\Controllers\DashboardController::class, 'harita'])->middleware('auth');












    });
