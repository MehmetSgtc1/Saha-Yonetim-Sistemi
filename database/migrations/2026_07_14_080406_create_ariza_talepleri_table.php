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
    Schema::create('ariza_talepleri', function (Blueprint $table) {
    $table->id();
    $table->foreignId('cihaz_id')->constrained('cihazlar'); // Hangi cihaz bozuldu?
    $table->foreignId('user_id')->constrained('users');    // Kim çözdü?
    $table->text('sorun_tanimi');
    $table->text('cozum_notu');
    $table->string('baslangic_foto');
    $table->string('bitis_foto');
    $table->integer('tahmini_sure'); // Dakika cinsinden
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
