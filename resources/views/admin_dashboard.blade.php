@extends('layout')

@section('icerik')
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h4>👨‍🔧 Saha Ekibi (Toplam: {{ $toplamPersonel }})</h4>
            <table class="table table-sm">
                <thead><tr><th>İsim</th><th>Yaş</th><th>Durum</th></tr></thead>
                <tbody>
                    @foreach($personeller as $p)
                    <tr>
                        <td>{{ $p->name }}</td>
                        <td>{{ $p->yas }}</td>
                        <td>{{ $p->durum }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h4>📦 Malzeme Deposu</h4>
            <table class="table table-sm">
                <thead><tr><th>Malzeme</th><th>Stok</th></tr></thead>
                <tbody>
                    @foreach($malzemeler as $m)
                    <tr>
                        <td>{{ $m->isim }}</td>
                        <td>{{ $m->stok_miktari }} {{ $m->birim }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card p-4">
    <h4>📋 Günlük İş Raporları ve Malzeme Çıkış Geçmişi</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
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
                    <strong>{{ $is->user->name }}</strong><br>
                    <small>+{{ $is->ekip_sayisi - 1 }} Kişi ({{ $is->ekip_uyeleri }})</small>
                </td>
                <td>{{ $is->cihaz->isim }}</td>
                <td>
                    Baş: {{ \Carbon\Carbon::parse($is->is_baslangic_saati)->format('H:i') }}<br>
                    Bit: {{ \Carbon\Carbon::parse($is->is_bitis_saati)->format('H:i') }}
                </td>
                <td>
                    @foreach($is->malzemeler as $malzeme)
                        <span class="badge bg-info text-dark">{{ $malzeme->isim }} ({{ $malzeme->pivot->miktar }} {{ $malzeme->birim }})</span><br>
                    @endforeach
                </td>
                <td>{{ $is->cozum_notu }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection