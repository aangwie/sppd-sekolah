<?php

namespace App\Http\Controllers;

use App\Models\Golongan;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    // --- HALAMAN UTAMA (INDEX) ---
    public function index()
    {
        $golongans = Golongan::all();
        $jabatans = Jabatan::all();
        return view('admin.master.index', compact('golongans', 'jabatans'));
    }

    // ==========================================
    // LOGIKA JABATAN
    // ==========================================
    public function storeJabatan(Request $request)
    {
        $request->validate(['nama_jabatan' => 'required|string|max:255']);
        Jabatan::create($request->all());
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function editJabatan($id)
    {
        $jabatan = Jabatan::findOrFail($id);
        return view('admin.master.edit_jabatan', compact('jabatan'));
    }

    public function updateJabatan(Request $request, $id)
    {
        $request->validate(['nama_jabatan' => 'required|string|max:255']);
        $jabatan = Jabatan::findOrFail($id);
        $jabatan->update($request->all());
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroyJabatan($id)
    {
        Jabatan::destroy($id);
        return redirect()->route('master.index')->with('success', 'Jabatan berhasil dihapus.');
    }

    // ==========================================
    // LOGIKA GOLONGAN
    // ==========================================
    public function storeGolongan(Request $request)
    {
        $request->validate(['nama_golongan' => 'required|string|max:255']);
        Golongan::create($request->all());
        return redirect()->route('master.index')->with('success', 'Golongan berhasil ditambahkan.');
    }

    public function editGolongan($id)
    {
        $golongan = Golongan::findOrFail($id);
        return view('admin.master.edit_golongan', compact('golongan'));
    }

    public function updateGolongan(Request $request, $id)
    {
        $request->validate(['nama_golongan' => 'required|string|max:255']);
        $golongan = Golongan::findOrFail($id);
        $golongan->update($request->all());
        return redirect()->route('master.index')->with('success', 'Golongan berhasil diperbarui.');
    }

    public function destroyGolongan($id)
    {
        Golongan::destroy($id);
        return redirect()->route('master.index')->with('success', 'Golongan berhasil dihapus.');
    }
}