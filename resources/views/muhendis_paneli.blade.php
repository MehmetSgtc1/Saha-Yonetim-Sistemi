@extends('layout')
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
@section('icerik')
    <h2 class="mb-4">🛠️ Saha Operasyon Görevlerim</h2>
    
    <div class="row">
        @foreach($arizalar as $a)
        <div class="col-md-6 mb-4">
            <div class="card {{ $a->durum == 'Beklemede' ? 'border-primary' : 'border-warning' }}">
                <div class="card-header fw-bold {{ $a->durum == 'Beklemede' ? 'bg-primary text-white' : 'bg-warning text-dark' }}">
                    Durum: {{ $a->durum }} (Görev #{{ $a->id }})
                </div>
                <div class="card-body">
                    <h5 class="card-title">Cihaz: {{ $a->cihaz->isim }}</h5>
                    <p class="card-text"><strong>Arıza Sorunu:</strong> {{ $a->sorun_tanimi }}</p>
                    <hr>

                    @if($a->durum == 'Beklemede')
                        <form action="/ariza-basla/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">📷 Başlangıç Fotoğrafı Yükle</label>
                                <input type="file" name="baslangic_foto" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">⏱️ Tahmini Tamamlanma Süresi (Dakika)</label>
                                <input type="number" name="tahmini_sure" class="form-control" placeholder="Örn: 45" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">🚀 İşe Başla (Durumu Güncelle)</button>
                        </form>

                    @elseif($a->durum == 'İşlemde')
                        <form action="/ariza-tamamla/{{ $a->id }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row bg-light p-2 mb-3 rounded">
                                <h5>👥 Ekip Bilgileri</h5>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Kaç Kişi Gittiniz?</label>
                                    <input type="number" name="ekip_sayisi" class="form-control" value="1" min="1" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Kimlerle Gittiniz?</label>
                                    <input type="text" name="ekip_uyeleri" class="form-control" placeholder="Örn: Ali, Ayşe (Yoksa boş bırakın)">
                                </div>
                            </div>

                            <div class="row bg-light p-2 mb-3 rounded">
                                <h5>📦 Kullanılan Malzemeler (Stoktan Düşülecek)</h5>
                                @foreach($malzemeler as $m)
                                    <div class="col-md-6 mb-2 d-flex align-items-center">
                                        <span class="me-2 text-truncate" style="width: 150px;" title="{{ $m->isim }}">{{ $m->isim }} ({{ $m->stok_miktari }} {{ $m->birim }} var)</span>
                                        <input type="number" name="malzemeler[{{ $m->id }}]" class="form-control form-control-sm w-50" placeholder="Miktar" value="0" min="0">
                                    </div>
                                @endforeach
                            </div>

                            <div class="mb-3">
                                <label class="form-label">📷 Bitiş Fotoğrafı Yükle</label>
                                <input type="file" name="bitis_foto" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">📝 Yapılan Çözüm Detayı</label>
                                <textarea name="cozum_notu" class="form-control" rows="3" placeholder="Arızayı nasıl giderdiğinizi detaylandırın..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-success w-100">✅ Görevi Başarıyla Bitir ve Raporla</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach

        @if($arizalar->isEmpty())
            <div class="col-12">
                <div class="alert alert-success">Üzerinizde aktif bir saha görevi bulunmamaktadır. Tüm sistem kararlı çalışıyor.</div>
            </div>
        @endif
    </div>
@endsection
<script>
    // Sayfa açıldığında personelin anlık GPS konumunu al
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            let formData = new FormData();
            formData.append('lat', position.coords.latitude);
            formData.append('lng', position.coords.longitude);
            formData.append('_token', '{{ csrf_token() }}');

            // Arka planda sunucuya (veritabanına) gönder
            fetch('/konum-guncelle', {
                method: 'POST',
                body: formData
            }).then(response => console.log("📍 Konum merkeze iletildi."));
        });
    } else {
        console.log("Tarayıcı konum özelliğini desteklemiyor.");
    }
</script>