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
        Schema::table('cihazlar', function (Blueprint $table) {
            // nullable() -> Cihazın fotoğrafı olmak zorunda değil, boş da geçilebilir
            $table->string('fotograf')->nullable()->after('durum');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cihazlar', function (Blueprint $table) {
            //
        });
    }
};
