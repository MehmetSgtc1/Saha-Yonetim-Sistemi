@extends('layout')

{{-- 
  MÜHENDİS / TEKNİSYEN ÇALIŞMA PANELİ
  Sahadaki personelin sisteme girdiğinde sadece kendisine atanmış görevleri gördüğü, 
  işe başlama, fotoğraf yükleme, malzeme harcama ve GPS üzerinden yol tarifi alma
  işlemlerini yaptığı ana çalışma ekranıdır.
--}}
@section('icerik')
<!-- Gerekli Kütüphaneler -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Üst Buton (Envanter) -->
<div class="d-flex justify-content-end mb-3 mt-3">
    <button type="button" class="btn btn-dark fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#envanterModal">
        📦 Envanter Durumu & Malzeme Talep
    </button>
</div>

<!-- ==========================================
     SEKMELER (GÖREVLERİM VE HARİTA)
=========================================== -->
<ul class="nav nav-pills nav-fill mb-4 bg-white p-2 rounded-4 shadow-sm" id="muhendisTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-bold rounded-pill" id="gorevler-tab" data-bs-toggle="tab" data-bs-target="#gorevler" type="button" role="tab" style="color:#ffffff !important;">
            📋 Görevlerim
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-bold rounded-pill" id="harita-tab" data-bs-toggle="tab" data-bs-target="#harita" type="button" role="tab" style="color:#333333 !important;">
            🌍 Saha Haritası ve Rota
        </button>
    </li>
</ul>
<div style="display: flex; gap: 15px; margin-bottom: 20px;">
    <div style="flex: 1; background: #e8f5e9; border-radius: 8px; padding: 15px; text-align: center;">
        <div style="font-size: 28px; font-weight: bold; color: #2e7d32;">{{ $bugunTamamlanan }}</div>
        <div style="color: #555;">✅Bugün Tamamlanan</div>
    </div>

    <div style="flex: 1; background: #fff3e0; border-radius: 8px; padding: 15px; text-align: center;">
        <div style="font-size: 28px; font-weight: bold; color: #ef6c00;">{{ $bekleyenGorev }}</div>
        <div style="color: #555;">⏳Bekleyen Görev</div>
    </div>

    <div style="flex: 1; background: #e3f2fd; border-radius: 8px; padding: 15px; text-align: center;">
        <div style="font-size: 28px; font-weight: bold; color: #1565c0;">{{ $buAyTamamlanan }}</div>
        <div style="color: #555;">📊Bu Ay Tamamlanan</div>
    </div>
</div>

