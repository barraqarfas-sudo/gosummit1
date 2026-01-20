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
        Schema::table('gunungs', function (Blueprint $table) {
            // Menambahkan kolom 'gambar' setelah kolom 'lokasi'
            // Dibuat nullable() agar data lama yang belum punya gambar tidak error
            $table->string('gambar')->nullable()->after('lokasi');
        });
    }

    public function down(): void
    {
        Schema::table('gunungs', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};
