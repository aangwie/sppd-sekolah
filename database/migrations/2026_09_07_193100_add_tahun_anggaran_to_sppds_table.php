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
        Schema::table('sppds', function (Blueprint $table) {
            $table->integer('tahun_anggaran')->nullable()->after('nomor_surat');
        });

        // Isi tahun_anggaran untuk SPPD yang sudah ada dari tanggal_surat atau tahun berjalan
        $sppds = DB::table('sppds')->get();
        foreach ($sppds as $sppd) {
            $tahun = !empty($sppd->tanggal_surat)
                ? (int) date('Y', strtotime($sppd->tanggal_surat))
                : (int) date('Y');

            DB::table('sppds')->where('id', $sppd->id)->update([
                'tahun_anggaran' => $tahun,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sppds', function (Blueprint $table) {
            $table->dropColumn('tahun_anggaran');
        });
    }
};
