<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Pemda;

class PemdaSeeder extends Seeder
{
    public function run(): void
    {
        Pemda::create([
            'nama_pemda' => 'PEMERINTAH KABUPATEN CONTOH',
            'alamat_pemda' => 'Jl. Raya Pemerintahan No. 1, Kota Contoh',
            'logo' => null,
        ]);
    }
}
