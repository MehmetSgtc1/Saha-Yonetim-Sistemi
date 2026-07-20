@extends('layout')

@section('icerik')
    <h2 class="fw-bold mb-4 text-dark">🛠️ Saha Operasyon Görevlerim</h2>
    
    <div class="row">
        @foreach($arizalar as $a)
        <div class="col-md-6 mb-4">
            <div class="card h-100 p-0 overflow-hidden">
                <div class="card-header p-3 border-0 {{ $a->durum == 'Beklemede' ? 'bg-primary text-white' : 'bg-warning text-dark' }}">
                    <span class="fw-bold fs-5">Durum: {{ $a->durum }} (Görev #{{ $a->id }})</span>
                </div>
                <<!-- ... diğer kodlar aynı ... -->
                <div class="card-body p-4">
                    <!-- HATA ÇÖZÜMÜ: Cihaz bilgisi boş gelirse sistemi çökertme -->
                    <h5 class="fw-bold mb-2">Cihaz: {{ $a->cihaz->isim ?? 'Cihaz Tanımlı Değil' }}</h5>
                    <p class="text-muted mb-4"><strong>Arıza Sorunu:</strong> {{ $a->sorun_tanimi }}</p>

                    @if($a->durum == 'Beklemede')
<!-- ... geri kalan kısım aynı ... -->
                        <!-- DİKKAT: forma 'basla-form' class'ını ekledik -->
                        <form action="/ariza-basla/{{ $a->id }}" method="POST" enctype="multipart/form-data" class="basla-form">
                            @csrf
                            
                            <!-- YENİ: JavaScript'in konumu dolduracağı gizli alanlar -->
                            <input type="hidden" name="lat" class="lat-input">
                            <input type="hidden" name="lng" class="lng-input">

                            <div class="mb-3">
                                <label class="form-label fw-bold">📷 Başlangıç Fotoğrafı Yükle</label>
                                <input type="file" name="baslangic_foto" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold">⏱️ Tahmini Tamamlanma Süresi (Dakika)</label>
                                <input type="number" name="tahmini_sure" class="form-control" placeholder="Örn: 45" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold submit-btn">🚀 İşe Başla (Konum Doğrulamalı)</button>
                        </form>

                    @elseif($a->durum == 'İşlemde')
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
                                            <span class="text-truncate small fw-bold" style="max-width: 130px;" title="{{ $m->isim }}">{{ $m->isim }} <br><span class="text-muted fw-normal">({{ $m->stok_miktari }} {{ $m->birim }} var)</span></span>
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
                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">✅ Görevi Başarıyla Bitir ve Raporla</button>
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
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach

        @if($arizalar->isEmpty())
            <div class="col-12">
                <div class="alert alert-success border-0 shadow-sm rounded p-4 text-center">
                    🎉 Üzerinizde aktif bir saha görevi bulunmamaktadır. Tüm sistem kararlı çalışıyor.
                </div>
            </div>
        @endif
    </div>

<script>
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
    } else {
        console.log("Tarayıcı konum özelliğini desteklemiyor.");
    }
    // İŞE BAŞLA BUTONUNA BASILDIĞINDA ÇALIŞACAK KOD
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.basla-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Formun hemen gitmesini durdur

            const btn = form.querySelector('.submit-btn');
            const originalText = btn.innerHTML;
            
            // Kullanıcıya bilgi veriyoruz
            btn.innerHTML = '📍 Konum Doğrulanıyor... Lütfen Bekleyin';
            btn.disabled = true;

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    // Konumu aldık, gizli inputlara yazıyoruz
                    form.querySelector('.lat-input').value = position.coords.latitude;
                    form.querySelector('.lng-input').value = position.coords.longitude;
                    
                    // Artık formu güvenle gönderebiliriz
                    form.submit(); 
                }, function(error) {
                    // Kullanıcı konum izni vermezse veya GPS kapalıysa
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
});
</script>
@endsection