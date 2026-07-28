<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use App\Models\Izin;

class RolIzinSeeder extends Seeder
{
    public function run(): void
    {
        // --- 1. TÜM İZİNLERİ TANIMLA ---
        $izinler = [
            // Dashboard / Genel
            ['kod' => 'admin_dashboard', 'aciklama' => 'Yönetim Paneli Görüntüleme', 'grup' => 'Genel'],
            ['kod' => 'harita_goruntule', 'aciklama' => 'Saha Haritasını Görüntüleme', 'grup' => 'Genel'],


            // Personel Yönetimi
            ['kod' => 'personel_goruntule', 'aciklama' => 'Personel Listesini Görüntüleme', 'grup' => 'Personel Yönetimi'],
            ['kod' => 'personel_ekle', 'aciklama' => 'Personel Ekleme', 'grup' => 'Personel Yönetimi'],
            ['kod' => 'personel_sil', 'aciklama' => 'Personel Silme', 'grup' => 'Personel Yönetimi'],

            // Arıza Yönetimi (Admin tarafı)
            ['kod' => 'ariza_olustur', 'aciklama' => 'Yeni Arıza/Görev Oluşturma', 'grup' => 'Arıza Yönetimi'],
            ['kod' => 'ariza_otomatik_ata', 'aciklama' => 'Akıllı Otomatik Atama Kullanma', 'grup' => 'Arıza Yönetimi'],
            ['kod' => 'ariza_gecmisi', 'aciklama' => 'Arıza Geçmişini Görüntüleme', 'grup' => 'Arıza Yönetimi'],
            ['kod' => 'ariza_sil', 'aciklama' => 'Arıza Kaydı Silme', 'grup' => 'Arıza Yönetimi'],
            ['kod' => 'konum_talep_et', 'aciklama' => 'Personel Konumu Talep Etme', 'grup' => 'Arıza Yönetimi'],

            // Envanter Yönetimi
            ['kod' => 'envanter_goruntule', 'aciklama' => 'Envanteri Görüntüleme', 'grup' => 'Envanter Yönetimi'],
            ['kod' => 'envanter_ekle', 'aciklama' => 'Envantere Malzeme Ekleme', 'grup' => 'Envanter Yönetimi'],
            ['kod' => 'envanter_sil', 'aciklama' => 'Envanterden Malzeme Silme', 'grup' => 'Envanter Yönetimi'],
            ['kod' => 'envanter_stok_artir', 'aciklama' => 'Stok Miktarı Artırma', 'grup' => 'Envanter Yönetimi'],
            ['kod' => 'talep_durum_guncelle', 'aciklama' => 'Malzeme Talebini Onaylama/Reddetme', 'grup' => 'Envanter Yönetimi'],

            // Saha (Mühendis/Teknisyen) İşlemleri
            ['kod' => 'muhendis_paneli', 'aciklama' => 'Saha Görev Panelini Görüntüleme', 'grup' => 'Saha İşlemleri'],
            ['kod' => 'ariza_basla', 'aciklama' => 'Göreve Başlama', 'grup' => 'Saha İşlemleri'],
            ['kod' => 'ariza_tamamla', 'aciklama' => 'Görevi Tamamlama', 'grup' => 'Saha İşlemleri'],
            ['kod' => 'ariza_beklet', 'aciklama' => 'Görevi Beklemeye Alma', 'grup' => 'Saha İşlemleri'],
            ['kod' => 'malzeme_talep', 'aciklama' => 'Malzeme Talep Etme', 'grup' => 'Saha İşlemleri'],

            // Rol ve Yetki Yönetimi (Yönetici bu ekranı görebilmeli mi, sen karar ver)
            ['kod' => 'rol_yonetimi', 'aciklama' => 'Rol ve İzin Yönetimi Ekranı', 'grup' => 'Sistem Yönetimi'],
        ];

        foreach ($izinler as $izin) {
            Izin::firstOrCreate(['kod' => $izin['kod']], $izin);
        }

        // --- 2. TEMEL ROLLERİ OLUŞTUR ---
        $yonetici = Rol::firstOrCreate(['isim' => 'Yönetici']);
        $muhendis = Rol::firstOrCreate(['isim' => 'Mühendis']);
        $teknisyen = Rol::firstOrCreate(['isim' => 'Teknisyen']);
        $envanterci = Rol::firstOrCreate(['isim' => 'Envanterci']);

        // --- 3. YÖNETİCİ ROLÜNE NEREDEYSE TÜM İZİNLERİ VER (süper admin hariç yetkiler) ---
        $yonetici->izinler()->sync(Izin::pluck('id'));

        // --- 4. MÜHENDİS / TEKNİSYEN ROLLERİNE SADECE SAHA İZİNLERİNİ VER ---
        $sahaIzinleri = Izin::whereIn('kod', [
            'harita_goruntule',
            'muhendis_paneli',
            'ariza_basla',
            'ariza_tamamla',
            'ariza_beklet',
            'malzeme_talep',
        ])->pluck('id');

        $muhendis->izinler()->sync($sahaIzinleri);
        $teknisyen->izinler()->sync($sahaIzinleri);

        // --- 5. ENVANTERCİ ROLÜNE SADECE ENVANTER İZİNLERİNİ VER ---
        $envanterIzinleri = Izin::whereIn('kod', [
            'envanter_goruntule',
            'envanter_ekle',
            'envanter_sil',
            'envanter_stok_artir',
            'talep_durum_guncelle',
        ])->pluck('id');

        $envanterci->izinler()->sync($envanterIzinleri);
    }
}