<div class="tab-content" id="muhendisTabContent">

    <!-- ==========================================
         1. SEKME: GÖREVLERİM (Formlar ve Detaylar)
    =========================================== -->
    <div class="tab-pane fade show active" id="gorevler" role="tabpanel">
        <div class="accordion" id="gorevlerAccordion">
            @forelse($arizalar as $index => $a)
                <div class="accordion-item mb-3 border-0 shadow-sm rounded-4 overflow-hidden">
                    
                    <h2 class="accordion-header" id="heading_{{ $a->id }}">
                        <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }} bg-white p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $a->id }}">
                            <div class="d-flex flex-column w-100 me-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-secondary small">#{{ $a->id }} Numaralı Görev</span>
                                    @if($a->durum == 'Beklemede')
                                        <span class="badge bg-warning text-dark rounded-pill shadow-sm">⏳ Bekliyor</span>
                                    @elseif($a->durum == 'İşlemde')
                                        <span class="badge bg-primary rounded-pill shadow-sm">🔧 İşlemde</span>
                                    @endif
                                </div>
                                <h6 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 90%;">
                                    {{ $a->sorun_tanimi }}
                                </h6>
                                <small class="text-muted fw-bold">
                                    📍 {{ $a->il }} / {{ $a->ilce }} <span class="badge bg-secondary ms-1">{{ $a->nokta_tipi }}</span>
                                </small>
                            </div>
                        </button>
                    </h2>

                    <div id="collapse_{{ $a->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#gorevlerAccordion">
                        <div class="accordion-body bg-light p-4">
                            
                            <div class="bg-white p-3 rounded-3 shadow-sm mb-4 border-start border-4 border-info">
                                <h6 class="fw-bold text-secondary mb-1">Açık Adres:</h6>
                                <p class="small text-dark mb-0">{{ $a->acik_adres }}</p>
                            </div>

                            @if($a->durum == 'Beklemede')
                                <form action="/ariza-basla/{{ $a->id }}" method="POST" enctype="multipart/form-data" class="basla-form">
                                    @csrf
                                    <input type="hidden" name="lat" class="lat-input">
                                    <input type="hidden" name="lng" class="lng-input">

                                    <div class="bg-white p-3 rounded-3 mb-4 border-0 shadow-sm">
                                        <label class="form-label fw-bold text-dark mb-2">⏱️ Tahmini Çözüm Süresi</label>
                                        <div class="input-group">
                                            <input type="number" name="tahmini_sure" class="form-control form-control-lg bg-light" placeholder="Örn: 45" required min="1">
                                            <span class="input-group-text bg-white fw-bold text-muted">Dakika</span>
                                        </div>
                                    </div>
                                    <div class="bg-white p-3 rounded-3 mb-4 border-0 shadow-sm">
                                        <label for="baslangic_foto_{{ $a->id }}" class="form-label fw-bold text-dark mb-2">📷 Başlangıç Fotoğrafı (Zorunlu Değil)</label>
                                        <input type="file" id="baslangic_foto_{{ $a->id }}" name="baslangic_foto" class="form-control form-control-lg bg-light" accept="image/*" capture="environment">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold submit-btn shadow rounded-pill">
                                        🚀 İşe Başla (Konumu Doğrula)
                                    </button>
                                </form>

                            @elseif($a->durum == 'İşlemde')
                                <form action="/ariza-tamamla/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <!-- Ekip Bilgileri -->
                                    <div class="p-3 mb-3 rounded-3 border-0 shadow-sm bg-white">
                                        <h6 class="fw-bold text-primary mb-3"><span class="fs-5 me-2">👥</span>Operasyon Ekibi</h6>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <label class="text-muted small fw-bold">Kişi Sayısı</label>
                                                <input type="number" name="ekip_sayisi" class="form-control text-center fw-bold bg-light" value="1" min="1" required>
                                            </div>
                                            <div class="col-8">
                                                <label class="text-muted small fw-bold">Ekip Arkadaşları</label>
                                                <input type="text" name="ekip_uyeleri" class="form-control bg-light" placeholder="Örn: Ali, Mehmet">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Kullanılan Malzemeler -->
                                    <div class="accordion shadow-sm mb-3" id="malzemeAccordion_{{ $a->id }}">
                                        <div class="accordion-item border-0 rounded-3 overflow-hidden">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed fw-bold text-dark bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMalzeme_{{ $a->id }}">
                                                    📦 Kullanılan Malzemeler (Tıklayıp Seçin)
                                                </button>
                                            </h2>
                                            <div id="collapseMalzeme_{{ $a->id }}" class="accordion-collapse collapse bg-light" data-bs-parent="#malzemeAccordion_{{ $a->id }}">
                                                <div class="accordion-body p-2">
                                                    <div class="row g-2">
                                                        @if(isset($malzemeler))
                                                            @foreach($malzemeler as $m)
                                                                <div class="col-12 col-sm-6">
                                                                    <div class="d-flex justify-content-between align-items-center bg-white p-2 rounded border">
                                                                        <div class="d-flex flex-column" style="max-width: 65%;">
                                                                            <span class="fw-bold text-truncate" title="{{ $m->isim }}">{{ $m->isim }}</span>
                                                                            <small class="text-muted">{{ $m->stok_miktari }} {{ $m->birim }} stokta</small>
                                                                        </div>
                                                                        <div class="input-group input-group-sm w-25">
                                                                            <input type="number" name="malzemeler[{{ $m->id }}]" class="form-control text-center fw-bold text-primary" value="0" min="0">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="p-3 mb-4 rounded-3 border-0 shadow-sm bg-white">
                                        <h6 class="fw-bold text-success mb-3"><span class="fs-5 me-2">📝</span>Çözüm Raporu</h6>
                                        <div class="mb-3">
                                            <label for="bitis_foto_{{ $a->id }}" class="text-muted small fw-bold mb-1">📷 Bitiş Fotoğrafı (Zorunlu)</label>
                                            <input type="file" id="bitis_foto_{{ $a->id }}" name="bitis_foto" class="form-control bg-light" required accept="image/*" capture="environment">
                                        </div>
                                        <div>
                                            <label class="text-muted small fw-bold mb-1">Sorun Nasıl Giderildi?</label>
                                            <textarea name="cozum_notu" class="form-control bg-light" rows="3" placeholder="Örn: Kopan fiber kablo yenisiyle eklendi..." required></textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm rounded-pill mb-4">
                                        ✅ Görevi Başarıyla Tamamla
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <h1 class="display-1 text-muted">🎉</h1>
                    <h4 class="fw-bold text-secondary mt-3">Harika İş Çıkardın!</h4>
                    <p class="text-muted mb-0">Şu an üzerine atanmış bekleyen bir görev bulunmuyor.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ==========================================
         2. SEKME: SAHA HARİTASI (Navigasyon Modülü)
    =========================================== -->
    <div class="tab-pane fade" id="harita" role="tabpanel">
        <div class="card shadow-sm border-0 mb-4 rounded-4 overflow-hidden">
            <div class="card-header bg-dark text-white p-3 d-flex justify-content-between align-items-center border-0">
                <h5 class="mb-0 fw-bold">🌍 Canlı Saha Haritası</h5>
                <small class="text-white-50">Mavi: Senin Görevlerin | Gri: Diğerleri</small>
            </div>
            <div class="card-body p-0 relative">
                <div id="saha-haritasi" style="height: 550px; width: 100%; z-index: 1;"></div>
            </div>
        </div>
    </div>

