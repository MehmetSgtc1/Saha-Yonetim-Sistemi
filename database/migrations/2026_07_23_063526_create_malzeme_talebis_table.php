<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('malzeme_talepleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Talep eden personel
            $table->string('malzeme_adi'); // İstenen malzemenin adı (Yeni de olabilir, var olan da)
            $table->integer('adet');
            $table->text('aciklama')->nullable(); // Talep nedeni
            $table->enum('durum', ['Bekliyor', 'Onaylandı', 'Reddedildi'])->default('Bekliyor');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('malzeme_talebis');
    }
};
