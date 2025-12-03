<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Sekolah;
use App\Models\Jabatan; // Opsional jika ingin hitung master jabatan

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tahun_ini = date('Y');

        if ($user->role == 'admin_sekolah') {
            // --- LOGIKA ADMIN SEKOLAH ---
            
            // 1. Jumlah Surat (Tahun Berjalan & Milik Sekolah Ini)
            $jumlah_surat = Sppd::where('npsn_sekolah', $user->npsn)
                                ->whereYear('tanggal_surat', $tahun_ini)
                                ->count();

            // 2. Jumlah Pegawai (Milik Sekolah Ini)
            $jumlah_pegawai = Pegawai::where('npsn_sekolah', $user->npsn)->count();

            // 3. Jumlah Jabatan Aktif (Variasi Jabatan yang ada di sekolah ini)
            // Menghitung ada berapa jenis jabatan yang terisi di sekolah ini
            $jumlah_jabatan = Pegawai::where('npsn_sekolah', $user->npsn)
                                     ->distinct('jabatan_id')
                                     ->count('jabatan_id');

        } else {
            // --- LOGIKA SUPERADMIN ---
            
            // Superadmin melihat total sekolah, total user, dll
            $jumlah_surat = Sekolah::count(); // Kita ubah konteks untuk superadmin
            $jumlah_pegawai = Pegawai::count();
            $jumlah_jabatan = Jabatan::count();
        }

        // Kirim variabel ke view dashboard
        return view('dashboard', compact('jumlah_surat', 'jumlah_pegawai', 'jumlah_jabatan'));
    }
}