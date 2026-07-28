@extends('layout')

@section('icerik')
<div class="row mt-4">

    <!-- SOL: ROL LİSTESİ -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-dark text-white fw-bold rounded-top-4">
                👥 Roller
            </div>
            <div class="list-group list-group-flush" id="rolListesi">
                @foreach($roller as $rol)
                    <a href="#" class="list-group-item list-group-item-action rol-sec" data-id="{{ $rol->id }}" data-isim="{{ $rol->isim }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">{{ $rol->isim }}</span>
                            <span class="badge bg-secondary rounded-pill">{{ $rol->kullanicilar_count }} personel</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h6 class="fw-bold mb-3">➕ Yeni Rol Ekle</h6>
                <form action="/rol-ekle" method="POST">
                    @csrf
                    <input type="text" name="isim" class="form-control mb-2" placeholder="Örn: Envanterci" required>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Rol Oluştur</button>
                </form>
            </div>
        </div>
    </div>

    <!-- SAĞ: İZİN LİSTESİ -->
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span id="secilenRolBaslik">⬅️ Soldan bir rol seçin</span>
                <button type="button" class="btn btn-sm btn-outline-danger" id="rolSilBtn" style="display:none;">🗑️ Rolü Sil</button>
            </div>
            <div class="card-body" id="izinPaneli" style="display:none;">
                <form id="izinForm" method="POST">
                    @csrf
                    @foreach($izinler as $grupAdi => $grupIzinleri)
                        <h6 class="fw-bold text-primary mt-3 mb-2">{{ $grupAdi }}</h6>
                        <div class="row mb-2">
                            @foreach($grupIzinleri as $izin)
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input izin-checkbox" type="checkbox" name="izinler[]" value="{{ $izin->id }}" id="izin_{{ $izin->id }}">
                                        <label class="form-check-label" for="izin_{{ $izin->id }}">
                                            {{ $izin->aciklama }}
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                    <button type="submit" class="btn btn-success fw-bold mt-3">💾 İzinleri Kaydet</button>
                </form>
            </div>
            <div class="card-body text-center text-muted py-5" id="bosMesaj">
                Bir rol seçtiğinizde, o role ait izinleri buradan düzenleyebilirsiniz.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    let seciliRolId = null;

    document.querySelectorAll('.rol-sec').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            seciliRolId = this.dataset.id;
            let rolIsim = this.dataset.isim;

            document.getElementById('secilenRolBaslik').innerText = '🔑 ' + rolIsim + ' — İzinleri';
            document.getElementById('izinPaneli').style.display = 'block';
            document.getElementById('bosMesaj').style.display = 'none';
            document.getElementById('rolSilBtn').style.display = 'inline-block';

            document.getElementById('izinForm').action = '/rol-izin-guncelle/' + seciliRolId;
            document.getElementById('rolSilBtn').onclick = function() {
                if (confirm(rolIsim + ' rolünü silmek istediğinize emin misiniz?')) {
                    let form = document.createElement('form');
                    form.method = 'POST';
                    form.action = '/rol-sil/' + seciliRolId;
                    form.innerHTML = '@csrf';
                    document.body.appendChild(form);
                    form.submit();
                }
            };

            // Önce tüm checkbox'ları temizle
            document.querySelectorAll('.izin-checkbox').forEach(cb => cb.checked = false);

            // Bu rolün mevcut izinlerini getir ve işaretle
            fetch('/rol-izinleri/' + seciliRolId)
                .then(res => res.json())
                .then(data => {
                    data.izinler.forEach(function(izinId) {
                        let checkbox = document.getElementById('izin_' + izinId);
                        if (checkbox) checkbox.checked = true;
                    });
                });
        });
    });
});
</script>
@endsection