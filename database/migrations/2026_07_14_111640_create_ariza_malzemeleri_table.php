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
    Schema::create('ariza_malzemeleri', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ariza_id')->constrained('ariza_talepleri')->onDelete('cascade');
        $table->foreignId('malzeme_id')->constrained('malzemeler')->onDelete('cascade');
        $table->integer('miktar');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ariza_malzemeleri');
    }
};
