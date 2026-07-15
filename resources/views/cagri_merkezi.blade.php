@extends('layout')
@section('icerik')
<div class="row justify-content-center">
    <div class="col-md-6 mt-5">
        <div class="card shadow p-4 border-danger border-top border-4">
            <h3 class="text-danger text-center">☎️ Çağrı Merkezi Arıza Bildirimi</h3>
            <p class="text-muted text-center">Gelen çağrıları sisteme (havuza) buradan düşürün.</p>
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="/cagri-kaydet" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Şikayet Edilen Bölge / İlçe</label>
                    <select name="bolge_id" class="form-select" required>
                        <option value="">-- Lütfen Bölge Seçin --</option>
                        @foreach($bolgeler as $b)
                            <option value="{{ $b->id }}">{{ $b->isim }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Müşteri Şikayeti / Sorun Tanımı</label>
                    <textarea name="sorun_tanimi" class="form-control" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-danger w-100">Havuza Arıza Kaydı Aç</button>
            </form>
        </div>
    </div>
</div>
@endsection