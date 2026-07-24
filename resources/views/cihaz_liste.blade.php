@extends('layout')

{{-- 
  Bu sayfa, sisteme kayıtlı olan tüm telekom cihazlarını liste halinde
  gösteren ve hızlıca durumlarını güncelleyebildiğimiz arayüzdür.
--}}
@section('icerik')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">📡 Telekom Donanım Envanteri</h4>
        <a href="/cihaz-form" class="btn btn-primary">+ Yeni Cihaz</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-borderless align-middle">
            <thead class="bg-light">
                <tr>
                    <th>Görsel</th> 
                    <th>Seri No (Barkod)</th>
                    <th>Cihaz Modeli</th>
                    <th>Konum</th>
                    <th class="text-center">Durum</th>
                    <th class="text-center">İşlem (Güncelle)</th>
                </tr>
            </thead>
            <tbody>
                {{-- Controller'dan gelen $tumCihazlar değişkeni üzerinde döngü --}}
                @foreach($tumCihazlar as $cihaz)
                    <tr>
                        <td>
                            {{-- Cihazın fotoğrafı veritabanında varsa göster, yoksa 'Görsel Yok' yaz --}}
                            @if($cihaz->fotograf)
                                <img src="{{ asset('storage/' . $cihaz->fotograf) }}" alt="Cihaz Resmi" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                            @else
                                <span class="badge bg-secondary">Görsel Yok</span>
                            @endif
                        </td>

                        <td class="fw-bold font-monospace">{{ $cihaz->seri_no }}</td>
                        
                        <td class="fw-bold">
                            {{-- İsmine tıklanınca detay sayfasına yönlendirir --}}
                            <a href="/cihaz-detay/{{ $cihaz->id }}" class="text-decoration-none text-primary">{{ $cihaz->isim }}</a>
                        </td>
                        
                        {{-- Cihazın kendi tablosundaki il/ilce bilgilerini gösterir --}}
                        <td class="text-muted">{{ $cihaz->il ?? '' }} / {{ $cihaz->ilce ?? '' }}</td>
                        
                        <td class="text-center">
                            {{-- Duruma göre renkli rozet (badge) atar --}}
                            @if($cihaz->durum == 'Aktif')
                                <span class="badge bg-success px-3 py-2">Aktif</span>
                            @elseif($cihaz->durum == 'Bakımda')
                                <span class="badge bg-warning text-dark px-3 py-2">Bakımda</span>
                            @else
                                <span class="badge bg-danger px-3 py-2">Arızalı</span>
                            @endif
                        </td>
                        
                        <td class="text-center">
                            {{-- Hızlı Durum Güncelleme Formu (Değişiklik loga kaydedilir) --}}
                            <form action="/cihaz-guncelle/{{ $cihaz->id }}" method="POST" class="d-flex gap-2 justify-content-center">
                                @csrf
                                <select name="yeni_durum" class="form-select form-select-sm" style="width: auto;">
                                    <option value="Aktif" {{ $cihaz->durum == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Bakımda" {{ $cihaz->durum == 'Bakımda' ? 'selected' : '' }}>Bakımda</option>
                                    <option value="Arızalı" {{ $cihaz->durum == 'Arızalı' ? 'selected' : '' }}>Arızalı</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Değiştir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection