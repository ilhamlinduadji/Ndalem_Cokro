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
        Schema::create('rumah', function (Blueprint $table) {
    $table->id('id_rumah');
    $table->foreignId('id_admin')->constrained('admin', 'id_admin');
    $table->string('nama_rumah', 100);
    $table->decimal('harga_per_malam', 12, 2);
    $table->integer('kapasitas_tamu');
    $table->boolean('status_aktif')->default(true);
    $table->string('foto_utama', 255);
    $table->text('deskripsi')->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rumah');
    }
};
