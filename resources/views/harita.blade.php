@extends('layout')

{{-- 
  Bu sayfa, hem saha personelinin GPS koordinatlarını hem de arızaların yerini
  harita (Leaflet.js & OpenStreetMap) üzerinde anlık olarak görmeyi sağlar.
--}}
@section('icerik')
{{-- Harita kütüphanelerini çağırıyoruz --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-lg border-0 overflow-hidden">
            <div class="card-header bg-dark text-white py-3">
                <span class="fs-5 fw-bold">🗺️ Canlı Saha Operasyon Radarı</span>
            </div>
            <div class="card-body p-0">
                <!-- Haritanın içine yükleneceği div -->
                <div id="map" style="height: 75vh; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Haritayı oluşturup merkezini (Gaziantep koordinatları) belirliyoruz
    var map = L.map('map').setView([37.0662, 37.3833], 11);

    // 2. OpenStreetMap altlık harita katmanını yüklüyoruz
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // 3. Controller'dan (DashboardController@harita) gelen verileri JavaScript JSON nesnesine çeviriyoruz
    var arizalar = @json($arizalar); 

    // 4. SAHADAKİ PERSONELLERİN CANLI TAKİBİ (AJAX Polling)
    var personelMarkers = {};

    function personelleriGuncelle() {
        fetch('/personellerin-konumlari')
            .then(res => res.json())
            .then(personeller => {
                personeller.forEach(function(p) {
                    if (p.lat && p.lng) {
                        var latLng = [parseFloat(p.lat), parseFloat(p.lng)];
                        var color = (p.durum === 'İşlemde' || p.durum === 'Mesgul') ? '#dc3545' : '#198754';
                        var popupContent = "<b>👨‍🔧 " + p.name + "</b><br>Durum: " + (p.durum || 'Bilinmiyor');

                        if (personelMarkers[p.id]) {
                            personelMarkers[p.id].setLatLng(latLng);
                            personelMarkers[p.id].setStyle({color: color, fillColor: color});
                            personelMarkers[p.id].getPopup().setContent(popupContent);
                        } else {
                            personelMarkers[p.id] = L.circleMarker(latLng, { 
                                color: color, 
                                fillColor: color, 
                                fillOpacity: 0.8, 
                                radius: 8 
                            }).addTo(map).bindPopup(popupContent);
                        }
                    }
                });
            })
            .catch(err => console.error("Konum güncelleme hatası: ", err));
    }

    // İlk açılışta konumları çiz
    personelleriGuncelle();

    // Her 3 saniyede bir canlı olarak güncelle
    setInterval(personelleriGuncelle, 3000);

    // 5. AKTİF ARIZALARI (BEKLEYEN İŞLERİ) ÇİZİMİ
    // Çözülmemiş sorunları turuncu renkte haritaya işler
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