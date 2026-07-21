@extends('layout')

@section('icerik')
<!-- Gerekli Kütüphaneler (En Üste Sadece 1 Kere Eklenir) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Rota Optimizasyon Butonu -->
<div class="d-flex justify-content-end mb-3 mt-3">
    <button type="button" class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#rotaModal" onclick="haritayiYukle()">
        🗺️ Günün Akıllı Rotasını Çiz (Yapay Zeka)
    </button>
</div>

<!-- Harita Modal'ı -->
<div class="modal fade" id="rotaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">📍 Optimize Edilmiş Görev Rotası</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0 relative">
                <!-- Harita Alanı -->
                <div id="rota-haritasi" style="height: 450px; width: 100%;"></div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <small class="text-muted">Algoritma, anlık konumunuzdan başlayarak en kısa mesafeli sırayı çizer.</small>
                <div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
                    <button type="button" class="btn btn-success fw-bold" id="btn-rota-hesapla">🚀 Rotayı Hesapla</button>
                </div>
            </div>
        </div>
    </div>
</div>

<h2 class="fw-bold mb-4 text-dark">🛠️ Saha Operasyon Görevlerim</h2>

<div class="row">
    @forelse($arizalar as $a)
    <div class="col-md-6 mb-4">
        <div class="card h-100 p-0 overflow-hidden shadow-sm border-0">
            <div class="card-header p-3 border-0 {{ $a->durum == 'Beklemede' ? 'bg-primary text-white' : 'bg-warning text-dark' }}">
                <span class="fw-bold fs-5">Durum: {{ $a->durum }} (Görev #{{ $a->id }})</span>
            </div>
            
            <div class="card-body p-4">
                <div class="mb-3">
                    <h5 class="fw-bold text-dark mb-1">📍 {{ $a->il }} / {{ $a->ilce }}</h5>
                    <span class="badge bg-secondary mb-2">{{ $a->nokta_tipi }}</span>
                    <p class="text-muted small mb-0">{{ $a->acik_adres }}</p>
                </div>

                <div class="alert alert-light border border-danger mb-4">
                    <strong class="text-danger">Arıza Sorunu:</strong> <br>
                    {{ $a->sorun_tanimi }}
                </div>

                @if($a->durum == 'Beklemede')
                    <!-- İŞE BAŞLAMA FORMU -->
                    <form action="/ariza-basla/{{ $a->id }}" method="POST" enctype="multipart/form-data" class="basla-form">
                        @csrf
                        
                        <!-- JavaScript'in konumu dolduracağı gizli alanlar -->
                        <input type="hidden" name="lat" class="lat-input">
                        <input type="hidden" name="lng" class="lng-input">

                        <!-- Varsayılan bir resim veya süre eklenmiş olabilir, opsiyonel bırakıyoruz -->
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">📷 Başlangıç Fotoğrafı (Opsiyonel)</label>
                            <input type="file" name="baslangic_foto" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold submit-btn shadow-sm">
                            🚀 İşe Başla (Konum Doğrulamalı)
                        </button>
                    </form>

                @elseif($a->durum == 'İşlemde')
                    <!-- İŞİ TAMAMLAMA FORMU -->
                    <form action="/ariza-tamamla/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="bg-light p-3 mb-3 rounded border">
                            <h6 class="fw-bold text-primary mb-3">👥 Ekip Bilgileri</h6>
                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label class="form-label text-muted small fw-bold">Kaç Kişi Gittiniz?</label>
                                    <input type="number" name="ekip_sayisi" class="form-control form-control-sm" value="1" min="1" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label text-muted small fw-bold">Kimlerle Gittiniz?</label>
                                    <input type="text" name="ekip_uyeleri" class="form-control form-control-sm" placeholder="Örn: Ali, Ayşe">
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-3 mb-3 rounded border">
                            <h6 class="fw-bold text-warning mb-3">📦 Kullanılan Malzemeler</h6>
                            <div class="row">
                                @foreach($malzemeler as $m)
                                    <div class="col-md-6 mb-2 d-flex justify-content-between align-items-center">
                                        <span class="text-truncate small fw-bold" style="max-width: 130px;" title="{{ $m->isim }}">
                                            {{ $m->isim }} <br>
                                            <span class="text-muted fw-normal">({{ $m->stok_miktari }} {{ $m->birim }} var)</span>
                                        </span>
                                        <input type="number" name="malzemeler[{{ $m->id }}]" class="form-control form-control-sm w-50" placeholder="Miktar" value="0" min="0">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">📷 Bitiş Fotoğrafı Yükle</label>
                            <input type="file" name="bitis_foto" class="form-control" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">📝 Yapılan Çözüm Detayı</label>
                            <textarea name="cozum_notu" class="form-control" rows="3" placeholder="Arızayı nasıl giderdiğinizi detaylandırın..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">✅ Görevi Başarıyla Bitir ve Raporla</button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <!-- İŞİ BEKLEMEYE ALMA FORMU -->
                    <div class="bg-white p-3 rounded border border-warning shadow-sm">
                        <h6 class="fw-bold text-warning mb-2">⏸️ İşi Beklemeye Al (Sorun Çıktıysa)</h6>
                        <p class="small text-muted mb-2">Eğer parça eksiği veya başka bir sorun varsa görevi duraklatın.</p>
                        
                        <form action="/ariza-beklet/{{ $a->id }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="bekleme_sebebi" class="form-control" placeholder="Sebep: Örn. Kablo yetmedi..." required>
                                <button type="submit" class="btn btn-warning text-dark fw-bold">Görevi Beklet</button>
                            </div>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-success border-0 shadow-sm rounded p-4 text-center">
            🎉 Üzerinizde aktif bir saha görevi bulunmamaktadır. Tüm sistem kararlı çalışıyor.
        </div>
    </div>
    @endforelse
</div>

<!-- ==========================================
     TÜM JAVASCRIPT İŞLEMLERİ BURADA BAŞLAR
=========================================== -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    // 1. ARKA PLANDA SÜREKLİ KONUM GÜNCELLEME (Canlı Radar İçin)
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            let formData = new FormData();
            formData.append('lat', position.coords.latitude);
            formData.append('lng', position.coords.longitude);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('/konum-guncelle', {
                method: 'POST',
                body: formData
            }).then(response => console.log("📍 Konum merkeze iletildi."));
        });
    }

    // 2. İŞE BAŞLA BUTONUNA BASILDIĞINDA GPS DOĞRULAMASI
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
                }, function(error) {
                    alert("⚠️ Konum alınamadı! Lütfen telefonunuzun konum (GPS) özelliğinin açık olduğundan ve tarayıcıya izin verdiğinizden emin olun.");
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
            } else {
                alert("Tarayıcınız konum özelliğini desteklemiyor.");
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });
    });

    // 3. CANLI BİLDİRİM SİSTEMİ (Her 5 Saniyede Bir Kontrol Eder)
    setInterval(function() {
        fetch('/canli-kontrol')
            .then(response => response.json())
            .then(data => {
                if(data.yeni_gorev) {
                    try {
                        var audio = new Audio('https://actions.google.com/sounds/v1/alarms/beep_short.ogg');
                        audio.play();
                    } catch(e) { console.log('Ses çalınamadı.'); }

                    Swal.fire({
                        title: '🚨 ' + data.mesaj,
                        html: '<div class="text-start mt-3">' +
                              '<b>📍 Konum:</b> ' + data.il_ilce + '<br>' +
                              '<b class="text-danger">⚠️ Sorun:</b> ' + data.sorun + 
                              '</div>',
                        icon: 'warning',
                        confirmButtonText: 'Görevi Görüntüle',
                        confirmButtonColor: '#198754',
                        allowOutsideClick: false,
                        backdrop: `rgba(0,0,123,0.4)` 
                    }).then((result) => {
                        if (result.isConfirmed) location.reload(); 
                    });
                }
            })
            .catch(error => console.error('Bağlantı hatası:', error));
    }, 5000); 
});

