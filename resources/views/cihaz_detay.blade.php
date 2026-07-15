@extends('layout')

@section('icerik')
    <h2>Cihaz Analiz Paneli: {{ $cihaz->isim }}</h2>
    <p><strong>Barkod:</strong> {{ $cihaz->seri_no }} | <strong>Durum:</strong> {{ $cihaz->durum }}</p>

    <h3>Geçmiş Hareket Kayıtları (Kara Kutu)</h3>
    <table style="width: 100%; border-collapse: collapse;">
        <tr style="background: #eee;">
            <th>Tarih</th>
            <th>İşlemi Yapan Mühendis</th>
            <th>Eski Durum</th>
            <th>Yeni Durum</th>
        </tr>
        @foreach($cihaz->loglar()->latest()->get() as $log)
        <tr>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $log->created_at }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $log->kullanici->name }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $log->eski_durum }}</td>
            <td style="padding: 8px; border: 1px solid #ccc;">{{ $log->yeni_durum }}</td>
        </tr>
        @endforeach
    </table>
@endsection