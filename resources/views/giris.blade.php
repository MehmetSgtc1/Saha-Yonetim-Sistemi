@extends('layout')

@section('icerik')
    <h2>Yönetim Paneli Girişi</h2>
    
    @if($errors->any())
        <div style="color: red; margin-bottom: 15px;">{{ $errors->first() }}</div>
    @endif

    <form action="/giris-yap" method="POST">
        @csrf
        
        <label>E-Posta Adresi:</label><br>
        <input type="email" name="email" required><br><br>
        
        <label>Şifre:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Sisteme Giriş Yap</button>
    </form>
@endsection