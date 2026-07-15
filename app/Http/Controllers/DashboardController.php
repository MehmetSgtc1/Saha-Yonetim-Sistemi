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
    public function harita() {
        // Tüm müdürlükleri/bölgeleri çekiyoruz
        $bolgeler = \App\Models\Bolge::all();
        
        // Sadece sahada olan ve konumu (lat/lng) belli olan personelleri çekiyoruz
        $personeller = \App\Models\User::whereIn('rol', ['Muhendis', 'Teknisyen'])
                                       ->whereNotNull('lat')
                                       ->get();
                                       
        return view('harita', compact('bolgeler', 'personeller'));
    }
}