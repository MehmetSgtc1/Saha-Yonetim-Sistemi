<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saha Operasyon Merkezi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* ==========================================
       SOL MENÜ (SIDEBAR) TEK RENK SABİTLEMESİ
    ========================================== */
    .nav-item .nav-link, 
    .nav-item .nav-link span,
    .nav-item .nav-link i {
        /* Yazıların ve ikonların rengi */
        color: #ffffff !important; 
    }
    
    /* Fareyle (Mouse) üzerine gelindiğinde çok hafif şeffaflaşsın (Hover efekti) */
    .nav-item .nav-link:hover {
        color: rgba(255, 255, 255, 0.7) !important;
    }
    </style>
    <!-- Premium Tasarım Dosyamız -->
    @vite(['resources/css/app.css'])
</head>
<body>

{{-- 
  TÜM SAYFALARIN ORTAK ÜST MENÜSÜ (NAVBAR)
  Bu layout dosyası tüm sayfalarda "include/extend" edilir. 
  Böylece menüyü her sayfada tekrar tekrar yazmak zorunda kalmayız.
--}}
<!-- bg-dark eklendi, böylece CSS yüklenmese bile menü hep siyah kalacak -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">⚙️ STAJ-SİSTEMİ FSM</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anaMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="anaMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        
        {{-- Sadece giriş yapmış (Auth) kullanıcılar bu menüleri görebilir --}}
        @auth
            <!-- SADECE ADMİN/YÖNETİCİ GÖREBİLİR -->
            @if(in_array(strtolower(auth()->user()->rol), ['admin', 'yonetici']))
                
                <li class="nav-item">
                    <a href="/harita" class="nav-link">
                        <i class="fas fa-map"></i> 
                        <span>Saha Haritası</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a href="/envanter-yonetimi" class="nav-link">
                        <i class="fas fa-boxes"></i> 
                        <span>Genel Envanter Yönetimi</span>
                    </a>
                </li>
                
                <li class="nav-item"><a class="nav-link" href="/personel">Personel Yönetimi</a></li>
                <li class="nav-item"><a class="nav-link" href="/ariza-olustur">Arıza Ata</a></li>
                <li class="nav-item"><a class="nav-link fw-bold" href="/admin-dashboard">📊 Yönetim Ekranı</a></li>
            
            <!-- SADECE PERSONEL (MÜHENDİS/TEKNİSYEN) GÖREBİLİR -->
            @elseif(in_array(strtolower(auth()->user()->rol), ['muhendis', 'teknisyen']))
                
                <li class="nav-item"><a class="nav-link" href="/muhendis-paneli">Görevlerim</a></li>
            
            @endif
        @endauth

      </ul>
      
      <div class="d-flex text-white align-items-center">
          {{-- Kullanıcı giriş yapmışsa İsmini ve Çıkış butonunu göster --}}
          @auth
            <span class="me-3 fw-bold">👤 {{ auth()->user()->name }}</span>
            <a href="/cikis" class="btn btn-sm btn-outline-light">Çıkış Yap</a>
          {{-- Giriş yapmamışsa Giriş butonunu göster --}}
          @else
            <a href="/giris" class="btn btn-sm btn-primary px-3">Giriş Yap</a>
          @endauth
      </div>
    </div>
  </div>
</nav>

<!-- SİSTEM BİLDİRİMLERİ (BAŞARI VE HATA MESAJLARI) -->
{{-- Controller'dan "with('basari', 'mesaj...')" ile gönderilen geçici mesajlar burada basılır --}}
<div class="container mt-4">
    @if(session('basari'))
    <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
        {{ session('basari') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('hata'))
    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
        {{ session('hata') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
</div>
<!-- BİLDİRİMLER SONU -->

{{-- DİNAMİK İÇERİK ALANI: Diğer tüm sayfalar kendi içeriklerini buraya yapıştırır --}}
<div class="container pb-5">
    @yield('icerik')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>