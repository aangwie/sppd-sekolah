<?php

namespace App\Http\Controllers;

use App\Models\Pemda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemdaController extends Controller
{
    public function index()
    {
        // Ambil data pertama, atau buat baru jika tidak ada
        $pemda = Pemda::firstOrCreate(
            ['id' => 1],
            [
                'nama_pemda' => '',
                'alamat_pemda' => '',
                'logo' => null,
                'dasar_hukum' => [],
            ]
        );

        // Ensure dasar_hukum is array (if from old data or null)
        if (is_null($pemda->dasar_hukum)) {
            $pemda->dasar_hukum = [];
        }

        return view('admin.pemda.index', compact('pemda'));
    }

    public function update(Request $request)
    {
        // Ambil data pertama, atau buat baru jika tidak ada
        $pemda = Pemda::firstOrCreate(
            ['id' => 1],
            [
                'nama_pemda' => '',
                'alamat_pemda' => '',
                'logo' => null
            ]
        );

        $request->validate([
            'nama_pemda' => 'required|string|max:255',
            'alamat_pemda' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'dasar_hukum' => 'nullable|array',
            'dasar_hukum.*' => 'nullable|string',
        ]);

        // Filter null/empty values from dasar_hukum array
        $dasar_hukum = $request->dasar_hukum ? array_filter($request->dasar_hukum, function ($value) {
            return !is_null($value) && $value !== '';
        }) : [];
        // Re-index array
        $dasar_hukum = array_values($dasar_hukum);

        $data = [
            'nama_pemda' => $request->nama_pemda,
            'alamat_pemda' => $request->alamat_pemda,
            'dasar_hukum' => $dasar_hukum,
        ];

        // Logika Upload Logo
        if ($request->hasFile('logo')) {
            // 1. Hapus logo lama jika ada
            if ($pemda->logo && Storage::exists('public/' . $pemda->logo)) {
                Storage::delete('public/' . $pemda->logo);
            }

            // 2. Simpan logo baru ke folder 'public/logos'
            $path = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $path;
        }

        $pemda->update($data);

        return redirect()->back()->with('success', 'Profil Pemerintah Daerah berhasil diperbarui.');
    }
}