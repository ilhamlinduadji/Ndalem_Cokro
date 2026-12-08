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
        Schema::create('diskon', function (Blueprint $table) {
    $table->id('id_diskon');
    $table->foreignId('id_admin')->constrained('admin', 'id_admin');
    $table->string('kode_diskon', 50)->unique()->nullable();
    $table->string('nama_diskon', 100);
    $table->enum('tipe_diskon', ['Persen', 'Nominal']);
    $table->decimal('nilai_potongan', 12, 2);
    $table->boolean('status_aktif')->default(true);
    $table->date('tanggal_mulai');
    $table->date('tanggal_selesai');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diskon');
    }
};
