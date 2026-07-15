@extends('layout')

@section('icerik')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card shadow border-0">
            <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center py-3">
                <span>🗺️ Gaziantep Saha Operasyonları - Canlı İzleme Radarı</span>
                <span class="badge bg-success">Canlı Veri</span>
            </div>
            <div class="card-body p-0">
                <div id="map" style="height: 70vh; width: 100%; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px; z-index: 1;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 text-center text-muted">
        <small>
            <b>Harita Lejantı:</b> 
            <span class="ms-2">🏢 Müdürlükler (Mavi İğne)</span> | 
            <span class="ms-2" style="color: green;">🟢 Müsait Personel</span> | 
            <span class="ms-2" style="color: red;">🔴 Görevdeki Personel</span>
        </small>
    </div>
</div>

<script>
    // 1. Haritayı Başlat ve Gaziantep Merkez Koordinatlarına Odakla
    var map = L.map('map').setView([37.0662, 37.3833], 11);

    // 2. OpenStreetMap Görsellerini Haritaya Döşe
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // 3. Verileri PHP'den JS'ye GÜVENLİ (JSON) formatında aktar
    var bolgeler = @json($bolgeler);
    var personeller = @json($personeller);

    // 4. BÖLGELERİ HARİTAYA EKLE (Hata Korumalı)
    bolgeler.forEach(function(bolge) {
        if(bolge.lat && bolge.lng) { // Eğer koordinatları varsa ekle
            L.marker([parseFloat(bolge.lat), parseFloat(bolge.lng)])
             .addTo(map)
             .bindPopup("<div class='text-center'><b>🏢 " + bolge.isim + "</b><br>Operasyon Merkezi</div>");
        }
    });

    // 5. PERSONELLERİ HARİTAYA EKLE (Hata Korumalı)
    personeller.forEach(function(p) {
        if(p.lat && p.lng) { // Sadece konumu olan personeli haritaya koy
            var personelRengi = (p.durum === 'Mesgul') ? '#dc3545' : '#198754';
            
            L.circleMarker([parseFloat(p.lat), parseFloat(p.lng)], {
                color: personelRengi,
                fillColor: personelRengi,
                fillOpacity: 0.9,
                radius: 10,
                weight: 2
            }).addTo(map)
            .bindPopup(
                "<div class='text-center'>" +
                "<b>👨‍🔧 " + p.name + "</b><br>" +
                "<span class='badge bg-secondary mb-1'>" + p.rol + "</span><br>" +
                "Durum: <b>" + p.durum + "</b>" +
                "</div>"
            );
        }
    });
</script>
@endsection