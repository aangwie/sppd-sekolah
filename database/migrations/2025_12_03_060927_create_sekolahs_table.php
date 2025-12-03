<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // database/migrations/....create_sekolahs_table.php
    public function up(): void
    {
        Schema::create('sekolahs', function (Blueprint $table) {
            $table->id();
            $table->string('npsn')->unique(); // KODE UNIK (Primary key logis)
            $table->string('nama_sekolah');
            $table->text('alamat_sekolah');
            $table->string('email_sekolah')->nullable(); // Email instansi (bisa beda dengan email login)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sekolahs');
    }
};
