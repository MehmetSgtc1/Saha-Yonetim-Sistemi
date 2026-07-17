<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saha Operasyon Merkezi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Premium Tasarım Dosyamız -->
    @vite(['resources/css/app.css'])
</head>
<body>

<!-- bg-dark eklendi, böylece CSS yüklenmese bile menü hep siyah kalacak -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-5 shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">⚙️ STAJ-SİSTEMİ FSM</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anaMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="anaMenu">
    <!-- Menü Kısmı -->
<div class="collapse navbar-collapse" id="anaMenu">
  <ul class="navbar-nav me-auto mb-2 mb-lg-0">
    <!-- Buraya ekledik -->
    <li class="nav-item"><a class="nav-link text-white" href="/cagri-merkezi">☎️ Çağrı Merkezi</a></li>
    
    <li class="nav-item"><a class="nav-link" href="/cihaz-listesi">Envanter</a></li>
    <li class="nav-item"><a class="nav-link" href="/harita">Saha Haritası</a></li>
    
    @auth
        @if(strtolower(auth()->user()->rol) == 'admin')
            <li class="nav-item"><a class="nav-link text-warning" href="/personel">Personel Yönetimi</a></li>
            <li class="nav-item"><a class="nav-link text-success" href="/ariza-olustur">Arıza Ata</a></li>
            <li class="nav-item"><a class="nav-link text-danger fw-bold" href="/admin-dashboard">📊 Patron Ekranı</a></li>
        @elseif(strtolower(auth()->user()->rol) == 'muhendis' || strtolower(auth()->user()->rol) == 'teknisyen')
            <li class="nav-item"><a class="nav-link text-info" href="/muhendis-paneli">Görevlerim</a></li>
        @endif
    @endauth
  </ul>
  <!-- ... geri kalan kısım aynı kalabilir ... -->
      <div class="d-flex text-white align-items-center">
          @auth
            <span class="me-3 fw-bold">👤 {{ auth()->user()->name }}</span>
            <a href="/cikis" class="btn btn-sm btn-outline-light">Çıkış Yap</a>
          @else
            <a href="/giris" class="btn btn-sm btn-primary px-3">Giriş Yap</a>
          @endauth
      </div>
    </div>
  </div>
</nav>

<div class="container pb-5">
    @yield('icerik')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>