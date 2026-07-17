<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Malzeme;
use App\Models\ArizaTalebi;

class DashboardController extends Controller {
    public function index() {
        $toplamPersonel = User::count();
        $personeller = User::all();
        $malzemeler = Malzeme::all();
        
        $isGecmisi = ArizaTalebi::with(['user', 'malzemeler', 'cihaz'])
                                ->where('durum', 'Tamamlandı')
                                ->orderBy('is_bitis_saati', 'desc')
                                ->get();

        return view('admin_dashboard', compact('toplamPersonel', 'personeller', 'malzemeler', 'isGecmisi'));
    }
    // app/Http/Controllers/DashboardController.php

public function harita() {
    $bolgeler = \App\Models\Bolge::all();
    $personeller = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])->get();
    
    // Hatanın sebebi burasıydı, $arizalar tanımlı değildi.
    $arizalar = \App\Models\ArizaTalebi::with('bolge')->where('durum', '!=', 'Tamamlandı')->get();

    return view('harita', compact('bolgeler', 'personeller', 'arizalar'));
}
}