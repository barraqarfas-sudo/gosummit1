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
        Schema::create('hargas', function (Blueprint $table) {
            $table->id('id_harga');
            // Foreign Key ke tabel jalur
            $table->foreignId('jalur_id')->constrained('jalurs', 'id_jalur')->onDelete('cascade');
            $table->enum('jenis_hari', ['weekday', 'weekend']);
            $table->decimal('hargas', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hargas');
    }
};
