<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Güvenlik ve oturum yönetim motorunu (Auth) devreye sokuyoruz

class AuthController extends Controller
{
    /**
     * 1. LOGIN EKRANINI GÖSTER (GET)
     * Sisteme giriş yapılmamışsa, kullanıcıyı 'giris.blade.php' isimli
     * form arayüzüne yönlendirir.
     */
    public function girisEkrani()
    {
        return view('giris');
    }

    /**
     * 2. KULLANICI ADI VE ŞİFREYİ KONTROL ET (POST)
     * Formdan gelen bilgileri alır, şifrenin doğruluğunu kontrol eder.
     * Başarılıysa sisteme alır, başarısızsa hata mesajıyla form'a geri atar.
     */
    public function girisYap(Request $request)
    {
        // Gelen veriler içerisinden sadece 'email' ve 'password' (şifre) kısımlarını al
        $bilgiler = $request->only('email', 'password');

        // Auth::attempt -> E-posta ve şifreyi veritabanıyla kıyasla. Uyuşuyorsa oturum aç.
        if (Auth::attempt($bilgiler)) {
            // Şifre doğruysa ana yönlendiriciye ('/') gönder. Ana yönlendirici role göre ilgili panele atacak.
            return redirect('/'); 
        }

        // Şifre veya e-posta yanlışsa, hata mesajıyla beraber önceki giriş sayfasına geri yolla
        return back()->withErrors(['email' => 'E-posta veya şifre hatalı! Lütfen bilgilerinizi kontrol edin.']);
    }

    /**
     * 3. SİSTEMİ KAPAT / ÇIKIŞ YAP (GET)
     * Kullanıcının aktif oturumunu sonlandırır (Auth::logout) ve 
     * onu tekrar giriş ekranına ('/giris') yönlendirir.
     */
    public function cikis()
    {
        Auth::logout();
        return redirect('/giris');
    }
}