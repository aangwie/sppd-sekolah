<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\Hash;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrator Pusat',
            'email' => 'superadmin@sppd.com',
            'password' => Hash::make('password123'), // Password default
            'role' => 'superadmin',
            'npsn' => null, // Superadmin tidak terikat sekolah
        ]);
    }
}
