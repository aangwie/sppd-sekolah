<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;
use Illuminate\Support\Facades\Auth;

class KodeSuratController extends Controller
{
    public function index()
    {
        // Ambil data sekolah berdasarkan user yang login
        $user = Auth::user();
        $sekolah = Sekolah::where('npsn', $user->npsn)->firstOrFail();

        return view('sekolah.kode_surat', compact('sekolah'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'kode_surat' => 'required|string',
            'kode_lembaga' => 'required|string',
        ]);

        $user = Auth::user();
        $sekolah = Sekolah::where('npsn', $user->npsn)->firstOrFail();

        $sekolah->update([
            'kode_surat' => $request->kode_surat,
            'kode_lembaga' => $request->kode_lembaga,
        ]);

        return redirect()->back()->with('success', 'Kode persuratan berhasil disimpan.');
    }
}