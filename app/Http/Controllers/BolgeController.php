<?php

namespace App\Http\Controllers;

use App\Models\Bolge;
use Illuminate\Support\Facades\Http;

class BolgeController extends Controller
{
    public function bolgeleriGuncelle() 
    {
        // 1. Tüm bölgeleri veritabanından çek
        $bolgeler = Bolge::all();

        foreach($bolgeler as $bolge) {
            // 2. OpenStreetMap API'sine bölge ismini gönderip koordinat iste
            // 'urlencode' Türkçe karakter sorununu çözer (Örn: Şişli -> %C5%9Ei%C5%9Fli)
            $url = "https://nominatim.openstreetmap.org/search?q=" . urlencode($bolge->isim) . "&format=json&limit=1";
            
            $response = Http::withHeaders([
                'User-Agent' => 'StajSistemi/1.0' // API kuralları gereği kimlik belirtmeliyiz
            ])->get($url);

            $data = $response->json();

            // 3. Eğer API cevap verirse veritabanını güncelle
            if(!empty($data)) {
                $bolge->update([
                    'lat' => $data[0]['lat'],
                    'lng' => $data[0]['lon']
                ]);
            }
        }

        return "Koordinatlar başarıyla güncellendi!";
    }
    public function haritaGoster()
    {
            // Bölgeleri ve sorumlularını (cihazlar üzerinden) çekiyoruz
            $bolgeler = Bolge::all(); 
        return view('harita', compact('bolgeler'));
    }
    
}