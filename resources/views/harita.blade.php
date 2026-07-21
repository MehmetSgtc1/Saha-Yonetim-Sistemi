@extends('layout')

@section('icerik')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header bg-dark text-white py-3">
                <span class="fs-5 fw-bold">🗺️ Canlı Saha Operasyon Radarı</span>
            </div>
            <div class="card-body p-0">
                <div id="map" style="height: 75vh; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>

<script>
    // Haritanın merkezini Gaziantep'e ayarlıyoruz
    var map = L.map('map').setView([37.0662, 37.3833], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Controller'dan gelen verileri JavaScript'e aktar
    var personeller = @json($personeller);
    var arizalar = @json($arizalar); 

    // 1. SAHADAKİ PERSONELLER (Müsait: Yeşil, İşte: Kırmızı)
    personeller.forEach(function(p) {
        if(p.lat && p.lng) {
            var color = (p.durum === 'İşlemde' || p.durum === 'Mesgul') ? '#dc3545' : '#198754';
            L.circleMarker([parseFloat(p.lat), parseFloat(p.lng)], { color: color, fillColor: color, fillOpacity: 0.8, radius: 8 })
             .addTo(map)
             .bindPopup("<b>👨‍🔧 " + p.name + "</b><br>Durum: " + p.durum);
        }
    });

    // 2. AKTİF ARIZALAR VE NOKTALAR (Turuncu Uyarı)
    // Artık 'bolge' ilişkisi yok, koordinatları ve adresleri direkt arızanın içinden alıyoruz.
    arizalar.forEach(function(a) {
        if(a.lat && a.lng) {
            L.circleMarker([parseFloat(a.lat), parseFloat(a.lng)], { 
                color: '#fd7e14', 
                fillColor: '#fd7e14', 
                fillOpacity: 0.7, 
                radius: 12 
            }).addTo(map)
            .bindPopup(
                "<div class='text-center text-dark'>" +
                "<b class='text-danger'>⚠️ ARIZA KAYDI #" + a.id + "</b><br>" +
                "<span class='badge bg-dark mt-1 mb-1'>" + (a.nokta_tipi || 'Belirtilmemiş') + "</span><br>" +
                "<b>📍 " + (a.il || '') + " / " + (a.ilce || '') + "</b><br>" +
                "<small class='text-muted'>" + (a.acik_adres || '') + "</small><hr class='my-2'>" +
                "<b>Sorun:</b> " + a.sorun_tanimi + 
                "</div>"
            );
        }
    });
</script>
@endsection