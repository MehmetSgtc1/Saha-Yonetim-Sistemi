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
            $table->string('il')->nullable();
            $table->string('ilce')->nullable();
            $table->string('nokta_tipi')->nullable();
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
