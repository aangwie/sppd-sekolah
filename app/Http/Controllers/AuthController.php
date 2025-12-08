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
        // 1. Validasi Input yang Lebih Ketat
        $request->validate([
            // Cek NPSN di tabel users dan sekolahs agar tidak duplikat
            'npsn' => 'required|numeric|digits:8|unique:users,npsn|unique:sekolahs,npsn',
            'nama_sekolah' => 'required|string|max:255',
            'alamat_sekolah' => 'required|string',
            'name' => 'required|string|max:255', // Nama Admin
            // Cek Email di tabel users
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ], [
            // Pesan Error Kustom (Bahasa Indonesia)
            'npsn.required' => 'NPSN wajib diisi.',
            'npsn.numeric' => 'NPSN harus berupa angka.',
            'npsn.digits' => 'NPSN harus berjumlah 8 digit.',
            'npsn.unique' => 'NPSN ini sudah terdaftar. Silakan login.',
            'nama_sekolah.required' => 'Nama Sekolah wajib diisi.',
            'alamat_sekolah.required' => 'Alamat Sekolah wajib diisi.',
            'name.required' => 'Nama Admin wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar. Gunakan email lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // 2. Gunakan Database Transaction
        try {
            DB::transaction(function () use ($request) {
                // A. Simpan Data Sekolah
                Sekolah::create([
                    'npsn' => $request->npsn,
                    'nama_sekolah' => $request->nama_sekolah,
                    'alamat_sekolah' => $request->alamat_sekolah,
                    'email_sekolah' => $request->email,
                ]);

                // B. Simpan Data User (Admin Sekolah)
                User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'admin_sekolah',
                    'npsn' => $request->npsn, // Relasi penting untuk login via NPSN
                ]);
            });

            // 3. Redirect ke login dengan pesan sukses
            return redirect()->route('login')->with('success', 'Registrasi Sekolah Berhasil! Silakan Login.');

        } catch (\Exception $e) {
            // Jika ada error database lain yang tidak tertangkap validasi
            return back()->withErrors(['msg' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'])->withInput();
        }
    }

    // ... method showLogin, login, dan logout biarkan tetap sama seperti sebelumnya ...
    public function showLogin()
    {
        $pemda = Pemda::first();
        return view('auth.login', compact('pemda'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        $login_type = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'npsn';

        $credentials = [
            $login_type => $request->input('login'),
            'password'  => $request->input('password')
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            if (Auth::user()->role == 'superadmin') {
                return redirect()->intended('dashboard');
            } else {
                return redirect()->intended('dashboard');
            }
        }

        return back()->withErrors([
            'login' => 'Email/NPSN atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}