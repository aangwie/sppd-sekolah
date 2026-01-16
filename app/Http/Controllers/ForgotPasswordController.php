<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    // 1. Tampilkan Form Input Email
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. Proses Kirim Link ke Email
    // app/Http/Controllers/ForgotPasswordController.php

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $token = Str::random(64);

        // PERBAIKAN: Gunakan updateOrInsert
        // Artinya: Cari data berdasarkan email. 
        // Jika ketemu -> Update token & jamnya.
        // Jika tidak ketemu -> Buat baru.
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email], // Kondisi pencarian (WHERE)
            [
                'token' => $token,
                'created_at' => Carbon::now()
            ] // Data yang disimpan/diupdate
        );

        try {
            Mail::send('auth.email_reset', ['token' => $token], function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Reset Password Aplikasi SPPD');
            });

            return back()->with('success', 'Link reset password telah dikirim ke email Anda!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email. Pastikan konfigurasi SMTP benar. Error: ' . $e->getMessage());
        }
    }

    // 3. Tampilkan Form Ganti Password (setelah klik link email)
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // 4. Proses Simpan Password Baru
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        // Cek Validitas Token di Database
        $checkToken = DB::table('password_reset_tokens')
            ->where([
                'email' => $request->email,
                'token' => $request->token
            ])->first();

        if (!$checkToken) {
            return back()->withInput()->with('error', 'Token tidak valid atau sudah kadaluarsa.');
        }

        // Update Password User
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus Token agar tidak bisa dipakai lagi
        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

        return redirect()->route('login')->with('success', 'Password berhasil diubah! Silakan login.');
    }
}
