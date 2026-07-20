@extends('layout')

@section('icerik')
<div class="row mb-4">
    <!-- KRİTİK STOK UYARISI -->
    @if($kritikStoklar->count() > 0)
    <div class="col-12 mb-4">
        <div class="card border-danger shadow-sm">
            <div class="card-header bg-danger text-white fw-bold">
                ⚠️ DİKKAT: Kritik Stok Seviyesi!
            </div>
            <div class="card-body">
                <p class="mb-2">Aşağıdaki malzemelerin stoğu tükenmek üzere. Lütfen acil sipariş geçin:</p>
                <ul class="list-group">
                    @foreach($kritikStoklar as $stok)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>{{ $stok->isim }}</strong>
                            <span class="badge bg-danger rounded-pill">Sadece {{ $stok->stok_miktari }} {{ $stok->birim }} Kaldı!</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif
    
    <div class="col-12">
        <h2 class="fw-bold text-dark mb-4">📊 Yönetim Özeti</h2>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card h-100 p-4">
            <h5 class="fw-bold text-primary mb-3">👨‍🔧 Saha Ekibi (Toplam: {{ $toplamPersonel }})</h5>
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead><tr><th>İsim</th><th>Yaş</th><th>Durum</th></tr></thead>
                    <tbody>
                        @foreach($personeller as $p)
                        <tr>
                            <td class="fw-bold">{{ $p->name }}</td>
                            <td>{{ $p->yas }}</td>
                            <td>
                                @if($p->durum == 'Musait') <span class="badge bg-success">Müsait</span>
                                @else <span class="badge bg-danger">{{ $p->durum }}</span> @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card h-100 p-4">
            <h5 class="fw-bold text-warning mb-3">📦 Malzeme Deposu</h5>
            <div class="table-responsive">
                <table class="table table-borderless">
                    <thead><tr><th>Malzeme</th><th>Stok</th></tr></thead>
                    <tbody>
                        @foreach($malzemeler as $m)
                        <tr>
                            <td class="fw-bold">{{ $m->isim }}</td>
                            <td>
                                <span class="badge bg-warning text-dark fs-6">{{ $m->stok_miktari }} {{ $m->birim }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- GRAFİKLER BÖLÜMÜ (YAN YANA 2 GRAFİK) -->
<div class="row mb-5">
    <!-- Sol Taraf: Sistem Durumu -->
    <div class="col-md-6">
        <div class="card shadow-sm p-4 border-0 h-100">
            <h5 class="fw-bold text-dark mb-4">📈 Genel Sistem Durumu</h5>
            <div style="height: 300px; width: 100%;">
                <canvas id="sistemDurumGrafigi"></canvas>
            </div>
        </div>
    </div>
    <!-- Sağ Taraf: Personel Performansı -->
    <div class="col-md-6">
        <div class="card shadow-sm p-4 border-0 h-100">
            <h5 class="fw-bold text-primary mb-4">🏆 Personel Performansı</h5>
            <div style="height: 300px; width: 100%;">
                <canvas id="performansGrafigi"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Kütüphanesi -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card p-4 mb-5">
    <h5 class="fw-bold text-dark mb-4">📋 Günlük İş Raporları ve Malzeme Çıkış Geçmişi</h5>
    <div class="table-responsive">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th>Sorumlu & Ekip</th>
                    <th>Arıza (Sorun)</th>
                    <th>Çalışma Saatleri</th>
                    <th>Kullanılan Malzemeler</th>
                    <th>Çözüm Notu</th>
                </tr>
            </thead>
           <tbody>
                @foreach($isGecmisi as $is)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $is->user->name ?? 'Silinmiş Personel' }}</strong><br>
                        <small class="text-muted">+{{ $is->ekip_sayisi - 1 }} Kişi ({{ $is->ekip_uyeleri }})</small>
                    </td>
                    <td class="fw-bold">{{ $is->sorun_tanimi ?? 'Belirtilmemiş' }}</td>
                    <td>
                        <span class="text-success">Baş: {{ $is->is_baslangic_saati ? \Carbon\Carbon::parse($is->is_baslangic_saati)->format('H:i') : '-' }}</span><br>
                        <span class="text-danger">Bit: {{ $is->is_bitis_saati ? \Carbon\Carbon::parse($is->is_bitis_saati)->format('H:i') : '-' }}</span>
                    </td>
                    <td>
                        @foreach($is->malzemeler as $malzeme)
                            <span class="badge bg-info text-dark mb-1">{{ $malzeme->isim }} ({{ $malzeme->pivot->miktar }} {{ $malzeme->birim }})</span><br>
                        @endforeach
                    </td>
                    <td class="text-muted">{{ $is->cozum_notu }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. SİMİT GRAFİĞİ (Sistem Durumu)
        const ctx = document.getElementById('sistemDurumGrafigi').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Bekleyen Görevler', 'Şu An Sahada İşlemde', 'Tamamlanan İşler'],
                datasets: [{
                    data: [
                        {{ $bekleyenSayisi ?? 0 }}, 
                        {{ $islemdeSayisi ?? 0 }}, 
                        {{ $tamamlananSayisi ?? 0 }}
                    ],
                    backgroundColor: ['#dc3545', '#ffc107', '#198754'],
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // 2. SÜTUN GRAFİĞİ (Personel Performansı)
        const perfCtx = document.getElementById('performansGrafigi');
        if(perfCtx) {
            new Chart(perfCtx.getContext('2d'), {
                type: 'bar', 
                data: {
                    // Controller'dan gelen dizileri JSON olarak alıyoruz
                    labels: {!! json_encode($performansIsimleri ?? []) !!},
                    datasets: [{
                        label: 'Tamamlanan Görev Sayısı',
                        data: {!! json_encode($performansSayilari ?? []) !!},
                        backgroundColor: '#0d6efd',
                        borderRadius: 5
                    }]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    });
</script>
@endsection