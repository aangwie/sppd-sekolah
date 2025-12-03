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
        Schema::create('sppds', function (Blueprint $table) {
            $table->id();
            $table->string('npsn_sekolah'); // Relasi ke Sekolah

            // 1. Identitas Surat
            $table->string('nomor_surat');
            $table->date('tanggal_surat');
            $table->string('tempat_terbit'); // Tempat surat dibuat
            $table->string('pejabat_penerbit'); // Misal: Kepala Sekolah

            // 2. Personil (Pegawai)
            $table->foreignId('pegawai_id')->constrained('pegawais')->onDelete('cascade');

            // 3. Detail Tugas
            $table->text('maksud_tujuan');
            $table->text('dasar_surat'); // Dasar Pembuatan
            $table->string('instansi_tujuan')->nullable(); // Instansi Pegawai/Tujuan
            $table->string('kode_rekening')->nullable();
            $table->text('keterangan')->nullable();

            // 4. Detail Perjalanan
            $table->string('asal_keberangkatan');
            $table->string('tempat_tujuan');
            $table->string('jenis_kendaraan'); // Darat/Laut/Udara/Dinas

            // 5. Waktu
            $table->integer('lama_hari'); // Angka (hari)
            $table->date('tanggal_berangkat');
            $table->date('tanggal_kembali');
            // Tambahan spesifik
            $table->string('hari_pelaksanaan')->nullable(); // Senin - Rabu
            $table->string('waktu_pelaksanaan')->nullable(); // 08:00 - Selesai

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppds');
    }
};
