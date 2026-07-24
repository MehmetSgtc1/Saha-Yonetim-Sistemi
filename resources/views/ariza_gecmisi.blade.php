@extends('layout')

{{-- 
  ARIZA GEÇMİŞİ VE YÖNETİMİ
  Sistemdeki aktif/bekleyen arızaları ve geçmişte çözülmüş arızaları 
  iki ayrı sekme (tab) altında listeleyen ekran.
--}}
@section('icerik')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">📋 Arıza Yönetimi ve Geçmiş Kayıtlar</h3>
        <a href="/admin-dashboard" class="btn btn-secondary">⬅️ Yönetim Paneline Dön</a>
    </div>

    <!-- Sekmeler (Tabs) -->
    <ul class="nav nav-tabs fw-bold mb-4" id="arizaTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-danger" id="bekleyen-tab" data-bs-toggle="tab" data-bs-target="#bekleyen" type="button" role="tab">
                ⏳ Aktif / Bekleyen Arızalar ({{ $aktifArizalar->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-success" id="gecmis-tab" data-bs-toggle="tab" data-bs-target="#gecmis" type="button" role="tab">
                ✅ Çözülmüş / Geçmiş Arızalar ({{ $gecmisArizalar->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content" id="arizaTabContent">
        <!-- AKTİF ARIZALAR SEKME İÇERİĞİ -->
        <div class="tab-pane fade show active" id="bekleyen" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Konum</th>
                                <th>Sorun Tanımı</th>
                                <th>Atanan Personel</th>
                                <th>Durum</th>
                                <th>Kayıt Tarihi</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aktifArizalar as $ariza)
                            <tr>
                                <td class="fw-bold">#{{ $ariza->id }}</td>
                                <td>{{ $ariza->il }} / {{ $ariza->ilce }}<br><small class="text-muted">{{ $ariza->acik_adres }}</small></td>
                                <td>{{ Str::limit($ariza->sorun_tanimi, 40) }}</td>
                                <td>
                                    @if($ariza->user_id)
                                        <span class="badge bg-info text-dark">👷 {{ $ariza->kullanici->name ?? 'Bilinmiyor' }}</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Atama Bekliyor</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-primary">{{ $ariza->durum }}</span></td>
                                <td>{{ $ariza->created_at->format('d.m.Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="/ariza-sil/{{ $ariza->id }}" method="POST" class="d-inline sil-form">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-danger fw-bold shadow-sm">🗑️ Sil</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">Aktif veya bekleyen arıza bulunmuyor.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- GEÇMİŞ ARIZALAR SEKME İÇERİĞİ -->
        <div class="tab-pane fade" id="gecmis" role="tabpanel">
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-success">
                            <tr>
                                <th>ID</th>
                                <th>Konum</th>
                                <th>Sorun Tanımı</th>
                                <th>Çözen Personel</th>
                                <th>Durum</th>
                                <th>Bitiş Tarihi</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gecmisArizalar as $ariza)
                            <tr>
                                <td class="fw-bold">#{{ $ariza->id }}</td>
                                <td>{{ $ariza->il }} / {{ $ariza->ilce }}</td>
                                <td>{{ Str::limit($ariza->sorun_tanimi, 40) }}</td>
                                <td>
                                    <span class="badge bg-success">👷 {{ $ariza->kullanici->name ?? 'Bilinmiyor' }}</span>
                                </td>
                                <td><span class="badge bg-secondary">{{ $ariza->durum }}</span></td>
                                <td>{{ $ariza->updated_at->format('d.m.Y H:i') }}</td>
                                <td class="text-end">
                                    <form action="/ariza-sil/{{ $ariza->id }}" method="POST" class="d-inline sil-form">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-bold shadow-sm">🗑️ Sil</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">Sistemde geçmişe dönük çözülmüş bir kayıt bulunmuyor.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Silme İşlemi İçin Güvenlik Onayı (SweetAlert) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const silButonlari = document.querySelectorAll('.sil-form');
    
    silButonlari.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Formun hemen gitmesini engelle
            
            Swal.fire({
                title: 'Emin misiniz?',
                text: "Bu arıza kaydı veritabanından kalıcı olarak silinecek ve geri alınamaz!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Evet, Kalıcı Olarak Sil!',
                cancelButtonText: 'İptal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // Onay verilirse formu gönder
                }
            })
        });
    });
});
// --- SEKME HAFIZASI KODLARI ---
// Her sekme değiştiğinde, tıklanan sekmenin ID'sini tarayıcı hafızasına (localStorage) kaydet
let arizaTabs = document.querySelectorAll('button[data-bs-toggle="tab"]');
arizaTabs.forEach((tab) => {
    tab.addEventListener('shown.bs.tab', function (e) {
        localStorage.setItem('acikSekme', e.target.id);
    });
});

// Sayfa yenilendiğinde (örneğin silme işleminden sonra) hafızaya bak
let kayitliSekme = localStorage.getItem('acikSekme');
if (kayitliSekme) {
    // Hafızadaki sekmeyi bul ve Bootstrap ile onu açık hale getir
    let secilecekSekme = document.getElementById(kayitliSekme);
    if(secilecekSekme) {
        let bsTab = new bootstrap.Tab(secilecekSekme);
        bsTab.show();
    }
}
</script>
@endsection