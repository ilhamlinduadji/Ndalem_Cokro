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
        Schema::create('log_midtrans', function (Blueprint $table) {
    $table->id('id_log');
    $table->foreignId('id_pembayaran')->constrained('pembayaran', 'id_pembayaran')->cascadeOnDelete();
    $table->string('transaction_id_midtrans', 100)->nullable();
    $table->string('status_notifikasi', 50);
    $table->json('payload_response');
    $table->dateTime('waktu_diterima')->useCurrent();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_midtrans');
    }
};