</div>

<!-- Envanter ve Malzeme Talep Modalı -->
<div class="modal fade" id="envanterModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header bg-dark text-white rounded-top-4">
                <h5 class="modal-title fw-bold">📦 Depo Envanteri ve Takviye Talebi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <ul class="nav nav-tabs nav-fill bg-light fw-bold" id="envanterTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active text-dark" data-bs-toggle="tab" data-bs-target="#stok" type="button">📊 Mevcut Stok</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link text-primary" data-bs-toggle="tab" data-bs-target="#talep" type="button">📝 Malzeme Talep Et</button>
                    </li>
                </ul>
                <div class="tab-content p-4">
                    <div class="tab-pane fade show active" id="stok">
                        <div class="row g-3">
                            @if(isset($malzemeler))
                                @foreach($malzemeler as $m)
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center p-3 border rounded-3 {{ $m->stok_miktari < 10 ? 'bg-danger text-white bg-opacity-75 border-danger' : 'bg-white' }}">
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $m->isim }}</h6>
                                                <small class="{{ $m->stok_miktari < 10 ? 'text-white-50' : 'text-muted' }}">Stok: #{{ $m->id }}</small>
                                            </div>
                                            <div class="text-end">
                                                <span class="fs-5 fw-bold">{{ $m->stok_miktari }}</span>
                                                <small>{{ $m->birim }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    <div class="tab-pane fade" id="talep">
                        <form action="/malzeme-talep" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="fw-bold text-dark mb-1">Malzeme Adı</label>
                                <input type="text" name="malzeme_adi" class="form-control form-control-lg bg-light" required>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold text-dark mb-1">Miktar</label>
                                <input type="number" name="adet" class="form-control form-control-lg bg-light w-50" required min="1">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-pill shadow-sm">📤 Talebi İlet</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================
     TÜM JAVASCRIPT İŞLEMLERİ
=========================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    // 1. Arka Planda Konum Güncelleme
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            let formData = new FormData();
            formData.append('lat', position.coords.latitude);
            formData.append('lng', position.coords.longitude);
            formData.append('_token', '{{ csrf_token() }}');
            fetch('/konum-guncelle', { method: 'POST', body: formData });
        });
    }
    function konumKontrolEt() {
    fetch('/konum-talep-kontrol')
        .then(res => res.json())
        .then(data => {
            if (data.talep === true) {
                // Talep varmış, şimdi GERÇEKTEN konum al ve gönder
                navigator.geolocation.getCurrentPosition(function(position) {
                    let formData = new FormData();
                    formData.append('lat', position.coords.latitude);
                    formData.append('lng', position.coords.longitude);
                    formData.append('_token', '{{ csrf_token() }}');
                    fetch('/konum-guncelle', { method: 'POST', body: formData });
                });
            }
        });
}
// Her 5 saniyede bir, sadece "talep var mı?" diye hafif bir kontrol yap
setInterval(konumKontrolEt, 5000);


