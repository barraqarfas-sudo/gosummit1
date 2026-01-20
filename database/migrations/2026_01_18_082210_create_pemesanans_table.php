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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id('id_pemesanan');
            $table->foreignId('user_id')->constrained('users', 'id_users')->onDelete('cascade'); // FK (Pemesan)
            $table->foreignId('jalur_id')->constrained('jalurs', 'id_jalur'); // FK
            $table->date('tanggal_mulai');
            $table->integer('lama_pendakian');
            $table->decimal('total_biaya', 10, 2);
            $table->enum('status', ['menunggu pembayaran', 'terbayar', 'dibatalkan'])->default('menunggu pembayaran');
            $table->string('bukti_pembayaran')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
