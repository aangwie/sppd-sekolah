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
        Schema::create('sppd_pegawai', function (Blueprint $table) {
            $table->id();
            // Hubungkan ke tabel SPPD
            $table->foreignId('sppd_id')->constrained('sppds')->onDelete('cascade');
            // Hubungkan ke tabel Pegawai
            $table->foreignId('pegawai_id')->constrained('pegawais')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_pegawai');
    }
};