function konumIste(userId) {
    fetch(`/konum-talep-et/${userId}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    }).then(() => {
        // Çalışanın cevap vermesi için birkaç saniye bekle, sonra güncel konumu çek
        setTimeout(() => {
            fetch(`/personel-konum/${userId}`)
                .then(res => res.json())
                .then(data => {
                    // haritada marker'ı data.lat, data.lng ile güncelle
                });
        }, 6000); // 5 saniyelik kontrol aralığına + biraz pay
    });
}
    // 2. İşe Başla GPS Doğrulaması
    const forms = document.querySelectorAll('.basla-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); 
            const btn = form.querySelector('.submit-btn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '📍 Konum Doğrulanıyor... Lütfen Bekleyin';
            btn.disabled = true;

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    form.querySelector('.lat-input').value = position.coords.latitude;
                    form.querySelector('.lng-input').value = position.coords.longitude;
                    form.submit(); 
                }, function() {
                    alert("⚠️ Konum alınamadı! Lütfen GPS'in açık olduğundan emin olun.");
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
            } else {
                alert("Tarayıcınız desteklemiyor.");
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });

    // 3. Canlı Görev Bildirimleri (Reverb/Fetch)
    setInterval(function() {
        fetch('/canli-kontrol')
            .then(res => res.json())
            .then(data => {
                if(data.yeni_gorev) {
                    try { new Audio('https://actions.google.com/sounds/v1/alarms/beep_short.ogg').play(); } catch(e) {}
                    Swal.fire({
                        title: '🚨 ' + data.mesaj,
                        html: '<div class="text-start mt-3"><b>📍 Konum:</b> ' + data.il_ilce + '<br><b class="text-danger">⚠️ Sorun:</b> ' + data.sorun + '</div>',
                        icon: 'warning',
                        confirmButtonText: 'Görevi Görüntüle'
                    }).then((result) => { if (result.isConfirmed) location.reload(); });
                }
            }).catch(e => console.error(e));
    }, 5000); 

    // ==========================================
    // HARİTA VE OSRM NAVİGASYON (Mavi ve Gri İğneler)
    // ==========================================
    
    var sahaMap = L.map('saha-haritasi').setView([37.0662, 37.3833], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(sahaMap);
    window.rotaCizgiKatmani = L.layerGroup().addTo(sahaMap);

    // Bootstrap Tab Değişiminde Haritayı Kendine Getirme (Gri Ekran Hatasını Önler)
    document.getElementById('harita-tab').addEventListener('shown.bs.tab', function () {
        sahaMap.invalidateSize();
    });

    var aktifKullaniciId = {{ auth()->id() ?? 'null' }};
    var tumArizalar = @json($arizalar);

    // Dinamik HTML İğne Oluşturucu (CSS ile)
    function createCustomPin(isMine) {
        var pinColor = isMine ? '#0d6efd' : '#6c757d'; 
        return L.divIcon({
            className: 'custom-map-pin',
            html: `<div style="background-color: ${pinColor}; width: 28px; height: 28px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 3px solid white; box-shadow: 2px 2px 5px rgba(0,0,0,0.4);"></div>`,
            iconSize: [28, 28],
            iconAnchor: [14, 28],
            popupAnchor: [0, -30]
        });
    }

    tumArizalar.forEach(function(ariza) {
        if(!ariza.lat || !ariza.lng) return;
        var lat = parseFloat(ariza.lat);
        var lng = parseFloat(ariza.lng);
        var atananPersonelAdi = ariza.kullanici ? ariza.kullanici.name : 'Henüz Atanmadı';
        var atananPersonelId = ariza.user_id;
        var isMine = (atananPersonelId == aktifKullaniciId); 

        var popupHTML = `
            <div class="text-center" style="min-width: 180px;">
                <h6 class="fw-bold mb-1 text-dark">${ariza.sorun_tanimi}</h6>
                <small class="text-muted d-block mb-2">${ariza.il} / ${ariza.ilce}</small>
                <div class="badge ${isMine ? 'bg-success' : 'bg-secondary'} text-white mb-2 p-2 w-100">
                    👷 Atanan: ${atananPersonelAdi}
                </div>
        `;
        if (isMine) {
            popupHTML += `
                <button class="btn btn-sm btn-primary w-100 fw-bold shadow-sm mt-1" onclick="gercekYolRotasiCiz(${lat}, ${lng})">
                    🗺️ Sistemden Rota Oluştur
                </button>
            `;
        }
        popupHTML += `</div>`;
        L.marker([lat, lng], { icon: createCustomPin(isMine) }).addTo(sahaMap).bindPopup(popupHTML);
    });

    // OSRM Gerçek Yol Navigasyonu
    window.gercekYolRotasiCiz = function(hedefLat, hedefLng) {
        sahaMap.closePopup(); 
        Swal.fire({
            title: 'Konum Aranıyor...',
            text: 'GPS veriniz alınıp en hızlı rota hesaplanıyor.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading() }
        });

        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var userLat = position.coords.latitude;
                var userLng = position.coords.longitude;
                var osrmUrl = `https://router.project-osrm.org/route/v1/driving/${userLng},${userLat};${hedefLng},${hedefLat}?overview=full&geometries=geojson`;

                fetch(osrmUrl)
                .then(res => res.json())
                .then(data => {
                    if(data.code !== 'Ok') {
                        Swal.fire('Hata', 'Rota bulunamadı.', 'error');
                        return;
                    }
                    window.rotaCizgiKatmani.clearLayers(); 
                    L.marker([userLat, userLng]).addTo(window.rotaCizgiKatmani).bindPopup('<b class="text-primary">📍 Sizin Konumunuz</b>').openPopup();

                    var coordinates = data.routes[0].geometry.coordinates;
                    var latLngs = coordinates.map(coord => [coord[1], coord[0]]); 
                    
                    var polyline = L.polyline(latLngs, {color: '#0d6efd', weight: 6, opacity: 0.8}).addTo(window.rotaCizgiKatmani);
                    sahaMap.fitBounds(polyline.getBounds(), {padding: [40, 40]});
                    
                    var mesafeKm = (data.routes[0].distance / 1000).toFixed(1);
                    var sureDk = Math.round(data.routes[0].duration / 60);
                    
                    Swal.fire({
                        title: '✅ Rota Oluşturuldu!',
                        html: `<b>Mesafe:</b> ${mesafeKm} km <br> <b>Tahmini Varış:</b> ${sureDk} dakika`,
                        icon: 'success',
                        timer: 4000
                    });
                })
                .catch(err => { Swal.fire('Hata', 'Sunucuya ulaşılamadı.', 'error'); });
            }, function() { Swal.fire('Konum Hatası', 'GPS izni vermediğiniz için rotanız çizilemiyor.', 'error'); });
        } else {
            Swal.fire('Desteklenmiyor', 'Tarayıcınız konum özelliğini desteklemiyor.', 'error');
        }
    };
});
document.querySelectorAll('#muhendisTab button').forEach(function(btn) {
    btn.addEventListener('shown.bs.tab', function () {
        document.querySelectorAll('#muhendisTab button').forEach(function(b) {
            b.style.setProperty('color', '#333333', 'important');
        });
        btn.style.setProperty('color', '#ffffff', 'important');
    });
});
</script>
@endsection