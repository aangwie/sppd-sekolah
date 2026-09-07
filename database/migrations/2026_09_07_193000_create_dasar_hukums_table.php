<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dasar_hukums', function (Blueprint $table) {
            $table->id();
            $table->string('npsn')->index();
            $table->integer('tahun_anggaran')->index();
            $table->json('dasar_hukum')->nullable();
            $table->timestamps();

            $table->unique(['npsn', 'tahun_anggaran']);
        });

        // Migrasi data dasar hukum lama dari tabel sekolahs ke tahun berjalan (2026)
        $currentYear = (int) date('Y');
        $sekolahs = DB::table('sekolahs')->get();
        foreach ($sekolahs as $sekolah) {
            if (!empty($sekolah->dasar_hukum)) {
                DB::table('dasar_hukums')->insert([
                    'npsn' => $sekolah->npsn,
                    'tahun_anggaran' => $currentYear,
                    'dasar_hukum' => $sekolah->dasar_hukum,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dasar_hukums');
    }
};
