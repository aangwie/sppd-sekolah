<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\User;
use App\Models\Pegawai; // Pastikan model ini ada (meski belum kita isi logicnya)
use App\Models\Sppd;    // Pastikan model ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SekolahController extends Controller
{
    // Tampilkan Daftar Sekolah
    public function index()
    {
        $sekolahs = Sekolah::latest()->get();
        return view('admin.sekolah.index', compact('sekolahs'));
    }

    // Tampilkan Form Edit
    public function edit($id)
    {
        $sekolah = Sekolah::findOrFail($id);
        return view('admin.sekolah.edit', compact('sekolah'));
    }

    // Proses Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sekolah' => 'required',
            'alamat_sekolah' => 'required',
            // NPSN biasanya tidak boleh diedit karena jadi foreign key di tabel lain
        ]);

        $sekolah = Sekolah::findOrFail($id);
        $sekolah->update([
            'nama_sekolah' => $request->nama_sekolah,
            'alamat_sekolah' => $request->alamat_sekolah,
            'email_sekolah' => $request->email_sekolah,
        ]);

        return redirect()->route('sekolah.index')->with('success', 'Data Sekolah berhasil diperbarui.');
    }

    // LOGIKA PENTING: Hapus Sekolah & Data Terkait
    public function destroy($id)
    {
        $sekolah = Sekolah::findOrFail($id);
        $npsn = $sekolah->npsn;

        // Gunakan Transaksi Database agar aman
        DB::transaction(function () use ($sekolah, $npsn) {
            
            // 1. Hapus SPPD (Jika tabel/model sudah ada)
            // Sppd::where('npsn_sekolah', $npsn)->delete();

            // 2. Hapus Pegawai (Jika tabel/model sudah ada)
            // Pegawai::where('npsn_sekolah', $npsn)->delete();

            // 3. Hapus Akun User (Admin Sekolah)
            User::where('npsn', $npsn)->delete();

            // 4. Hapus Sekolah
            $sekolah->delete();
        });

        return redirect()->route('sekolah.index')->with('success', 'Sekolah dan seluruh datanya berhasil dihapus permanen.');
    }

    // Reset Password Admin Sekolah
    public function resetPassword(Request $request, $id)
    {
        $sekolah = Sekolah::findOrFail($id);
        
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ], [
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Find user with this NPSN
        $user = User::where('npsn', $sekolah->npsn)->first();
        
        if (!$user) {
            return redirect()->route('sekolah.index')
                ->with('error', 'Akun admin untuk sekolah ini tidak ditemukan.');
        }

        // Update password
        $user->update([
            'password' => bcrypt($request->new_password),
        ]);

        return redirect()->route('sekolah.index')
            ->with('success', 'Password untuk ' . $sekolah->nama_sekolah . ' berhasil direset.');
    }
}