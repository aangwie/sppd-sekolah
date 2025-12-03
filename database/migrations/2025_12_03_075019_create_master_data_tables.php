<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel Master Golongan
        Schema::create('golongans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_golongan'); // Contoh: Pembina (IV/a)
            $table->timestamps();
        });

        // Tabel Master Jabatan
        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jabatan'); // Contoh: Kepala Sekolah, Guru, Staff TU
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('golongans');
        Schema::dropIfExists('jabatans');
    }
};
