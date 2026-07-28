<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('izinler', function (Blueprint $table) {
            $table->id();
            $table->string('kod')->unique();
            $table->string('aciklama');
            $table->string('grup')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('izinler');
    }
};