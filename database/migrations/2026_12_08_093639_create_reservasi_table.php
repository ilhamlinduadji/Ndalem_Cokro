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
        Schema::create('reservasi', function (Blueprint $table) {
    $table->id('id_reservasi');
    $table->foreignId('id_penyewa')->constrained('penyewa', 'id_penyewa');
    $table->foreignId('id_rumah')->constrained('rumah', 'id_rumah');
    $table->foreignId('id_diskon')->nullable()->constrained('diskon', 'id_diskon')->nullOnDelete();
    $table->foreignId('id_admin')->nullable()->constrained('admin', 'id_admin')->nullOnDelete();
    $table->string('kode_booking', 50)->unique();
    $table->date('tanggal_ci');
    $table->date('tanggal_co');
    $table->integer('jumlah_tamu');
    $table->decimal('total_bayar', 12, 2);
    $table->decimal('harga_per_malam_snapshot', 12, 2);
    $table->decimal('nominal_diskon_snapshot', 12, 2)->default(0);
    $table->enum('status_reservasi', ['Pending', 'Lunas', 'Batal'])->default('Pending');
    $table->timestamp('created_at')->useCurrent();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
