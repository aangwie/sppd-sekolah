<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use App\Models\DasarHukum;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DasarHukumController extends Controller
{
    /**
     * Display form based on user role and selected year.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $sekolah = null;
        $selectedNpsn = null;
        $sekolahs = [];

        // Rentang 10 tahun ke belakang dari tahun sekarang
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        // Ambil tahun yang dipilih (dari query param, session, atau default tahun sekarang)
        $selectedTahun = (int) ($request->get('tahun') ?? session('selected_tahun_anggaran', $currentYear));
        if (!in_array($selectedTahun, $tahunList)) {
            $selectedTahun = $currentYear;
        }
        session(['selected_tahun_anggaran' => $selectedTahun]);

        if ($user->role == 'admin_sekolah') {
            // Admin sekolah: langsung load sekolahnya
            $sekolah = Sekolah::where('npsn', $user->npsn)->first();
            $selectedNpsn = $user->npsn;
        } else {
            // Superadmin: load semua sekolah untuk dropdown
            $sekolahs = Sekolah::orderBy('nama_sekolah')->get();

            // Jika ada NPSN yang dipilih (via query atau session)
            $selectedNpsn = $request->get('npsn') ?? session('selected_npsn');
            if ($selectedNpsn) {
                $sekolah = Sekolah::where('npsn', $selectedNpsn)->first();
            }
        }

        // Ambil dasar hukum untuk sekolah dan tahun anggaran terpilih
        $dasarHukumList = [];
        if ($sekolah) {
            $record = DasarHukum::where('npsn', $sekolah->npsn)
                ->where('tahun_anggaran', $selectedTahun)
                ->first();

            if ($record && !empty($record->dasar_hukum)) {
                $dasarHukumList = $record->dasar_hukum;
            } elseif ($selectedTahun === $currentYear && !empty($sekolah->dasar_hukum)) {
                // Fallback ke data sekolah untuk tahun berjalan jika belum ada di tabel dasar_hukums
                $dasarHukumList = $sekolah->dasar_hukum;
            }
        }

        return view('admin.dasar_hukum.index', compact(
            'sekolah',
            'sekolahs',
            'selectedNpsn',
            'selectedTahun',
            'tahunList',
            'dasarHukumList'
        ));
    }

    /**
     * Load sekolah data and year (for superadmin form submission).
     */
    public function getSekolah(Request $request)
    {
        $request->validate([
            'npsn' => 'required|string',
            'tahun' => 'nullable|integer',
        ]);

        $sekolah = Sekolah::where('npsn', $request->npsn)->first();

        if (!$sekolah) {
            return redirect()->route('dasar_hukum.index')
                ->with('error', 'Sekolah dengan NPSN "' . $request->npsn . '" tidak ditemukan.');
        }

        // Store in session
        session(['selected_npsn' => $request->npsn]);
        if ($request->filled('tahun')) {
            session(['selected_tahun_anggaran' => (int) $request->tahun]);
        }

        return redirect()->route('dasar_hukum.index', [
            'npsn' => $request->npsn,
            'tahun' => $request->get('tahun', session('selected_tahun_anggaran', date('Y'))),
        ]);
    }

    /**
     * Update dasar hukum sekolah untuk tahun anggaran tertentu.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'npsn' => 'required|string|exists:sekolahs,npsn',
            'tahun_anggaran' => 'required|integer',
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
            return !is_null($value) && trim($value) !== '';
        }) : [];
        // Re-index array
        $dasarHukum = array_values($dasarHukum);

        // Update or create in dasar_hukums table
        DasarHukum::updateOrCreate(
            [
                'npsn' => $request->npsn,
                'tahun_anggaran' => (int) $request->tahun_anggaran,
            ],
            [
                'dasar_hukum' => $dasarHukum,
            ]
        );

        // Simpan juga ke sekolahs.dasar_hukum jika tahun berjalan (backward compatibility)
        if ((int) $request->tahun_anggaran === (int) date('Y')) {
            $sekolah->update([
                'dasar_hukum' => $dasarHukum,
            ]);
        }

        // Keep selections in session
        session(['selected_tahun_anggaran' => (int) $request->tahun_anggaran]);
        if ($user->role == 'superadmin') {
            session(['selected_npsn' => $request->npsn]);
        }

        return redirect()->route('dasar_hukum.index', [
            'npsn' => $request->npsn,
            'tahun' => $request->tahun_anggaran,
        ])->with('success', 'Dasar Hukum Tahun Anggaran ' . $request->tahun_anggaran . ' berhasil diperbarui untuk ' . $sekolah->nama_sekolah . '.');
    }
}
