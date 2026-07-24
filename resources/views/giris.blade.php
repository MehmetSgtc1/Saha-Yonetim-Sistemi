@extends('layout')

{{-- 
  Bu sayfa, sisteme yetkisiz kişilerin girmesini engellemek için 
  kullanılan Login (Giriş) arayüzüdür.
--}}
@section('icerik')
<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5">
        <div class="card p-5 text-center">
            <h3 class="fw-bold text-primary mb-2">Yönetim Paneli Girişi</h3>
            <p class="text-muted mb-4">Saha operasyonlarına erişmek için oturum açın.</p>
            
            {{-- Eğer kontrolcüden (AuthController) bir hata mesajı gelirse (Yanlış şifre vb.) burada kırmızı uyarı olarak basılır --}}
            @if($errors->any())
                <div class="alert alert-danger shadow-sm border-0">{{ $errors->first() }}</div>
            @endif

            {{-- Form verileri POST metodu ile /giris-yap rotasına (AuthController'a) gönderilir --}}
            <form action="/giris-yap" method="POST" class="text-start">
                @csrf {{-- Güvenlik ve sahte form gönderimlerini engellemek için CSRF Token --}}
                
                <div class="mb-3">
                    <label class="form-label fw-bold">E-Posta Adresi</label>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="ornek@sirket.com" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Şifre</label>
                    <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold">Sisteme Giriş Yap</button>
            </form>
        </div>
    </div>
</div>
@endsection