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
    Schema::table('ariza_talepleri', function (Blueprint $table) {
        $table->string('baslangic_foto')->nullable()->after('sorun_tanimi');
        $table->string('bitis_foto')->nullable()->after('baslangic_foto');
        $table->integer('tahmini_sure')->nullable()->after('bitis_foto'); // Dakika cinsinden
        $table->text('kullanilan_malzemeler')->nullable()->after('cozum_notu');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ariza_talepleri', function (Blueprint $table) {
            //
        });
    }
};
