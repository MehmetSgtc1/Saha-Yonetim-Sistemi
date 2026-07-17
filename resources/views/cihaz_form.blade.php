@extends('layout')

@section('icerik')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h4 class="fw-bold mb-4">📱 Yeni Telekom Cihazı Kaydı</h4>
            
            <form action="/cihaz-kaydet" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Cihaz Adı / Modeli:</label>
                        <input type="text" name="isim" class="form-control" placeholder="Örn: Cisco Yönlendirici" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Seri Numarası (Barkod):</label>
                        <input type="text" name="seri_no" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Cihazın Durumu:</label>
                        <select name="durum" class="form-select" required>
                            <option value="Aktif">Aktif (Çalışıyor)</option>
                            <option value="Bakımda">Bakımda (Serviste)</option>
                            <option value="Arızalı">Arızalı (Sinyal Yok)</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Bağlı Olduğu Bölge/Santral:</label>
                        <select name="bolge_id" class="form-select" required>
                            <option value="">-- Bölge Seçiniz --</option>
                            @foreach($bolgeler as $bolge)
                                <option value="{{ $bolge->id }}">{{ $bolge->isim }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Cihazın Fotoğrafı (Opsiyonel):</label>
                    <input type="file" name="fotograf" class="form-control" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold">
                    Sisteme Cihazı Kaydet
                </button>
            </form>
        </div>
    </div>
</div>
@endsection