// ==========================================
// 4. ROTA OPTİMİZASYON (YAPAY ZEKA) KODLARI
// ==========================================
var rotaMap = null;
var rotaLayer = L.layerGroup(); 
var userLat = null;
var userLng = null;

function haritayiYukle() {
    setTimeout(function() {
        if (rotaMap === null) {
            rotaMap = L.map('rota-haritasi').setView([37.0662, 37.3833], 12);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(rotaMap);
            rotaLayer.addTo(rotaMap);
        }
        rotaMap.invalidateSize(); 
    }, 300);
}

document.getElementById('btn-rota-hesapla').addEventListener('click', function() {
    const btn = this;
    btn.innerHTML = '⏳ Hesaplanıyor...';
    btn.disabled = true;

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            userLat = position.coords.latitude;
            userLng = position.coords.longitude;
            rotayiCiz(userLat, userLng, btn);
        }, function() {
            alert("Tarayıcı konum izni verilmedi. Sistemdeki son konumunuz kullanılacak.");
            rotayiCiz(null, null, btn);
        });
    } else {
        rotayiCiz(null, null, btn);
    }
});

function rotayiCiz(lat, lng, btn) {
    // CSRF Token yapısını doğrudan Blade etiketinden alarak güvenliği sağladık
    fetch('/optimize-rota', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ lat: lat, lng: lng })
    })
    .then(response => response.json())
    .then(data => {
        rotaLayer.clearLayers(); 

        if (!data.rota || data.rota.length === 0) {
            alert("Üzerinizde bekleyen bir görev bulunmuyor!");
            btn.innerHTML = '🚀 Rotayı Hesapla';
            btn.disabled = false;
            return;
        }

        var points = [];
        
        var baslangicNoktasi = [lat || 37.0662, lng || 37.3833];
        points.push(baslangicNoktasi);
        L.marker(baslangicNoktasi).addTo(rotaLayer)
            .bindPopup('<b>📍 Sizin Konumunuz (Başlangıç)</b>').openPopup();

        data.rota.forEach(function(ariza, index) {
            var nokta = [parseFloat(ariza.lat), parseFloat(ariza.lng)];
            points.push(nokta);

            var icon = L.divIcon({
                className: 'custom-div-icon',
                html: "<div style='background-color:#dc3545; color:white; border-radius:50%; width:30px; height:30px; display:flex; justify-content:center; align-items:center; font-weight:bold; border:2px solid white; box-shadow:0 0 5px rgba(0,0,0,0.5);'>" + (index + 1) + "</div>",
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            L.marker(nokta, {icon: icon}).addTo(rotaLayer)
                .bindPopup("<b>Hedef " + (index + 1) + "</b><br>" + ariza.sorun_tanimi + "<br>" + ariza.ilce + " / " + ariza.acik_adres);
        });

        var polyline = L.polyline(points, {color: 'red', weight: 4, dashArray: '10, 10'}).addTo(rotaLayer);
        rotaMap.fitBounds(polyline.getBounds(), {padding: [50, 50]});

        btn.innerHTML = '✅ Rota Çizildi';
        setTimeout(() => {
            btn.innerHTML = '🚀 Rotayı Hesapla';
            btn.disabled = false;
        }, 3000);

    }).catch(error => {
        console.error(error);
        alert("Rota hesaplanırken bir hata oluştu.");
        btn.innerHTML = '🚀 Rotayı Hesapla';
        btn.disabled = false;
    });
}
</script>
@endsection