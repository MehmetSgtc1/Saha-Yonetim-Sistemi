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
        Schema::create('cihaz_loglari', function (Blueprint $table) {
            $table->id();
            
            // 1. Hangi cihazda işlem yapıldı? (cihazlar çipine bağlantı)
            // onDelete('cascade'): Eğer cihaz tamamen silinirse, onun geçmiş loglarını da otomatik sil.
            $table->foreignId('cihaz_id')->constrained('cihazlar')->onDelete('cascade');
            
            // 2. Bu işlemi hangi mühendis (kullanıcı) yaptı? (users çipine bağlantı)
            $table->foreignId('user_id')->constrained('users');
            
            // 3. Durum değişikliği verileri
            $table->string('eski_durum');
            $table->string('yeni_durum');
            
            $table->timestamps(); // created_at sütunu işlemin NE ZAMAN yapıldığını otomatik tutar
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cihaz_logs');
    }
};
