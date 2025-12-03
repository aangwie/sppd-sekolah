<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Golongan;
use App\Models\Jabatan;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data Golongan ASN
        $golongans = [
            'Non-ASN / Honorer (-)',
            'Juru Muda (I/a)', 'Juru Muda Tingkat I (I/b)', 'Juru (I/c)', 'Juru Tingkat I (I/d)',
            'Pengatur Muda (II/a)', 'Pengatur Muda Tingkat I (II/b)', 'Pengatur (II/c)', 'Pengatur Tingkat I (II/d)',
            'Penata Muda (III/a)', 'Penata Muda Tingkat I (III/b)', 'Penata (III/c)', 'Penata Tingkat I (III/d)',
            'Pembina (IV/a)', 'Pembina Tingkat I (IV/b)', 'Pembina Utama Muda (IV/c)', 'Pembina Utama Madya (IV/d)', 'Pembina Utama (IV/e)',
        ];

        foreach ($golongans as $g) {
            Golongan::create(['nama_golongan' => $g]);
        }

        // 2. Data Jabatan Default (Contoh)
        $jabatans = ['Kepala Sekolah', 'Guru Kelas', 'Guru Mata Pelajaran', 'Tenaga Administrasi', 'Operator Sekolah', 'Penjaga Sekolah'];
        
        foreach ($jabatans as $j) {
            Jabatan::create(['nama_jabatan' => $j]);
        }
    }
}