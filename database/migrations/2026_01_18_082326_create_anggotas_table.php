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
        Schema::create('anggotas', function (Blueprint $table) {
            $table->id('id_anggota');
            $table->foreignId('pemesanan_id')->constrained('pemesanans', 'id_pemesanan')->onDelete('cascade'); // FK
            $table->string('nama');
            $table->string('nik_paspor');
            $table->date('tgl_lahir');
            $table->string('kontak_darurat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
