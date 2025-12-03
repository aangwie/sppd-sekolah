<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Golongan;
use App\Models\Jabatan;

class PegawaiController extends Controller
{
    // Data Master Pangkat & Golongan ASN Indonesia
    private $listPangkat = [
        '-' => 'Non-ASN / Honorer (-)', // Opsi Non-ASN
        'Juru Muda (I/a)' => 'Juru Muda (I/a)',
        'Juru Muda Tingkat I (I/b)' => 'Juru Muda Tingkat I (I/b)',
        'Juru (I/c)' => 'Juru (I/c)',
        'Juru Tingkat I (I/d)' => 'Juru Tingkat I (I/d)',
        'Pengatur Muda (II/a)' => 'Pengatur Muda (II/a)',
        'Pengatur Muda Tingkat I (II/b)' => 'Pengatur Muda Tingkat I (II/b)',
        'Pengatur (II/c)' => 'Pengatur (II/c)',
        'Pengatur Tingkat I (II/d)' => 'Pengatur Tingkat I (II/d)',
        'Penata Muda (III/a)' => 'Penata Muda (III/a)',
        'Penata Muda Tingkat I (III/b)' => 'Penata Muda Tingkat I (III/b)',
        'Penata (III/c)' => 'Penata (III/c)',
        'Penata Tingkat I (III/d)' => 'Penata Tingkat I (III/d)',
        'Pembina (IV/a)' => 'Pembina (IV/a)',
        'Pembina Tingkat I (IV/b)' => 'Pembina Tingkat I (IV/b)',
        'Pembina Utama Muda (IV/c)' => 'Pembina Utama Muda (IV/c)',
        'Pembina Utama Madya (IV/d)' => 'Pembina Utama Madya (IV/d)',
        'Pembina Utama (IV/e)' => 'Pembina Utama (IV/e)',
    ];

    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil pegawai HANYA dari sekolah user yang login
        $query = Pegawai::where('npsn_sekolah', $user->npsn);

        // Fitur Pencarian Sederhana
        if ($request->has('search')) {
            $query->where('nama_pegawai', 'like', '%' . $request->search . '%');
        }

        $pegawais = Pegawai::with(['jabatan', 'golongan'])
            ->where('npsn_sekolah', Auth::user()->npsn)
            ->latest()
            ->paginate(10);

        return view('pegawai.index', compact('pegawais'));
    }

    public function create()
    {
        // Ambil data dari database Master
        $jabatans = Jabatan::all();
        $golongans = Golongan::all();

        return view('pegawai.create', compact('jabatans', 'golongans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required',
            'jabatan_id' => 'required', // Validasi ID
            'golongan_id' => 'required', // Validasi ID
        ]);

        Pegawai::create([
            'npsn_sekolah' => Auth::user()->npsn,
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'jabatan_id' => $request->jabatan_id,
            'golongan_id' => $request->golongan_id,
        ]);

        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil disimpan');
    }

    public function edit($id)
    {
        $pegawai = Pegawai::where('id', $id)->where('npsn_sekolah', Auth::user()->npsn)->firstOrFail();
        $jabatans = Jabatan::all();
        $golongans = Golongan::all();

        return view('pegawai.edit', compact('pegawai', 'jabatans', 'golongans'));
    }

    public function update(Request $request, $id)
    {
        // ... logic validasi dan update sama seperti store ...
        // Ganti 'pangkat_golongan' dengan 'jabatan_id' dan 'golongan_id'
        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'jabatan_id' => $request->jabatan_id,
            'golongan_id' => $request->golongan_id,
        ]);
        return redirect()->route('pegawai.index')->with('success', 'Pegawai berhasil diupdate');
    }

    public function destroy($id)
    {
        $pegawai = Pegawai::where('id', $id)->where('npsn_sekolah', Auth::user()->npsn)->firstOrFail();
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data Pegawai berhasil dihapus.');
    }
}
