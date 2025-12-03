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
        Schema::table('sekolahs', function (Blueprint $table) {
            // Menambahkan kolom kode surat dan kode lembaga
            $table->string('kode_surat')->nullable()->after('email_sekolah');
            $table->string('kode_lembaga')->nullable()->after('kode_surat');
        });
    }

    public function down(): void
    {
        Schema::table('sekolahs', function (Blueprint $table) {
            $table->dropColumn(['kode_surat', 'kode_lembaga']);
        });
    }
};
