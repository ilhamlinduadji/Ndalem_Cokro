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
        Schema::create('penyewa', function (Blueprint $table) {
    $table->id('id_penyewa');
    $table->string('nama', 100);
    $table->string('email', 100)->unique();
    $table->string('no_hp', 20)->nullable();
    $table->text('alamat')->nullable();
    $table->string('google_id', 255)->unique();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyewa');
    }
};
