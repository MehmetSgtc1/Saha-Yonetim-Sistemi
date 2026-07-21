<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PersonelController extends Controller
{
    // 1. Personelleri Listele
    public function index()
    {
        // Sadece saha ekibini (Mühendis ve Teknisyenleri) listeliyoruz. Adminleri gizledik.
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->orderBy('created_at', 'desc')->get();
        return view('personel', compact('personeller'));
    }

    // 2. Yeni Personel Ekle
    public function ekle(Request $request)
    {
        // Gelen verilerle yeni bir User (Kullanıcı) oluştur
        $personel = new User();
        $personel->name = $request->isim;
        $personel->email = $request->email;
        $personel->password = Hash::make($request->sifre); // Şifreyi güvenli hale getiriyoruz (Hash)
        $personel->rol = $request->rol;
        $personel->yas = $request->yas;
        $personel->durum = 'Musait'; // Yeni başlayan kişi varsayılan olarak Müsait olur
        $personel->save();

        return redirect()->back()->with('basari', $personel->name . ' isimli personel sisteme başarıyla eklendi.');
    }

    // 3. Personel Sil
    public function sil($id)
    {
        $personel = User::findOrFail($id);
        $isim = $personel->name;
        
        $personel->delete();

        return redirect()->back()->with('basari', $isim . ' isimli personel sistemden silindi.');
    }
}