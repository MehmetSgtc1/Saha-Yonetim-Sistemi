<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roller', function (Blueprint $table) {
            $table->id();
            $table->string('isim')->unique(); // Örn: "Yönetici", "Envanterci"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roller');
    }
};