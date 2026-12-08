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
        Schema::create('pembayaran', function (Blueprint $table) {
    $table->id('id_pembayaran');
    $table->foreignId('id_reservasi')->constrained('reservasi', 'id_reservasi')->cascadeOnDelete();
    $table->string('order_id_midtrans', 100)->unique();
    $table->decimal('jumlah_bayar', 12, 2);
    $table->string('metode_pembayaran', 50)->nullable();
    $table->enum('status_bayar', ['pending', 'settlement', 'expire', 'cancel'])->default('pending');
    $table->dateTime('waktu_transaksi')->nullable();
    $table->dateTime('expired_at');
    $table->string('snap_token', 255)->nullable();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
