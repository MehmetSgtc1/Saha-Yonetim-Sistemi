@extends('layout')

@section('icerik')

<div class="row justify-content-center">
    <div class="col-lg-8 mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold fs-5">
                📞 Yeni Müşteri Çağrısı / Arıza Kaydı Al
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div style="color: red;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="/cagri-kaydet" method="POST">
                    @csrf 
                    
                    <h6 class="fw-bold text-dark mb-3">Arıza Konum Bilgileri</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">İl</label>
                            <input type="text" id="input-il" name="il" class="form-control" placeholder="Örn: Gaziantep" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-muted small fw-bold">İlçe</label>
                            <input type="text" id="input-ilce" name="ilce" class="form-control" placeholder="Örn: Şehitkamil" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Arıza Tipi</label>
                        <select name="nokta_tipi" class="form-control" required>
                            <option value="">-- Seçiniz --</option>
                            <option value="Ev">🏠 Ev</option>
                            <option value="İşyeri">🏢 İşyeri</option>
                            <option value="Trafo">⚡ Trafo</option>
                            <option value="Direk">🔌 Elektrik Direği</option>
                            <option value="Bina">🏗️ Bina/Apartman</option>
                            <option value="Diğer">📍 Diğer</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Tam Açık Adres</label>
                        <textarea id="input-adres" name="acik_adres" class="form-control" rows="2" placeholder="Mahalle, Sokak, Bina No..." required></textarea>
                    </div>

                    <hr class="my-4">

                    <h6 class="fw-bold text-dark mb-3">Arıza Detayı</h6>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Müşterinin İlettiği Sorun</label>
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