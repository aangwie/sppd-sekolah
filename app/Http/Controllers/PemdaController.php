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
                'logo' => null
            ]
        );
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
        ]);

        $data = [
            'nama_pemda' => $request->nama_pemda,
            'alamat_pemda' => $request->alamat_pemda,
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