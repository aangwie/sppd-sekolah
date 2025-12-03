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
        Schema::create('pegawais', function (Blueprint $table) {
            $table->id();

            // Kolom Penting
            $table->string('npsn_sekolah'); // Penanda pegawai ini milik sekolah mana
            $table->string('nama_pegawai');
            $table->string('nip')->nullable(); // Boleh kosong (nullable) untuk Non-ASN
            $table->string('pangkat_golongan'); // Berisi string pangkat atau tanda (-)

            $table->timestamps(); // created_at & updated_at
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
