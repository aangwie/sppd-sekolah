<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Pemda;
use App\Models\Sekolah; // Untuk ambil kode surat
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SppdController extends Controller
{
    // Tampilkan Daftar Surat
    public function index(Request $request)
    {
        $user = Auth::user();

        // Query hanya menampilkan surat milik sekolah user yang login
        $query = Sppd::with('pegawai')->where('npsn_sekolah', $user->npsn);

        if ($request->has('search')) {
            $query->where('nomor_surat', 'like', '%' . $request->search . '%');
        }

        $sppds = $query->latest()->paginate(10);

        return view('sppd.index', compact('sppds'));
    }

    // Halaman Form Buat Surat
    public function create()
    {
        $user = Auth::user();

        // 1. Ambil semua pegawai untuk dropdown "Pegawai yang diperintah"
        $pegawais = Pegawai::where('npsn_sekolah', $user->npsn)->get();

        // 2. LOGIKA BARU: Ambil Pegawai khusus Pejabat (Kepala Sekolah)
        // Mencari pegawai yang nama jabatannya mengandung kata "Kepala"
        $pejabats = Pegawai::where('npsn_sekolah', $user->npsn)
            ->whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'LIKE', '%Kepala%');
            })->get();

        // Jika tidak ada data jabatan "Kepala", fallback ambil semua pegawai agar tidak error
        if ($pejabats->isEmpty()) {
            $pejabats = $pegawais;
        }

        $sekolah = Sekolah::where('npsn', $user->npsn)->first();

        return view('sppd.create', compact('pegawais', 'pejabats', 'sekolah'));
    }

    // Simpan Surat
    public function store(Request $request)
    {
        // Validasi inputan wajib
        $request->validate([
            'nomor_surat' => 'required',
            'pegawai_id' => 'required',
            'maksud_tujuan' => 'required',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        Sppd::create([
            'npsn_sekolah' => Auth::user()->npsn, // Otomatis
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'tempat_terbit' => $request->tempat_terbit,
            'pejabat_penerbit' => $request->pejabat_penerbit,

            'pegawai_id' => $request->pegawai_id,

            'dasar_surat' => $request->dasar_surat,
            'maksud_tujuan' => $request->maksud_tujuan,
            'instansi_tujuan' => $request->instansi_tujuan,
            'kode_rekening' => $request->kode_rekening,
            'keterangan' => $request->keterangan,

            'asal_keberangkatan' => $request->asal_keberangkatan,
            'tempat_tujuan' => $request->tempat_tujuan,
            'jenis_kendaraan' => $request->jenis_kendaraan,

            'lama_hari' => $request->lama_hari,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_kembali' => $request->tanggal_kembali,
            'hari_pelaksanaan' => $request->hari_pelaksanaan,
            'waktu_pelaksanaan' => $request->waktu_pelaksanaan,
        ]);

        return redirect()->route('sppd.index')->with('success', 'Surat Perintah berhasil dibuat!');
    }

    // Hapus Surat
    public function destroy($id)
    {
        $sppd = Sppd::where('id', $id)->where('npsn_sekolah', Auth::user()->npsn)->firstOrFail();
        $sppd->delete();
        return redirect()->back()->with('success', 'Data surat berhasil dihapus.');
    }

    // Edit Surat (Opsional: Logika mirip create)
    public function edit($id)
    {
        $user = Auth::user();
        $sppd = Sppd::where('id', $id)->where('npsn_sekolah', $user->npsn)->firstOrFail();

        $pegawais = Pegawai::where('npsn_sekolah', $user->npsn)->get();

        // LOGIKA BARU: Ambil Pejabat untuk Edit
        $pejabats = Pegawai::where('npsn_sekolah', $user->npsn)
            ->whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'LIKE', '%Kepala%');
            })->get();

        if ($pejabats->isEmpty()) {
            $pejabats = $pegawais;
        }

        return view('sppd.edit', compact('sppd', 'pegawais', 'pejabats'));
    }

    // Update Surat
    public function update(Request $request, $id)
    {
        $sppd = Sppd::where('id', $id)->where('npsn_sekolah', Auth::user()->npsn)->firstOrFail();
        $sppd->update($request->except(['_token', '_method']));
        return redirect()->route('sppd.index')->with('success', 'Surat berhasil diperbarui.');
    }

    // Cetak Surat (Placeholder)
    public function print($id)
    {
        $user = Auth::user();

        $sppd = Sppd::with(['pegawai.jabatan', 'pegawai.golongan'])
            ->where('id', $id)
            ->where('npsn_sekolah', $user->npsn)
            ->firstOrFail();

        $sekolah = Sekolah::where('npsn', $user->npsn)->first();
        $pemda = Pemda::first();

        // --- LOGIKA BARU: KONVERSI GAMBAR KE BASE64 (Anti Gagal) ---
        $logo_base64 = null;
        if ($pemda && $pemda->logo) {
            // Gunakan storage_path() agar langsung ke file fisik (bypass symlink/public)
            $path = storage_path('app/public/' . $pemda->logo);

            // Cek apakah file fisik ada?
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                // Buat string base64
                $logo_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }
        // ----------------------------------------------

        // Logika Pejabat (Sama seperti sebelumnya)
        $data_pejabat = Pegawai::with('jabatan')
            ->where('npsn_sekolah', $user->npsn)
            ->where('nama_pegawai', $sppd->pejabat_penerbit)
            ->first();

        $pejabat = $data_pejabat ? ($data_pejabat->jabatan->nama_jabatan ?? 'Kepala Sekolah') : 'Kepala Sekolah';
        $nip_pejabat = $data_pejabat ? $data_pejabat->nip : '-';

        \Carbon\Carbon::setLocale('id');

        // JANGAN LUPA: Kirim variabel $logo_base64 ke view
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('sppd.print', compact('sppd', 'sekolah', 'pemda', 'pejabat', 'nip_pejabat', 'logo_base64'));

        // Ukuran F4
        $customPaper = array(0, 0, 609.4488, 935.433);
        $pdf->setPaper($customPaper, 'portrait');

        return $pdf->stream('SPPD_' . str_replace('/', '_', $sppd->nomor_surat) . '.pdf');
    }
}
