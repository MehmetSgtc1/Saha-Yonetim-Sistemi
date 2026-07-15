@extends('layout')

@section('icerik')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow border-0 mt-4">
            <div class="card-header bg-primary text-white fw-bold py-3">
                <h4 class="mb-0">📡 Merkez Dispeçer (Ekip Yönlendirme Paneli)</h4>
            </div>
            <div class="card-body p-4 bg-light">
                
                @if($bekleyenTalepler->isEmpty())
                    <div class="alert alert-success text-center">
                        🎉 Havuzda bekleyen hiçbir arıza kaydı bulunmuyor. Tüm sistem stabil.
                    </div>
                @else
                    <form action="/ariza-kaydet" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">1. Havuzdaki Çağrıyı Seçin</label>
                            <select id="arizaSecim" name="ariza_id" class="form-select form-select-lg border-primary" required>
                                <option value="">-- Bekleyen Bir Arıza Seçin --</option>
                                @foreach($bekleyenTalepler as $talep)
                                    <option value="{{ $talep->id }}" data-lat="{{ $talep->bolge->lat ?? 0 }}" data-lng="{{ $talep->bolge->lng ?? 0 }}">
                                        [Kayıt #{{ $talep->id }}] Bölge: {{ $talep->bolge->isim ?? 'Bilinmiyor' }} - Şikayet: {{ Str::limit($talep->sorun_tanimi, 40) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">2. Yönlendirilecek Ekip (Radara Göre)</label>
                            <select id="personelSecim" name="user_id" class="form-select form-select-lg border-primary" required>
                                <option value="">-- Uygun Personeli Seçin --</option>
                                @foreach($personeller as $p)
                                    <option value="{{ $p->id }}" data-lat="{{ $p->lat ?? 0 }}" data-lng="{{ $p->lng ?? 0 }}" {{ $p->durum == 'Mesgul' ? 'disabled' : '' }}>
                                        {{ $p->durum == 'Musait' ? '🟢' : '🔴' }} {{ $p->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                            🚀 Ekibi Seçilen Arızaya Yönlendir
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('arizaSecim').addEventListener('change', function() {
    let seciliAriza = this.options[this.selectedIndex];
    let cihazLat = parseFloat(seciliAriza.getAttribute('data-lat'));
    let cihazLng = parseFloat(seciliAriza.getAttribute('data-lng'));
    let personelSelect = document.getElementById('personelSecim');
    let options = Array.from(personelSelect.options).slice(1);

    if(cihazLat === 0 || cihazLng === 0) return;

    function mesafeHesapla(lat1, lon1, lat2, lon2) {
        let R = 6371;
        let dLat = (lat2 - lat1) * Math.PI / 180;
        let dLon = (lon2 - lon1) * Math.PI / 180;
        let a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon/2) * Math.sin(dLon/2);
        let c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return (R * c).toFixed(1);
    }

    options.forEach(opt => {
        let pLat = parseFloat(opt.getAttribute('data-lat'));
        let pLng = parseFloat(opt.getAttribute('data-lng'));
        let orjinalMetin = opt.text.split(' - ')[0]; 

        if(pLat !== 0 && pLng !== 0 && !opt.disabled) {
            let km = mesafeHesapla(cihazLat, cihazLng, pLat, pLng);
            opt.setAttribute('data-km', km);
            opt.text = orjinalMetin + ` - 🚗 ${km} km uzaklıkta`;
        } else {
            opt.setAttribute('data-km', 9999);
        }
    });

    options.sort((a, b) => parseFloat(a.getAttribute('data-km')) - parseFloat(b.getAttribute('data-km')));
    
    personelSelect.innerHTML = '<option value="">-- Uygun Personeli Seçin --</option>';
    options.forEach((opt, index) => {
        if(index === 0 && parseFloat(opt.getAttribute('data-km')) !== 9999) {
            opt.text += " (📍 EN YAKIN EKİP)";
        }
        personelSelect.appendChild(opt);
    });
});
</script>
@endsection