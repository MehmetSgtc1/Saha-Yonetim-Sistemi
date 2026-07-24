@extends('layout')

{{-- 
  YÖNETİCİ GÖSTERGE PANELİ (Dashboard)
  Sisteme 'admin' veya 'yonetici' rolüyle giren kişinin gördüğü ilk sayfadır.
  Bekleyen işler, stok durumu, personel performansı gibi özet verileri içerir.
--}}
@section('icerik')
<div class="row mb-4">
    <!-- KRİTİK STOK UYARISI -->
    {{-- Stok miktarı 10'un altına düşen malzemeler kırmızı uyarı kutusu olarak en üstte gösterilir --}}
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
    
    <!-- BEKLEYEN GÖREVLER VE AKILLI ATAMA TABLOSU -->
    <div class="col-12 mb-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark fw-bold fs-5 d-flex justify-content-between align-items-center">
                <span>⏳ Bekleyen Çağrılar ve Arızalar ({{ $bekleyenTalepler->count() }})</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#ID</th>
                                <th>Arıza Konumu</th>
                                <th>Sorun Tanımı</th>
                                <th class="text-end">Operasyon</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Henüz kimseye atanmamış arıza taleplerini listeler --}}
                            @forelse($bekleyenTalepler as $talep)
                            <tr>
                                <td class="fw-bold">#{{ $talep->id }}</td>
                                <td>
                                    <div class="fw-bold text-dark">📍 {{ $talep->il ?? 'İl Yok' }} / {{ $talep->ilce ?? 'İlçe Yok' }}</div>
                                    <small class="text-muted">{{ $talep->acik_adres }}</small><br>
                                    <span class="badge bg-secondary" style="font-size: 0.7rem;">{{ $talep->nokta_tipi }}</span>
                                </td>
                                <td class="text-danger fw-bold">{{ $talep->sorun_tanimi }}</td>
                                <td class="text-end">
                                    <!-- AKILLI ATAMA BUTONU (Algoritmayı Tetikler) -->
                                    {{-- Bu butona basıldığında ArizaController'daki otomatikAta() fonksiyonu çalışır --}}
                                    <form action="/ariza/otomatik-ata/{{ $talep->id }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success fw-bold shadow-sm" title="Müsait olan en yakın ekibi bul ve ata">
                                            🤖 En Yakın Ekibe Ata
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted p-4">Şu an bekleyen hiçbir arıza veya çağrı bulunmuyor. Saha tertemiz! 🎉</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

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
<a href="/ariza-gecmisi" class="btn btn-info fw-bold">📜 Arıza Geçmişi ve Yönetimi</a>

<!-- Chart.js Kütüphanesi: Grafikleri çizmek için kullanıyoruz -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card p-4 mb-5 shadow-sm border-0 mt-4">
    <h5 class="fw-bold text-dark mb-4">📋 Detaylı İş Raporları ve Saha Geçmişi (Tamamlananlar)</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Sorumlu & Ekip</th>
                    <th>Arıza Yeri ve Sorun</th>
                    <th>Çalışma Süresi</th>
                    <th>Kullanılan Malzemeler</th>
                    <th>Çözüm Notu</th>
                </tr>
            </thead>
           <tbody>
                {{-- Durumu 'Tamamlandı' olan arızaların listesi --}}
                @forelse($isGecmisi as $is)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $is->user->name ?? 'Silinmiş Personel' }}</strong><br>
                        @if($is->ekip_sayisi > 1)
                            <small class="text-muted">+{{ $is->ekip_sayisi - 1 }} Kişi ({{ $is->ekip_uyeleri }})</small>
                        @endif
                    </td>
                    <td>
                        <!-- YENİ DİNAMİK ADRES BİLGİSİ -->
                        <div class="fw-bold text-dark mb-1">📍 {{ $is->il ?? 'İl Yok' }} / {{ $is->ilce ?? 'İlçe Yok' }}</div>
                        <span class="badge bg-secondary mb-1">{{ $is->nokta_tipi ?? 'Belirtilmemiş' }}</span><br>
                        <small class="text-danger fw-bold">Sorun:</small> <small class="text-muted">{{ $is->sorun_tanimi }}</small>
                    </td>
                    <td>
                        <span class="text-success fw-bold">Başlangıç:</span> <br>
                        <small>{{ $is->is_baslangic_saati ? \Carbon\Carbon::parse($is->is_baslangic_saati)->format('d.m.Y H:i') : '-' }}</small><br>
                        <span class="text-danger fw-bold">Bitiş:</span> <br>
                        <small>{{ $is->is_bitis_saati ? \Carbon\Carbon::parse($is->is_bitis_saati)->format('d.m.Y H:i') : '-' }}</small>
                    </td>
                    <td>
                        {{-- Personelin görevde kullandığı depodan düşülen malzemeler --}}
                        @forelse($is->malzemeler as $malzeme)
                            <span class="badge bg-info text-dark mb-1">{{ $malzeme->isim }} ({{ $malzeme->pivot->miktar }} {{ $malzeme->birim }})</span><br>
                        @empty
                            <small class="text-muted">Malzeme Kullanılmadı</small>
                        @endforelse
                    </td>
                    <td>
                        <small class="text-muted fst-italic">"{{ $is->cozum_notu ?? 'Not girilmemiş.' }}"</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted p-4">Sistemde henüz tamamlanmış bir saha görevi bulunmuyor.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    // Grafikleri oluşturmak için verileri PHP'den Javascript'e aktarıyoruz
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

        // 2. SÜTUN GRAFİĞİ (Personel Performansı - En çok iş çözen personel)
        const perfCtx = document.getElementById('performansGrafigi');
        if(perfCtx) {
            new Chart(perfCtx.getContext('2d'), {
                type: 'bar', 
                data: {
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