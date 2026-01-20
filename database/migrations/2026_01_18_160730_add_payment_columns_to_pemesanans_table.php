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
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->string('metode_pembayaran')->default('tunai')->after('total_biaya'); // 'tunai' atau 'transfer'
            $table->string('kode_unik')->nullable()->after('metode_pembayaran'); // Kode tiket
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn(['metode_pembayaran', 'kode_unik']);
        });
    }
};
