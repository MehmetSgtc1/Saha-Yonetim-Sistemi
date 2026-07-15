<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tablo adını 'cihazlar' olarak biz belirliyoruz
        Schema::create('cihazlar', function (Blueprint $table) {
            $table->id();
            $table->string('isim'); // Örn: "Cisco Yönlendirici", "Fiber Test Cihazı"
            $table->string('seri_no')->unique(); // Her cihazın eşsiz bir seri numarası (Barkodu) olmalı
            $table->string('durum')->default('Aktif'); // Aktif, Bakımda, Arızalı
            
            // BÖLGEYE BAĞLANTI PİNİ (Foreign Key) - 'bolgeler' tablosuna lehimliyoruz
            $table->foreignId('bolge_id')->constrained('bolgeler'); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cihazs');
    }
};
