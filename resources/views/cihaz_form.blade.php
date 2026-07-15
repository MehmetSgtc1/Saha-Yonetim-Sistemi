@extends('layout')

@section('icerik')
    <h2>Yeni Telekom Cihazı Kaydı</h2>
    
    <form action="/cihaz-kaydet" method="POST" enctype="multipart/form-data" style="background: #f9f9f9; padding: 20px; border-radius: 8px;">
        @csrf
        
        <label>Cihaz Adı / Modeli:</label><br>
        <input type="text" name="isim" placeholder="Örn: Cisco Yönlendirici" required style="width: 100%; padding: 8px; margin-top: 5px;"><br><br>
        
        <label>Seri Numarası (Barkod):</label><br>
        <input type="text" name="seri_no" required style="width: 100%; padding: 8px; margin-top: 5px;"><br><br>
        
        <label>Cihazın Durumu:</label><br>
        <select name="durum" required style="width: 100%; padding: 8px; margin-top: 5px;">
            <option value="Aktif">Aktif (Çalışıyor)</option>
            <option value="Bakımda">Bakımda (Serviste)</option>
            <option value="Arızalı">Arızalı (Sinyal Yok)</option>
        </select><br><br>

        <label>Bağlı Olduğu Bölge/Santral:</label><br>
        <select name="bolge_id" required style="width: 100%; padding: 8px; margin-top: 5px;">
            <option value="">-- Bölge Seçiniz --</option>
            @foreach($bolgeler as $bolge)
                <option value="{{ $bolge->id }}">{{ $bolge->isim }}</option>
            @endforeach
        </select><br><br>
        <label>Cihazın Fotoğrafı (Opsiyonel):</label><br>
        <input type="file" name="fotograf" accept="image/*" style="margin-top: 5px;"><br><br>
        
        <button type="submit" style="background: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer;">
            Sisteme Cihazı Kaydet
        </button>
    </form>
@endsection