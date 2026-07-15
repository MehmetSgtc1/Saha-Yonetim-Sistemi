<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::table('ariza_talepleri', function (Blueprint $table) {
        $table->timestamp('is_baslangic_saati')->nullable()->after('tahmini_sure');
        $table->timestamp('is_bitis_saati')->nullable()->after('is_baslangic_saati');
        $table->integer('ekip_sayisi')->default(1)->after('is_bitis_saati');
        $table->text('ekip_uyeleri')->nullable()->after('ekip_sayisi');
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
