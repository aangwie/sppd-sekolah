<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DasarHukumController extends Controller
{
    /**
     * Display form based on user role.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $sekolah = null;
        $selectedNpsn = null;
        $sekolahs = [];

        if ($user->role == 'admin_sekolah') {
            // Admin sekolah: langsung load sekolahnya
            $sekolah = Sekolah::where('npsn', $user->npsn)->first();
        } else {
            // Superadmin: load semua sekolah untuk dropdown
            $sekolahs = Sekolah::orderBy('nama_sekolah')->get();
            
            // Jika ada NPSN yang dipilih (via session atau query)
            $selectedNpsn = $request->get('npsn') ?? session('selected_npsn');
            if ($selectedNpsn) {
                $sekolah = Sekolah::where('npsn', $selectedNpsn)->first();
            }
        }

        return view('admin.dasar_hukum.index', compact('sekolah', 'sekolahs', 'selectedNpsn'));
    }

    /**
     * Load sekolah data by NPSN (for AJAX/form submission).
     */
    public function getSekolah(Request $request)
    {
        $request->validate([
            'npsn' => 'required|string',
        ]);

        $sekolah = Sekolah::where('npsn', $request->npsn)->first();

        if (!$sekolah) {
            return redirect()->route('dasar_hukum.index')
                ->with('error', 'Sekolah dengan NPSN "' . $request->npsn . '" tidak ditemukan.');
        }

        // Store selected NPSN in session
        session(['selected_npsn' => $request->npsn]);

        return redirect()->route('dasar_hukum.index', ['npsn' => $request->npsn]);
    }

    /**
     * Update dasar hukum sekolah.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'npsn' => 'required|string|exists:sekolahs,npsn',
            'dasar_hukum' => 'nullable|array',
            'dasar_hukum.*' => 'nullable|string',
        ]);

        // Validate access: admin sekolah can only edit their own school
        if ($user->role == 'admin_sekolah' && $user->npsn != $request->npsn) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit dasar hukum sekolah ini.');
        }

        $sekolah = Sekolah::where('npsn', $request->npsn)->firstOrFail();

        // Filter null/empty values from dasar_hukum array
        $dasarHukum = $request->dasar_hukum ? array_filter($request->dasar_hukum, function ($value) {
            return !is_null($value) && $value !== '';
        }) : [];
        // Re-index array
        $dasarHukum = array_values($dasarHukum);

        $sekolah->update([
            'dasar_hukum' => $dasarHukum,
        ]);

        // Keep selected school in session for superadmin
        if ($user->role == 'superadmin') {
            session(['selected_npsn' => $request->npsn]);
        }

        return redirect()->route('dasar_hukum.index', ['npsn' => $request->npsn])
            ->with('success', 'Dasar Hukum berhasil diperbarui untuk ' . $sekolah->nama_sekolah . '.');
    }
}
