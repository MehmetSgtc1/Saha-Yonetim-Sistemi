@extends('layout')

{{-- 
  Bu sayfa, müşterilerden gelen telefon çağrılarını dinleyen 
  Çağrı Merkezi yetkilisinin, adresi ve sorunu yazarak sisteme "Bekleyen Arıza" 
  olarak kaydettiği form ekranıdır.
--}}
@section('icerik')
<div class="row justify-content-center">
    <div class="col-lg-8 mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold fs-5">
                📞 Yeni Müşteri Çağrısı / Arıza Kaydı Al
            </div>
            <div class="card-body p-4">
                {{-- Form verileri POST metodu ile /cagri-kaydet rotasına gönderilir --}}
                <form action="/cagri-kaydet" method="POST">
                    @csrf {{-- Güvenlik için zorunlu token (CSRF koruması) --}}
                    
                    <h6 class="fw-bold text-dark mb-3">Arıza Konum Bilgileri</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">İl</label>
                            <input type="text" name="il" class="form-control" placeholder="Örn: Gaziantep" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">İlçe</label>
                            <input type="text" name="ilce" class="form-control" placeholder="Örn: Şehitkamil" required>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Tam Açık Adres</label>
                        {{-- Çağrı merkezi tam koordinat bilmediği için açık adres girer, 
                             yönetici harita üzerinden bu adresi iğneleyerek koordinata dönüştürebilir --}}
                        <textarea name="acik_adres" class="form-control" rows="2" placeholder="Mahalle, Sokak, Bina No..." required></textarea>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-dark mb-3">Arıza Detayı</h6>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Müşterinin İlettiği Sorun</label>
                        {{-- Müşterinin söylediği hata not edilir. Örn: "Cihazın internet ışığı yanmıyor" --}}
                        <textarea name="sorun_tanimi" class="form-control" rows="3" placeholder="Örn: İnternet ışığı kırmızı yanıyor, bağlantı yok..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                        📥 Çağrıyı Kaydet ve Bekleyenlere Düşür
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection