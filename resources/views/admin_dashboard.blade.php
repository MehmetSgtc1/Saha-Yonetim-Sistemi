@extends('layout')

@section('icerik')
<div class="row mb-4">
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

<div class="card p-4 mb-5">
    <h5 class="fw-bold text-dark mb-4">📋 Günlük İş Raporları ve Malzeme Çıkış Geçmişi</h5>
    <div class="table-responsive">
        <table class="table table-borderless">
            <thead>
                <tr>
                    <th>Sorumlu & Ekip</th>
                    <th>Arıza</th>
                    <th>Çalışma Saatleri</th>
                    <th>Kullanılan Malzemeler</th>
                    <th>Çözüm Notu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($isGecmisi as $is)
                <tr>
                    <td>
                        <strong class="text-primary">{{ $is->user->name }}</strong><br>
                        <small class="text-muted">+{{ $is->ekip_sayisi - 1 }} Kişi ({{ $is->ekip_uyeleri }})</small>
                    </td>
                    <td class="fw-bold">{{ $is->cihaz->isim }}</td>
                    <td>
                        <span class="text-success">Baş: {{ \Carbon\Carbon::parse($is->is_baslangic_saati)->format('H:i') }}</span><br>
                        <span class="text-danger">Bit: {{ \Carbon\Carbon::parse($is->is_bitis_saati)->format('H:i') }}</span>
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
@endsection