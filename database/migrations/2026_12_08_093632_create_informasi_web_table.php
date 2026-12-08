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
        Schema::create('informasi_web', function (Blueprint $table) {
    $table->id('id_informasi');
    $table->foreignId('id_admin')->constrained('admin', 'id_admin');
    $table->string('kode_halaman', 50)->unique();
    $table->string('judul_halaman', 100);
    $table->text('konten_halaman');
    $table->string('gambar', 255)->nullable();
    $table->dateTime('waktu_perubahan')->useCurrent()->useCurrentOnUpdate();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('informasi_web');
    }
};
