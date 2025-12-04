<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Sekolah;
use App\Models\Pemda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class AuthController extends Controller
{


    // Tampilkan Form Register Sekolah
    public function showRegister()
    {
        return view('auth.register');
    }

    // PROSES PENTING: Register Sekolah + User Admin
    public function register(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'npsn' => 'required|unique:sekolahs,npsn|numeric',
            'nama_sekolah' => 'required',
            'alamat_sekolah' => 'required',
            'name' => 'required', // Nama Admin
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // 2. Gunakan Database Transaction
        // Agar jika salah satu gagal, keduanya batal disimpan (data aman)
        DB::transaction(function () use ($request) {
            // A. Simpan Data Sekolah
            Sekolah::create([
                'npsn' => $request->npsn,
                'nama_sekolah' => $request->nama_sekolah,
                'alamat_sekolah' => $request->alamat_sekolah,
                'email_sekolah' => $request->email, // Asumsi email sekolah sama dengan login
            ]);

            // B. Simpan Data User (Admin Sekolah)
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin_sekolah', // Otomatis jadi admin sekolah
                'npsn' => $request->npsn, // Relasi ke sekolah di atas
            ]);
        });

        // 3. Redirect ke login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Registrasi Sekolah Berhasil! Silakan Login.');
    }

    public function showLogin()
    {
         $pemda = Pemda::first();

        return view('auth.login', compact('pemda'));
    }

    public function login(Request $request)
    {
        // 1. Validasi Input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 2. Cek apakah user mencentang "Ingat Saya"
        $remember = $request->has('remember');

        // 3. Percobaan Login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Redirect ke dashboard
            return redirect()->intended('dashboard');
        }

        // 4. Jika Gagal
        return back()->withErrors([
            'email' => 'Kombinasi email dan password tidak ditemukan.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
