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
        // Tablo adını 'bolgeler' olarak biz belirliyoruz
        Schema::create('bolgeler', function (Blueprint $table) {
            $table->id();
            $table->string('isim'); // Örn: "Marmara Bölge Müdürlüğü" veya "Şişli Santrali"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bolges');
    }
};
