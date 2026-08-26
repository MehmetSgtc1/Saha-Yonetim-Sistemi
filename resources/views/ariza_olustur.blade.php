@extends('layout')

{{-- 
  ARIZA ATAMA VE YENİ İŞ OLUŞTURMA FORMU
  Yöneticinin manuel olarak sıfırdan bir arıza noktası belirleyip 
  (veya çağrı merkezinden gelen bir talebi seçip) 
  bu görevi harita üzerinden istediği personele atadığı ekrandır.
--}}
@section('icerik')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-success text-white fw-bold fs-5">
                📍 Arıza Konumu Belirle ve Ekip Ata
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div style="color: red;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="/ariza-kaydet" method="POST">
                    @csrf
                    
                    <!-- ÇAĞRI MERKEZİ BAĞLANTISI -->
                    <div class="mb-4 p-3 bg-light border border-primary rounded shadow-sm">
                        <label class="form-label fw-bold text-primary">📞 Çağrı Merkezinden Gelen Talebi Seç (Opsiyonel)</label>
                        <select name="ariza_id" id="ariza_sec" class="form-select border-primary fw-bold">
                            <option value="">-- Sıfırdan Yeni Bir Arıza Kaydı Oluştur --</option>
                            @foreach($bekleyenTalepler as $talep)
                                <option value="{{ $talep->id }}" 
                                    data-sorun="{{ $talep->sorun_tanimi }}"
                                    data-il="{{ $talep->il }}"
                                    data-ilce="{{ $talep->ilce }}"
                                    data-adres="{{ $talep->acik_adres }}"
                                    data-lat="{{ $talep->lat }}"
                                    data-lng="{{ $talep->lng }}"
                                    data-nokta-tipi="{{ $talep->nokta_tipi }}">
                                    #{{ $talep->id }} - {{ $talep->il }} / {{ $talep->ilce }} ({{ $talep->nokta_tipi }})
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block mt-2">💡 Bir çağrı seçerseniz form otomatik dolar. Haritada konumu seçtiğinizde personel mesafeleri güncellenir.</small>
                    </div>

                    <h6 class="fw-bold text-primary mb-3">1. Arıza ve Ekip Bilgileri</h6>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Arıza / Sorun Tanımı</label>
                        <input type="text" id="input-sorun" name="sorun_tanimi" class="form-control" placeholder="Örn: Fiber optik kablo koptu..." required>
                    </div>

                    <!-- CANLI MESAFE HESAPLAMALI PERSONEL SEÇİMİ -->
                    <div class="mb-4">
                        <label class="form-label fw-bold">Atanacak Personel (Mesafe Haritaya Göre Anlık Hesaplanır)</label>
                        <select name="user_id" id="select-personel" class="form-select fw-bold">
                            <option value="">-- Henüz Atama Yapma (Sadece Konum Belirle) --</option>
                            @foreach($personeller as $personel)
                                <option value="{{ $personel->id }}" 
                                        data-lat="{{ $personel->lat }}" 
                                        data-lng="{{ $personel->lng }}"
                                        data-name="{{ $personel->name }}"
                                        data-rol="{{ $personel->rol ? $personel->rol->isim : 'Belirtilmemiş' }}"
                                        data-durum="{{ $personel->durum }}">
                                    {{ $personel->name }} ({{ $personel->rol ? $personel->rol->isim : 'Belirtilmemiş' }}) - {{ $personel->durum }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-4">
                    
                    <h6 class="fw-bold text-danger mb-3">2. Hedef Konum Detayları</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Hedef İl</label>
                            <input type="text" id="input-il" name="il" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Hedef İlçe</label>
                            <input type="text" id="input-ilce" name="ilce" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Arıza Nokta Tipi</label>
                            <select name="nokta_tipi" class="form-select" required>
                                <option value="Ev">🏠 Ev</option>
                                <option value="İşyeri">🏢 İşyeri</option>
                                <option value="Trafo">⚡ Trafo</option>
                                <option value="Direk">🔌 Elektrik Direği</option>
                                <option value="Bina">🏗️ Bina/Apartman</option>
                                <option value="Diğer">📍 Diğer</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tam Adres</label>
                            <textarea id="input-adres" name="acik_adres" class="form-control" rows="2" required></textarea>
                        </div>
                    </div>

                    <div class="row border border-warning p-3 rounded bg-light mb-4 mt-2">
                        <div class="col-12 mb-2 d-flex justify-content-between align-items-center">
                            <label class="form-label fw-bold text-dark mb-0">🌍 Tam Nokta Seçimi (İnteraktif)</label>
                            <button type="button" id="btn-koordinat-bul" class="btn btn-warning fw-bold shadow-sm btn-sm px-3">
                                🔍 Adresi Haritada Bul
                            </button>
                        </div>
                        
                        <div class="col-12 mb-3">
                            <div id="secim-haritasi" style="height: 300px; width: 100%; border-radius: 8px; border: 2px solid #ffc107;"></div>
                        </div>
                        
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted small">Enlem (Latitude)</label>
                            <input type="text" id="input-lat" name="lat" class="form-control fw-bold text-primary" readonly required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label text-muted small">Boylam (Longitude)</label>
                            <input type="text" id="input-lng" name="lng" class="form-control fw-bold text-primary" readonly required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">🚀 Arızayı Kaydet / Gönder</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // HAVERSINE MESAFE HESAPLAMA FONKSİYONU (JavaScript)
    function mesafeHesaplaKM(lat1, lon1, lat2, lon2) {
        if(!lat1 || !lon1 || !lat2 || !lon2) return null;
        var R = 6371; // Dünya yarıçapı (km)
        var dLat = (lat2 - lat1) * Math.PI / 180;
        var dLon = (lon2 - lon1) * Math.PI / 180;
        var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon/2) * Math.sin(dLon/2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c; 
    }

    // PERSONEL LİSTESİNDEKİ MESAFELERİ ANLIK GÜNCELLEYEN FONKSİYON
    function mesafeleriGuncelle() {
        var faultLat = parseFloat(document.getElementById('input-lat').value);
        var faultLng = parseFloat(document.getElementById('input-lng').value);
        var select = document.getElementById('select-personel');
        
        if(!faultLat || !faultLng) return;

        Array.from(select.options).forEach(function(option) {
            if(!option.value) return; // Varsayılan boş seçeneği atla

            var pLat = parseFloat(option.getAttribute('data-lat'));
            var pLng = parseFloat(option.getAttribute('data-lng'));
            var pName = option.getAttribute('data-name');
            var pRol = option.getAttribute('data-rol');
            var pDurum = option.getAttribute('data-durum');

            if(pLat && pLng) {
                var mesafe = mesafeHesaplaKM(faultLat, faultLng, pLat, pLng);
                if(mesafe !== null) {
                    var mesafeYazisi = mesafe < 1 ? (Math.round(mesafe * 1000) + " metre") : (mesafe.toFixed(1) + " km");
                    option.text = "📍 [" + mesafeYazisi + " uzaklıkta] " + pName + " (" + pRol + ") - " + pDurum;
                }
            } else {
                option.text = "❓ [GPS Kapalı] " + pName + " (" + pRol + ") - " + pDurum;
            }
        });
    }

    // 1. HARİTA AYARLARI
    var baslangicLat = 37.0662;
    var baslangicLng = 37.3833;
    var map = L.map('secim-haritasi').setView([baslangicLat, baslangicLng], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
    var marker = L.marker([baslangicLat, baslangicLng], {draggable: true}).addTo(map);

    document.getElementById('input-lat').value = baslangicLat.toFixed(6);
    document.getElementById('input-lng').value = baslangicLng.toFixed(6);

    // Sayfa açıldığında ilk mesafeleri hesapla
    mesafeleriGuncelle();

    // 2. İĞNE SÜRÜKLENDİĞİNDE MESAFELERİ ANINDA YENİDEN HESAPLA
    marker.on('dragend', function (e) {
        var yeniKonum = marker.getLatLng();
        document.getElementById('input-lat').value = yeniKonum.lat.toFixed(6);
        document.getElementById('input-lng').value = yeniKonum.lng.toFixed(6);
        
        // Mesafeleri güncelle!
        mesafeleriGuncelle();
    });

    // 3. ADRESİ BUL BUTONUNA BASILDIĞINDA MESAFELERİ YENİDEN HESAPLA
    document.getElementById('btn-koordinat-bul').addEventListener('click', async function() {
        const il = document.getElementById('input-il').value.trim();
        const ilce = document.getElementById('input-ilce').value.trim();
        const adres = document.getElementById('input-adres').value.trim();

        if(!il || !ilce) { alert("⚠️ Lütfen İl ve İlçe doldurun!"); return; }

        const btn = this; const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Aranıyor...'; btn.disabled = true;

        // API YÖNETİMİ: Google Maps API (Paralı) olmadığı için açık kaynak Nominatim kullanıyoruz.
        // Nominatim uzun ve spesifik (kat 2, no 26) adreslerde hata verir.
        // Bu yüzden adresi Regex ile temizliyor, sadece sokak/mahalle bırakıyoruz.
        let temizAdres = adres
            .replace(/no\s*:?\s*\d+/gi, '')
            .replace(/kat\s*:?\s*\d+/gi, '')
            .replace(/daire\s*:?\s*\d+/gi, '')
            .replace(/d\s*:\s*\d+/gi, '')
            .replace(/iç\s*kapı\s*:?\s*\d+/gi, '')
            .replace(/blok/gi, '')
            .trim();

        // FALLBACK SİSTEMİ: Önce temiz adresi ara, bulamazsa direkt ilçe merkezine at. (Asla Hata Verme!)
        let sorgular = [
            `${temizAdres}, ${ilce}, ${il}`,
            `${ilce}, ${il}`
        ];

        let found = false;

        for (let q of sorgular) {
            try {
                let url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(q)}&countrycodes=tr&limit=1`;
                let res = await fetch(url);
                let data = await res.json();
                
                if(data.length > 0) {
                    var lat = parseFloat(data[0].lat); 
                    var lon = parseFloat(data[0].lon);
                    document.getElementById('input-lat').value = lat.toFixed(6);
                    document.getElementById('input-lng').value = lon.toFixed(6);
                    
                    var yeniNokta = new L.LatLng(lat, lon);
                    marker.setLatLng(yeniNokta); 
                    map.flyTo(yeniNokta, 16);
                    
                    mesafeleriGuncelle();

                    btn.classList.replace('btn-warning', 'btn-success');
                    btn.innerHTML = '✅ Nokta Atışı Yapıldı!';
                    setTimeout(() => { btn.classList.replace('btn-success', 'btn-warning'); btn.innerHTML = originalText; }, 3000);
                    
                    found = true;
                    break; // Noktayı bulduk, diğer sorgulara gerek yok.
                }
            } catch (err) {
                console.error("Geocoding Hatası: ", err);
            }
        }

        if (!found) {
            alert("🛑 Uydu haritasında tam konum tespit edilemedi. Lütfen iğneyi manuel olarak sürükleyin."); 
            btn.innerHTML = originalText; 
        }

        btn.disabled = false;
    });

    // 4. ÇAĞRI SEÇİLİNCE FORMU DOLDUR VE MESAFELERİ YENİDEN HESAPLA
    document.getElementById('ariza_sec').addEventListener('change', function() {
        var selected = this.options[this.selectedIndex];
        
        if(selected.value) { 
            document.getElementById('input-sorun').value = selected.getAttribute('data-sorun');
            
            let il = selected.getAttribute('data-il');
            document.getElementById('input-il').value = (il && il !== 'Belirtilmedi') ? il : '';
            
            let ilce = selected.getAttribute('data-ilce');
            document.getElementById('input-ilce').value = (ilce && ilce !== 'Belirtilmedi') ? ilce : '';
            
            let adres = selected.getAttribute('data-adres');
            document.getElementById('input-adres').value = (adres && adres !== 'Belirtilmedi') ? adres : '';
        
            let lat = parseFloat(selected.getAttribute('data-lat'));
            let lng = parseFloat(selected.getAttribute('data-lng'));

            if (lat && lng) {
                var yeniNokta = new L.LatLng(lat, lng);
                marker.setLatLng(yeniNokta);
                map.flyTo(yeniNokta, 16);

                document.getElementById('input-lat').value = lat.toFixed(6);
                document.getElementById('input-lng').value = lng.toFixed(6);

                mesafeleriGuncelle();
            }

            // YENİ EKLENEN KISIM
            let notaTipi = selected.getAttribute('data-nokta-tipi');
            if (notaTipi) {
                document.querySelector('select[name="nokta_tipi"]').value = notaTipi;
            }

        } else { 
            document.getElementById('input-sorun').value = '';
            document.getElementById('input-il').value = '';
            document.getElementById('input-ilce').value = '';
            document.getElementById('input-adres').value = '';
        }
    });
});
</script>
@endsection