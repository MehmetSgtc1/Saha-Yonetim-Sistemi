@extends('layout')
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

@section('icerik')
<div class="row">
    <div class="col-md-4">
        <div class="card p-4">
            <h4 class="mb-3">Yeni Personel Tanımla</h4>
            <form action="/personel-ekle" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Ad Soyad</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">E-posta (Kullanıcı Adı)</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Giriş Şifresi Belirle</label>
                    <input type="text" name="password" class="form-control" placeholder="Örn: 123456" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Görevi / Rolü</label>
                    <select name="rol" class="form-select">
                        <option value="Muhendis">Mühendis</option>
                        <option value="Teknisyen">Teknisyen</option>
                        <option value="Admin">Yönetici (Admin)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Hesabı Oluştur</button>
            </form>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-4">
            <h4 class="mb-3">Aktif Saha Ekibi</h4>
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr><th>Personel Adı</th><th>Rolü</th><th>Saha Durumu</th></tr>
                </thead>
                <tbody>
                    @foreach($personeller as $p)
                    <tr>
                        <td>{{ $p->name }}<br><small class="text-muted">{{ $p->email }}</small></td>
                        <td><span class="badge bg-secondary">{{ $p->rol }}</span></td>
                        <td>
                            @if($p->durum == 'Musait') <span class="badge bg-success">Müsait</span>
                            @else <span class="badge bg-danger">Görevde</span> @endif
                        </td>
                        <td>
                            @if($p->rol != 'Admin')
                                <a href="/personel-sil/{{ $p->id }}" class="btn btn-sm btn-danger" onclick="return confirm('Bu personeli silmek istediğinize emin misiniz?')">Sil</a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection