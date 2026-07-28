<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;
use App\Models\Izin;

class RolYonetimiController extends Controller
{
    // Ana ekran: tüm rolleri ve tüm izinleri (gruplu) listele
    public function index()
    {
        $roller = Rol::withCount('kullanicilar')->get();
        $izinler = Izin::orderBy('grup')->get()->groupBy('grup');

        return view('rol_yonetimi', compact('roller', 'izinler'));
    }

    // Belirli bir rolün şu an sahip olduğu izinleri JSON olarak döndür (AJAX için)
    public function rolIzinleri($id)
    {
        $rol = Rol::findOrFail($id);
        $sahipOlduklari = $rol->izinler()->pluck('izinler.id');

        return response()->json(['izinler' => $sahipOlduklari]);
    }

    // Yeni rol oluştur
    public function rolEkle(Request $request)
    {
        $request->validate([
            'isim' => 'required|string|max:100|unique:roller,isim',
        ]);

        Rol::create(['isim' => $request->isim]);

        return redirect()->back()->with('basari', 'Yeni rol başarıyla oluşturuldu.');
    }

    // Rolü sil
    public function rolSil($id)
    {
        $rol = Rol::find($id);

        if (!$rol) {
            return redirect()->back()->with('hata', 'Rol bulunamadı.');
        }

        if ($rol->kullanicilar()->count() > 0) {
            return redirect()->back()->with('hata', 'Bu role sahip personel olduğu için rol silinemez. Önce personelin rolünü değiştirin.');
        }

        $rol->delete();

        return redirect()->back()->with('basari', 'Rol silindi.');
    }

    // Bir role ait izinleri güncelle (checkbox listesinden gelen seçim)
    public function izinGuncelle(Request $request, $id)
    {
        $rol = Rol::findOrFail($id);

        // Form'dan "izinler" isimli bir dizi geliyor (seçilen checkbox'ların id'leri)
        $secilenIzinler = $request->input('izinler', []);

        $rol->izinler()->sync($secilenIzinler);

        return redirect()->back()->with('basari', $rol->isim . ' rolünün izinleri güncellendi.');
    }
}