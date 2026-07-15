<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Güvenlik motorunu devreye sokuyoruz

class AuthController extends Controller
{
    // 1. Login Ekranını Göster
    public function girisEkrani()
    {
        return view('giris');
    }

    // 2. Kullanıcı Adı ve Şifreyi Kontrol Et
    public function girisYap(Request $request)
    {
        // Gelen verileri al
        $bilgiler = $request->only('email', 'password');

        // Auth::attempt -> E-posta ve şifre veritabanıyla uyuşuyorsa içeri al
        if (Auth::attempt($bilgiler)) {
            return redirect('/'); // Şifre doğruysa listeye gönder
        }

        // Şifre yanlışsa hata mesajıyla geri yolla
        return back()->withErrors(['email' => 'E-posta veya şifre hatalı!']);
    }

    // 3. Sistemi Kapat (Log Out)
    public function cikis()
    {
        Auth::logout();
        return redirect('/giris');
    }
}