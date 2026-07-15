@extends('layout')

@section('icerik')
    <h2>Telekom Donanım Envanteri</h2>
    
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: white;">
        <thead>
            <tr style="background-color: #343a40; color: white;">
                <th style="padding: 12px; border: 1px solid #ddd;">Görsel</th> <th style="padding: 12px; border: 1px solid #ddd;">Seri No (Barkod)</th>
                <th style="padding: 12px; border: 1px solid #ddd;">Cihaz Modeli</th>
                <th style="padding: 12px; border: 1px solid #ddd;">Bulunduğu Santral</th>
                <th style="padding: 12px; border: 1px solid #ddd;">Durum</th>
                <th style="padding: 12px; border: 1px solid #ddd;">İşlem (Güncelle)</th>
            </tr>
            
        </thead>
        <tbody>
            @foreach($tumCihazlar as $cihaz)
                <tr>
                    <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                        @if($cihaz->fotograf)
                            <img src="{{ asset('storage/' . $cihaz->fotograf) }}" alt="Cihaz Resmi" style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                        @else
                            <span style="color: #999; font-size: 11px; font-style: italic;">Görsel Yok</span>
                        @endif
                    </td>

                    <td style="padding: 12px; border: 1px solid #ddd; font-family: monospace; font-weight: bold;">{{ $cihaz->seri_no }}</td>
                    <td style="padding: 12px; border: 1px solid #ddd;">
                        <a href="/cihaz-detay/{{ $cihaz->id }}">{{ $cihaz->isim }}</a>
                    </td>
                    <td style="padding: 12px; border: 1px solid #ddd;">{{ $cihaz->bolge->isim }}</td>
                    
                    <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                        @if($cihaz->durum == 'Aktif')
                            <span style="background: #28a745; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Aktif</span>
                        @elseif($cihaz->durum == 'Bakımda')
                            <span style="background: #ffc107; color: black; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Bakımda</span>
                        @else
                            <span style="background: #dc3545; color: white; padding: 5px 10px; border-radius: 15px; font-size: 12px;">Arızalı</span>
                        @endif
                    </td>
                    <td style="padding: 12px; border: 1px solid #ddd; text-align: center;">
                        <form action="/cihaz-guncelle/{{ $cihaz->id }}" method="POST" style="display: flex; gap: 5px; justify-content: center;">
                            @csrf
                            <select name="yeni_durum" style="padding: 3px; font-size: 12px;">
                                <option value="Aktif" {{ $cihaz->durum == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="Bakımda" {{ $cihaz->durum == 'Bakımda' ? 'selected' : '' }}>Bakımda</option>
                                <option value="Arızalı" {{ $cihaz->durum == 'Arızalı' ? 'selected' : '' }}>Arızalı</option>
                            </select>
                            <button type="submit" style="background: #007bff; color: white; border: none; padding: 3px 8px; border-radius: 3px; cursor: pointer; font-size: 12px;">Değiştir</button>
                        </form>
                     </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection