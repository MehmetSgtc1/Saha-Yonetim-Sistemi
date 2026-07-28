@extends('layout')

{{-- 
  Bu sayfa yöneticinin sahadaki personellerini (Mühendis/Teknisyen)
  listelediği, sildiği ve yeni personel kaydettiği (modal form) ekrandır.
--}}
@section('icerik')
@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">👥 Personel Yönetimi</h2>
    <!-- Modal'ı (Açılır Pencereyi) Açan Buton -->
    <button type="button" class="btn btn-success fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#personelEkleModal">
        ➕ Yeni Personel Ekle
    </button>
</div>

{{-- Personellerin Listelendiği Tablo Alanı --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#ID</th>
                        <th>İsim Soyisim</th>
                        <th>E-Posta</th>
                        <th>Rol</th>
                        <th>Yaş</th>
                        <th>Güncel Durum</th>
                        <th class="text-end">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Controller'dan gelen $personeller dizisini (array/collection) döngüye sokuyoruz --}}
                    @forelse($personeller as $p)
                    <tr>
                        <td class="fw-bold text-muted">#{{ $p->id }}</td>
                        <td class="fw-bold text-primary">{{ $p->name }}</td>
                        <td>{{ $p->email }}</td>
                        <td>
                            @if($p->rol)
                                <span class="badge bg-info text-dark">{{ $p->rol->isim }}</span>
                            @else
                                <span class="badge bg-secondary">Rol Atanmamış</span>
                            @endif
                        </td>
                        <td>{{ $p->yas }}</td>
                        <td>
                            {{-- Kişinin o anki çalışma durumuna göre renkli gösterim (Müsait, İşlemde vb.) --}}
                            @if($p->durum == 'Musait') <span class="badge bg-success">Müsait</span>
                            @elseif($p->durum == 'İşlemde') <span class="badge bg-warning text-dark">İşte</span>
                            @else <span class="badge bg-danger">{{ $p->durum }}</span> @endif
                        </td>
                        <td class="text-end">
                            <!-- Silme Formu: Personeli sistemden atmak için POST isteği atar -->
                            <form action="/personel/sil/{{ $p->id }}" method="POST" onsubmit="return confirm('⚠️ {{ $p->name }} isimli personeli silmek istediğinize emin misiniz? Bu işlem geri alınamaz.');">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger fw-bold">🗑️ Sil</button>
                            </form>
                        </td>
                    </tr>
                    {{-- Eğer veritabanında hiç personel yoksa "Sistemde henüz kayıtlı saha personeli bulunmuyor" basılır --}}
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted p-4">Sistemde henüz kayıtlı saha personeli bulunmuyor.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- YENİ PERSONEL EKLEME MODALI (AÇILIR PENCERE) -->
{{-- Yukarıdaki "Yeni Personel Ekle" butonuna basıldığında sayfa yenilenmeden açılan küçük form penceresidir. --}}
<div class="modal fade" id="personelEkleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold">➕ Yeni Personel Kaydı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            {{-- Form POST isteğiyle /personel/ekle (PersonelController@ekle) rotasına gider --}}
            <form action="/personel/ekle" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">İsim Soyisim</label>
                        <input type="text" name="isim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">E-Posta Adresi (Giriş için)</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Şifre (Geçici)</label>
                        <input type="password" name="sifre" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Rolü</label>
                            <select name="rol_id" class="form-control" required>
                                <option value="">-- Rol Seçin --</option>
                                @foreach($roller as $rol)
                                    <option value="{{ $rol->id }}">{{ $rol->isim }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Yaş</label>
                            <input type="number" name="yas" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-success fw-bold">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection