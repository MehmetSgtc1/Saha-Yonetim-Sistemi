<?php
namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PersonelController extends Controller
{
    /**
     * 1. PERSONELLERİ LİSTELE (GET)
     * Sahada görev alacak tüm mühendis ve teknisyenleri veritabanından çekip
     * 'personel' isimli görünüm sayfasına liste halinde yollar.
     */
    public function index()
    {
        // Sadece saha ekibini (Mühendis ve Teknisyenleri) listeliyoruz. 
        // orderBy('created_at', 'desc') ile en son eklenen personeli en üstte gösteririz.
        $personeller = User::whereIn('rol', ['Muhendis', 'Teknisyen'])->orderBy('created_at', 'desc')->get();
        return view('personel', compact('personeller'));
    }

    /**
     * 2. YENİ PERSONEL EKLE (POST)
     * Adminin girdiği form verilerini alır, şifreyi güvenli hale getirir
     * ve yeni bir personeli (User) sisteme kaydeder.
     */
    public function ekle(Request $request)
    {
        // Gelen verilerle yeni bir User (Kullanıcı) kaydı (nesnesi) oluştur
        $personel = new User();
        $personel->name = $request->isim;
        $personel->email = $request->email;
        
        // Hash::make() -> Düz metin olarak girilen şifreyi geri döndürülemez bir algoritmaya çevirir (Güvenlik)
        $personel->password = Hash::make($request->sifre); 
        $personel->rol = $request->rol;
        $personel->yas = $request->yas;
        
        // Yeni işe giren/kaydedilen kişi henüz bir görevde olamayacağı için varsayılan olarak 'Musait' yapılır.
        $personel->durum = 'Musait'; 
        
        // Veritabanına kaydet
        $personel->save();

        return redirect()->back()->with('basari', $personel->name . ' isimli personel sisteme başarıyla eklendi.');
    }

    /**
     * 3. PERSONEL SİL (GET veya POST / rotaya göre değişir)
     * Gelen ID'ye ait personeli veritabanından bulur ve kalıcı olarak siler.
     */
    public function sil($id)
    {
        // Gelen ID'ye sahip kullanıcıyı bul, bulamazsa 404 hatası ver (findOrFail)
        $personel = User::findOrFail($id);
        
        // Silmeden önce mesajda kullanmak için ismini bir değişkende tut
        $isim = $personel->name;
        
        // Personeli veritabanından tamamen sil
        $personel->delete();

        return redirect()->back()->with('basari', $isim . ' isimli personel sistemden başarıyla silindi.');
    }
}