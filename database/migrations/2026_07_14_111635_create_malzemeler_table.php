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
    Schema::create('malzemeler', function (Blueprint $table) {
        $table->id();
        $table->string('isim');
        $table->integer('stok_miktari')->default(0);
        $table->string('birim')->default('Adet');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('malzemeler');
    }
};
