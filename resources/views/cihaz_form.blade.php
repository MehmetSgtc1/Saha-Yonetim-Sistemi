@extends('layout')

{{-- 
  Bu sayfa, yeni bir Telekom Cihazını/Donanımını (Örn: Saha dolabı, Modem)
  veritabanına kaydetmek için kullanılan form arayüzüdür.
--}}
@section('icerik')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4 shadow-sm border-0 mt-4">
            <h4 class="fw-bold mb-4 text-primary">📱 Yeni Telekom Cihazı / Donanım Kaydı</h4>
            
            {{-- Form verileri POST metodu ile /cihaz-kaydet rotasına (CihazController@kaydet) yollanır --}}
            {{-- enctype="multipart/form-data": Forma fotoğraf/dosya yükleneceğini belirtir --}}
            <form action="/cihaz-kaydet" method="POST" enctype="multipart/form-data">
                @csrf {{-- Güvenlik için CSRF Token --}}
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Cihaz Adı / Modeli:</label>
                        <input type="text" name="isim" class="form-control" placeholder="Örn: Cisco Yönlendirici" required>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Seri Numarası (Barkod):</label>
                        {{-- Benzersiz (unique) olmalıdır. Eğer sistemde varsa hata verecektir. --}}
                        <input type="text" name="seri_no" class="form-control" placeholder="Örn: CS-984210" required>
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
                        <label class="form-label fw-bold">Cihaz Nokta Tipi:</label>
                        <select name="nokta_tipi" class="form-select" required>
                            <option value="Saha Dolabı (Tip-7)">Saha Dolabı (Tip-7)</option>
                            <option value="Saha Dolabı (Tip-23)">Saha Dolabı (Tip-23)</option>
                            <option value="Fiber Dağıtım Kutusu">Fiber Dağıtım Kutusu</option>
                            <option value="Ana Trafo">Ana Trafo</option>
                            <option value="Müşteri Binası">Müşteri Binası</option>
                            <option value="Direk">Direk</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Konum İl:</label>
                        <input type="text" name="il" class="form-control" placeholder="Örn: Gaziantep" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Konum İlçe:</label>
                        <input type="text" name="ilce" class="form-control" placeholder="Örn: Şehitkamil" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold">Cihazın Fotoğrafı (Opsiyonel):</label>
                    <input type="file" name="fotograf" class="form-control" accept="image/*">
                </div>
                
                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                    🚀 Sisteme Cihazı Kaydet
                </button>
            </form>
        </div>
    </div>
</div>
@endsection