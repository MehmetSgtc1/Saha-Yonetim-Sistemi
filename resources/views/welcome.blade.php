@extends('layout')

{{-- 
  Bu sayfa, uygulamaya giren kullanıcıları karşılayan ilk vitrin (Welcome) ekranıdır.
--}}
@section('icerik')
<div class="row justify-content-center align-items-center text-center" style="min-height: 75vh;">
    <div class="col-md-8">
        <h1 class="display-4 fw-bold text-dark mb-4">Saha Operasyonlarına <span class="text-primary">Yeni Nesil</span> Çözüm</h1>
        <p class="lead text-muted mb-5">
            Tüm telekom donanımlarınızı, arıza kayıtlarınızı ve saha ekibinizi tek bir noktadan, güvenle yönetin.
        </p>
        
        <div>
            {{-- Eğer kullanıcı sisteme giriş yapmışsa (Auth) Yönetim Paneline gitme butonu çıkar --}}
            @auth
                <a href="/admin-dashboard" class="btn btn-primary btn-lg px-5 py-3 fw-bold shadow">Yönetim Paneline Git →</a>
            {{-- Giriş yapmamışsa (Ziyaretçi ise) Oturum Açma butonu çıkar --}}
            @else
                <a href="/giris" class="btn btn-primary btn-lg px-5 py-3 fw-bold shadow me-3">Oturum Aç</a>
            @endauth
        </div>
    </div>
</div>
@endsection