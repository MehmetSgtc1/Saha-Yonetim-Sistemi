@extends('layout')

{{-- 
  DEPO VE ENVANTER YÖNETİM MERKEZİ
  Yöneticinin depodaki malzemeleri gördüğü, stok ekleyebildiği ve 
  sahadaki mühendislerden/teknisyenlerden gelen malzeme taleplerini
  onaylayıp reddettiği sayfadır.
--}}
@section('icerik')
<style>
    /* BEYAZ YAZI DÜZELTMESİ: Sadece bu sayfadaki sekmelerin rengini eziyoruz */
    #envanterTab .nav-link {
        color: #495057 !important; /* Koyu Gri */
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        margin-right: 5px;
        opacity: 0.8;
    }
    #envanterTab .nav-link.active {
        color: #0d6efd !important; /* Mavi (Aktif) */
        background-color: #ffffff;
        border-bottom-color: transparent;
        opacity: 1;
    }
</style>

<div class="container-fluid mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">📦 Depo ve Envanter Yönetim Merkezi</h3>
        <button class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#yeniMalzemeModal">
            ➕ Yeni Malzeme Ekle
        </button>
    </div>

    <!-- Sekmeler -->
    <ul class="nav nav-tabs fw-bold mb-4 border-bottom-0" id="envanterTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="stok-tab" data-bs-toggle="tab" data-bs-target="#stok" type="button">
                📊 Mevcut Depo Envanteri ({{ $malzemeler->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="talep-tab" data-bs-toggle="tab" data-bs-target="#talep" type="button">
                📨 Personel Takviye Talepleri 
                @php $bekleyenTalep = $talepler->where('durum', 'Bekliyor')->count(); @endphp
                @if($bekleyenTalep > 0)
                    <span class="badge bg-danger ms-1">{{ $bekleyenTalep }}</span>
                @endif
            </button>
        </li>
    </ul>

    <div class="tab-content bg-white p-4 rounded-4 shadow-sm border" id="envanterTabContent">
        
        <!-- 1. SEKME: MEVCUT STOKLAR -->
        <div class="tab-pane fade show active" id="stok" role="tabpanel">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Malzeme / Donanım Adı</th>
                        <th>Mevcut Stok</th>
                        <th>Birim</th>
                        <th class="text-end">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($malzemeler as $m)
                    <tr>
                        <td class="fw-bold text-muted">#{{ $m->id }}</td>
                        <td class="fw-bold">{{ $m->isim }}</td>
                        <td>
                            @if($m->stok_miktari < 10)
                                <span class="badge bg-danger fs-6">{{ $m->stok_miktari }}</span> <small class="text-danger fw-bold">(Kritik)</small>
                            @else
                                <span class="badge bg-success fs-6">{{ $m->stok_miktari }}</span>
                            @endif
                        </td>
                        <td>{{ $m->birim }}</td>
                        <td class="text-end">
                            <!-- HIZLI STOK EKLEME BUTONU -->
                            <button type="button" class="btn btn-sm btn-outline-success fw-bold me-2" onclick="stokArtir({{ $m->id }}, '{{ $m->isim }}', '{{ $m->birim }}')">
                                ➕ Ekle
                            </button>

                            <!-- SİLME BUTONU -->
                            <form action="/envanter-sil/{{ $m->id }}" method="POST" class="d-inline sil-form">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-bold">🗑️ Sil</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">Depoda hiçbir malzeme bulunmuyor.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- 2. SEKME: PERSONEL TALEPLERİ -->
        <div class="tab-pane fade" id="talep" role="tabpanel">
            <table class="table table-hover align-middle">
                <thead class="table-light border-bottom">
                    <tr>
                        <th>Tarih</th>
                        <th>Talep Eden Personel</th>
                        <th>İstenen Malzeme</th>
                        <th>Adet</th>
                        <th>Gerekçe</th>
                        <th>Durum</th>
                        <th class="text-end">Aksiyon</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($talepler as $t)
                    <tr class="{{ $t->durum == 'Bekliyor' ? 'table-warning' : '' }}">
                        <td>{{ $t->created_at->format('d.m.Y H:i') }}</td>
                        <td class="fw-bold">👷 {{ $t->kullanici->name ?? 'Bilinmiyor' }}</td>
                        <td class="fw-bold text-primary">{{ $t->malzeme_adi }}</td>
                        <td class="fs-6 fw-bold">{{ $t->adet }}</td>
                        <td>{{ Str::limit($t->aciklama, 30) ?: '-' }}</td>
                        <td>
                            @if($t->durum == 'Bekliyor')
                                <span class="badge bg-warning text-dark">Bekliyor</span>
                            @elseif($t->durum == 'Onaylandı')
                                <span class="badge bg-success">Onaylandı</span>
                            @else
                                <span class="badge bg-danger">Reddedildi</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($t->durum == 'Bekliyor')
                                <form action="/talep-durum/{{ $t->id }}/Onaylandı" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success fw-bold">✅ Onayla</button>
                                </form>
                                <form action="/talep-durum/{{ $t->id }}/Reddedildi" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger fw-bold ms-1">❌ Reddet</button>
                                </form>
                            @else
                                <span class="text-muted small">İşlem Yapıldı</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Personellerden gelen bir malzeme talebi yok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- ==========================================
     YENİ MALZEME (SIFIRDAN) EKLEME MODALI
=========================================== -->
<div class="modal fade" id="yeniMalzemeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">➕ Yeni Envanter Kaydı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            @if ($errors->any())
                <div style="color: red;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="/envanter-ekle" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="fw-bold mb-1">Malzeme / Donanım Adı</label>
                        <input type="text" name="isim" class="form-control" required placeholder="Örn: 24 Port Switch">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold mb-1">Başlangıç Stoku</label>
                            <input type="number" name="stok_miktari" class="form-control" required min="0" value="0">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold mb-1">Birim Cinsi</label>
                            <select name="birim" class="form-select" required>
                                <option value="Adet">Adet</option>
                                <option value="Metre">Metre</option>
                                <option value="Kutu">Kutu</option>
                                <option value="Rulo">Rulo</option>
                                <option value="Çift">Çift</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-primary fw-bold">Stoka Ekle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT: SWEETALERT İŞLEMLERİ -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // --- SİLME ONAYI ---
    const silButonlari = document.querySelectorAll('.sil-form');
    silButonlari.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Emin misiniz?',
                text: "Bu malzeme envanterden kalıcı olarak silinecek!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Evet, Sil!',
                cancelButtonText: 'İptal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            })
        });
    });

    // --- SEKME HAFIZASI ---
    let envTabs = document.querySelectorAll('button[data-bs-toggle="tab"]');
    envTabs.forEach((tab) => {
        tab.addEventListener('shown.bs.tab', function (e) {
            localStorage.setItem('aktifEnvanterSekme', e.target.id);
        });
    });
    let kayitliSekme = localStorage.getItem('aktifEnvanterSekme');
    if (kayitliSekme) {
        let secilecekSekme = document.getElementById(kayitliSekme);
        if(secilecekSekme) new bootstrap.Tab(secilecekSekme).show();
    }
});

// --- HIZLI STOK ARTIRMA (SWEETALERT POPUP) ---
window.stokArtir = function(id, isim, birim) {
    Swal.fire({
        title: isim,
        text: `Depoya kaç ${birim} eklemek istiyorsunuz?`,
        icon: 'info',
        input: 'number',
        inputAttributes: {
            min: 1,
            step: 1
        },
        showCancelButton: true,
        confirmButtonColor: '#198754',
        confirmButtonText: 'Stoğa Ekle',
        cancelButtonText: 'İptal',
        inputValidator: (value) => {
            if (!value || value <= 0) {
                return 'Lütfen eklenecek geçerli bir miktar girin!';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Arka planda form oluşturup gönderiyoruz
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '/envanter-stok-artir/' + id;
            
            let csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);

            let miktarInput = document.createElement('input');
            miktarInput.type = 'hidden';
            miktarInput.name = 'eklenecek_miktar';
            miktarInput.value = result.value;
            form.appendChild(miktarInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endsection