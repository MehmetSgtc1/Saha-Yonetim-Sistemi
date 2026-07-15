<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PersonelController extends Controller
{
    // Personelleri listele
    public function liste() {
        $personeller = User::all();
        return view('personel_liste', compact('personeller'));
    }

    // Yeni personel ekle
    public function ekle(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required|min:6', // YENİ: Şifre zorunlu
            'rol' => 'required',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // YENİ: Adminin girdiği şifreyi şifreleyerek kaydet
            'rol' => $request->rol,
            'durum' => 'Musait'
        ]);

        return redirect('/personel');
    }
    public function sil($id) {
        $personel = User::find($id);
        if($personel && $personel->rol != 'Admin') { // Admin kendini silemesin güvenlik önlemi
            $personel->delete();
        }
        return redirect('/personel');
    }
}