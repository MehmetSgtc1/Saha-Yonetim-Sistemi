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
        $personeller = \App\Models\User::with('rol')->whereNotNull('rol_id')->get();
        $roller = \App\Models\Rol::all();

        return view('personel', compact('personeller', 'roller'));
    }

    /**
     * 2. YENİ PERSONEL EKLE (POST)
     * Adminin girdiği form verilerini alır, şifreyi güvenli hale getirir
     * ve yeni bir personeli (User) sisteme kaydeder.
     */
    public function ekle(Request $request)
    {
        $request->validate([
            'isim' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'sifre' => 'required|min:6',
            'rol_id' => 'required|exists:roller,id',
            'yas' => 'required|integer|min:18',
        ]);

        \App\Models\User::create([
            'name' => $request->isim,
            'email' => $request->email,
            'password' => bcrypt($request->sifre),
            'rol_id' => $request->rol_id,
            'dogum_tarihi' => now()->subYears($request->yas)->format('Y-m-d'),
        ]);

        return redirect()->back()->with('basari',$request->isim. ' İsimli yeni personel başarıyla eklendi.');
    }

    /**
     * 3. PERSONEL SİL (GET veya POST / rotaya göre değişir)
     * Gelen ID'ye ait personeli veritabanından bulur ve kalıcı olarak siler.
     */
    public function sil($id ,Request $request)
    {
        $user = \App\Models\User::find($id);

        if (!$user) {
            return redirect()->back()->with('hata', 'Personel bulunamadı.');
        }

        // withTrashed() ile soft-delete edilmiş (silinmiş görünen) arızaları da say
        $arizaSayisi = \App\Models\ArizaTalebi::withTrashed()->where('user_id', $id)->count();

        if ($arizaSayisi > 0) {
            return redirect()->back()->with('hata', "Bu personelin (silinmiş olanlar dahil) {$arizaSayisi} adet arıza kaydı bulunduğu için silinemez.");
        }

        $user->delete();
        return redirect()->back()->with('basari', $user->name . ' İsimli personel başarıyla silindi.');
    }
}