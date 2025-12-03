<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            // Hapus kolom lama jika ada
            $table->dropColumn('pangkat_golongan');

            // Tambah kolom relasi baru
            // Kita gunakan unsignedBigInteger agar sesuai format ID Laravel
            $table->foreignId('golongan_id')->nullable()->constrained('golongans')->onDelete('set null');
            $table->foreignId('jabatan_id')->nullable()->constrained('jabatans')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('pegawais', function (Blueprint $table) {
            $table->dropForeign(['golongan_id']);
            $table->dropForeign(['jabatan_id']);
            $table->dropColumn(['golongan_id', 'jabatan_id']);
            $table->string('pangkat_golongan'); // Kembalikan kolom lama
        });
    }
};
