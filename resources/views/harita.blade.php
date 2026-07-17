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
    var map = L.map('map').setView([37.0662, 37.3833], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Verileri aktar
    var bolgeler = @json($bolgeler);
    var personeller = @json($personeller);
    var arizalar = @json($arizalar); // Controller'ından bu değişkeni gönderdiğinden emin ol

    // 1. BÖLGELER (Mavi)
    bolgeler.forEach(function(bolge) {
        if(bolge.lat && bolge.lng) {
            L.marker([parseFloat(bolge.lat), parseFloat(bolge.lng)]).addTo(map)
             .bindPopup("<b>🏢 " + bolge.isim + "</b>");
        }
    });

    // 2. PERSONELLER (Yeşil/Kırmızı)
    personeller.forEach(function(p) {
        if(p.lat && p.lng) {
            var color = (p.durum === 'Mesgul') ? '#dc3545' : '#198754';
            L.circleMarker([parseFloat(p.lat), parseFloat(p.lng)], { color: color, fillColor: color, fillOpacity: 0.8, radius: 8 })
             .addTo(map)
             .bindPopup("<b>👨‍🔧 " + p.name + "</b><br>Durum: " + p.durum);
        }
    });

    // 3. YENİ EKLEDİĞİMİZ: AKTİF ARIZALAR (Turuncu Uyarı)
    arizalar.forEach(function(a) {
        if(a.bolge && a.bolge.lat && a.bolge.lng) {
            L.circleMarker([parseFloat(a.bolge.lat), parseFloat(a.bolge.lng)], { 
                color: '#fd7e14', // Turuncu
                fillColor: '#fd7e14', 
                fillOpacity: 0.7, 
                radius: 12 
            }).addTo(map)
            .bindPopup(
                "<div class='text-center text-dark'>" +
                "<b class='text-warning'>⚠️ ARIZA KAYDI</b><br>" +
                "Kayıt: #" + a.id + "<br>" +
                "Sorun: " + a.sorun_tanimi + 
                "</div>"
            );
        }
    });
</script>
@endsection