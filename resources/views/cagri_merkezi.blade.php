@extends('layout')
@section('icerik')
<div class="row justify-content-center">
    <div class="col-md-6 mt-4">
        <div class="card p-4">
            <h4 class="text-danger fw-bold text-center mb-2">☎️ Çağrı Merkezi Arıza Bildirimi</h4>
            <p class="text-muted text-center mb-4">Gelen çağrıları sisteme (havuza) buradan düşürün.</p>
            
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded">{{ session('success') }}</div>
            @endif

            <form action="/cagri-kaydet" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Şikayet Edilen Bölge / İlçe</label>
                    <select name="bolge_id" class="form-select form-select-lg" required>
                        <option value="">-- Lütfen Bölge Seçin --</option>
                        @foreach($bolgeler as $b)
                            <option value="{{ $b->id }}">{{ $b->isim }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Müşteri Şikayeti / Sorun Tanımı</label>
                    <textarea name="sorun_tanimi" class="form-control" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold">Havuza Arıza Kaydı Aç</button>
            </form>
        </div>
    </div>
</div>
@endsection