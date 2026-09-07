<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'npsn',
        'nama_sekolah',
        'alamat_sekolah',
        'email_sekolah',
        'kode_surat',   // Baru
        'kode_lembaga', // Baru
        'dasar_hukum',  // Dasar hukum sekolah
    ];

    protected $casts = [
        'dasar_hukum' => 'array',
    ];

    public function dasarHukums()
    {
        return $this->hasMany(DasarHukum::class, 'npsn', 'npsn');
    }

    public function getDasarHukumByTahun($tahun)
    {
        return $this->dasarHukums()->where('tahun_anggaran', $tahun)->first();
    }
}
