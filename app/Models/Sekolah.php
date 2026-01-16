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
}
