@extends('layout')

{{-- 
  Bu sayfa, seçilen bir cihazın detaylarını ve geçmişte
  hangi kullanıcı tarafından hangi durumdan neye alındığının logunu (kaydını) gösterir.
--}}
@section('icerik')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card p-4 bg-primary text-white">
            <h3 class="fw-bold mb-2">🔍 Cihaz Analiz Paneli: {{ $cihaz->isim }}</h3>
            <p class="mb-0 fs-5">
                <span class="opacity-75">Barkod:</span> <strong>{{ $cihaz->seri_no }}</strong> | 
                <span class="opacity-75">Anlık Durum:</span> <strong>{{ $cihaz->durum }}</strong>
            </p>
        </div>
    </div>
    
    <div class="col-12">
        <div class="card p-4">
            <h4 class="fw-bold mb-4">📂 Geçmiş Hareket Kayıtları (Kara Kutu)</h4>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tarih</th>
                            <th>İşlemi Yapan Mühendis</th>
                            <th>Eski Durum</th>
                            <th>Yeni Durum</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Cihazın bağlı olduğu tüm log kayıtlarını tarihe göre en yeniden en eskiye sıralayarak getirir --}}
                        @foreach($cihaz->loglar()->latest()->get() as $log)
                        <tr>
                            <td class="text-muted">{{ $log->created_at }}</td>
                            {{-- Logu kaydeden kişinin veritabanından 'name' bilgisi çekilir --}}
                            <td class="fw-bold">{{ $log->kullanici->name }}</td>
                            <td><span class="badge bg-secondary">{{ $log->eski_durum }}</span></td>
                            <td>
                                @if($log->yeni_durum == 'Aktif') <span class="badge bg-success">{{ $log->yeni_durum }}</span>
                                @elseif($log->yeni_durum == 'Bakımda') <span class="badge bg-warning text-dark">{{ $log->yeni_durum }}</span>
                                @else <span class="badge bg-danger">{{ $log->yeni_durum }}</span> @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection