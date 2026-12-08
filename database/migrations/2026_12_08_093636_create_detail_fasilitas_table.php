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
        Schema::create('detail_fasilitas', function (Blueprint $table) {
    $table->id('id_detail_fasilitas');
    $table->foreignId('id_rumah')->constrained('rumah', 'id_rumah')->cascadeOnDelete();
    $table->foreignId('id_fasilitas')->constrained('fasilitas', 'id_fasilitas')->cascadeOnDelete();
    $table->unique(['id_rumah', 'id_fasilitas']); // Cegah duplikasi fasilitas pada rumah yang sama
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_fasilitas');
    }
};
