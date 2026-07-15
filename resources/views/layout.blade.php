<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Saha Operasyon Merkezi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .card { box-shadow: 0 4px 6px rgba(0,0,0,0.1); border: none; border-radius: 10px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/">⚙️ STAJ-SİSTEMİ FSM</a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#anaMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="anaMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/cihaz-listesi">Envanter</a></li>
        <li class="nav-item"><a class="nav-link" href="/harita">Saha Haritası</a></li>
        
        @auth
            @if(strtolower(auth()->user()->rol) == 'admin')
                <li class="nav-item"><a class="nav-link text-warning" href="/personel">Personel Yönetimi</a></li>
                <li class="nav-item"><a class="nav-link text-success" href="/ariza-olustur">Arıza Ata</a></li>
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="/admin-dashboard">📊 Patron Ekranı (ERP)</a></li>
            @elseif(strtolower(auth()->user()->rol) == 'muhendis' || strtolower(auth()->user()->rol) == 'teknisyen')
                <li class="nav-item"><a class="nav-link text-info" href="/muhendis-paneli">Görevlerim</a></li>
            @endif
        @endauth
      </ul>
      <div class="d-flex text-white align-items-center">
          @auth
            <span class="me-3">👤 {{ auth()->user()->name }} ({{ auth()->user()->rol }})</span>
            <a href="/cikis" class="btn btn-sm btn-outline-danger">Çıkış Yap</a>
          @else
            <a href="/giris" class="btn btn-sm btn-primary">Giriş Yap</a>
          @endauth
      </div>
    </div>
  </div>
</nav>

<div class="container">
    @yield('icerik')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>