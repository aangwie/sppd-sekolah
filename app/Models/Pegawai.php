<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (Mass Assignment).
     * Sangat penting agar fungsi Create dan Update di Controller berjalan.
     */
    protected $fillable = [
        'npsn_sekolah',    // Untuk mengaitkan pegawai dengan sekolah tertentu
        'nama_pegawai',
        'nip',
        'jabatan_id',
        'golongan_id',
    ];

    // Relasi ke Golongan
    public function golongan()
    {
        return $this->belongsTo(Golongan::class, 'golongan_id');
    }

    // Relasi ke Jabatan
    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }
}
