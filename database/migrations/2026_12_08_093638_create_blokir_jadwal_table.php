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
        Schema::create('blokir_jadwal', function (Blueprint $table) {
    $table->id('id_blokir');
    $table->foreignId('id_rumah')->constrained('rumah', 'id_rumah')->cascadeOnDelete();
    $table->foreignId('id_admin')->constrained('admin', 'id_admin');
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
    $table->text('alasan_blokir');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blokir_jadwal');
    }
};
