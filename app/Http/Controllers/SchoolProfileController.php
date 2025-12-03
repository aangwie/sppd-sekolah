<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Sekolah;
use App\Models\User; // Pastikan Model User di-import

class SchoolProfileController extends Controller
{
    public function index()
    {
        // Kita ambil user menggunakan Model eksplisit agar aman
        $user = User::findOrFail(Auth::id());
        
        // Ambil data sekolah
        $sekolah = Sekolah::where('npsn', $user->npsn)->firstOrFail();

        return view('sekolah.pengaturan', compact('user', 'sekolah'));
    }

    public function update(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'alamat_sekolah' => 'required|string',
            // Validasi email unik kecuali untuk user ini sendiri
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed', 
        ]);

        // 2. Ambil User & Sekolah secara eksplisit (SOLUSI ERROR DISINI)
        // Kita cari ulang User berdasarkan ID-nya agar sistem yakin ini adalah Model Eloquent
        $user = User::findOrFail(Auth::id());
        
        // Kita pastikan menggunakan first() agar dapat 1 objek model, bukan collection
        $sekolah = Sekolah::where('npsn', $user->npsn)->firstOrFail();

        // 3. Proses Update dengan Transaksi Database
        DB::transaction(function () use ($request, $user, $sekolah) {
            
            // A. Update Data Sekolah
            $sekolah->update([
                'nama_sekolah' => $request->nama_sekolah,
                'alamat_sekolah' => $request->alamat_sekolah,
                'email_sekolah' => $request->email,
            ]);

            // B. Siapkan Data User
            $userData = [
                'email' => $request->email,
                'name' => 'Admin ' . $request->nama_sekolah 
            ];

            // Cek apakah password diisi?
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            // C. Update Data User
            // Karena $user didapat dari User::findOrFail(), fungsi update() pasti tersedia
            $user->update($userData);
        });

        return redirect()->back()->with('success', 'Profil sekolah dan akun login berhasil diperbarui!');
    }
}