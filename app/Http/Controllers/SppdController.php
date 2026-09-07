<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sppd;
use App\Models\Pegawai;
use App\Models\Sekolah;
use App\Models\Pemda;
use App\Models\DasarHukum;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class SppdController extends Controller
{
    /**
     * Menampilkan daftar SPPD
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $npsn = $user->npsn;
        $sekolahContext = null;

        if ($user->role === 'superadmin') {
            if ($request->has('npsn')) {
                $npsn = $request->npsn;
                $sekolahContext = Sekolah::where('npsn', $npsn)->firstOrFail();
            } else {
                return redirect()->route('sekolah.index')->with('error', 'Silakan pilih sekolah terlebih dahulu untuk mengelola SPPD.');
            }
        }

        $sppds = Sppd::with('pegawais')
            ->where('npsn_sekolah', $npsn)
            ->orderBy('id', 'desc')
            ->get();

        // Rentang 10 tahun ke belakang untuk modal pemilihan tahun anggaran
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        return view('sppd.index', compact('sppds', 'sekolahContext', 'tahunList'));
    }

    /**
     * Form Buat SPPD Baru
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $npsn = $user->npsn;
        $sekolahContext = null;

        if ($user->role === 'superadmin') {
            if ($request->has('npsn')) {
                $npsn = $request->npsn;
                $sekolahContext = Sekolah::where('npsn', $npsn)->firstOrFail();
            } else {
                return redirect()->route('sekolah.index');
            }
        }

        $pegawais = Pegawai::where('npsn_sekolah', $npsn)->get();

        // Filter Pejabat (Cari jabatan yang mengandung kata 'Kepala')
        $pejabats = Pegawai::where('npsn_sekolah', $npsn)
            ->whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'LIKE', '%Kepala%');
            })->get();

        if ($pejabats->isEmpty()) {
            $pejabats = $pegawais;
        }

        $sekolah = Sekolah::where('npsn', $npsn)->first();

        // Rentang 10 tahun ke belakang
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        // Ambil tahun anggaran dari request atau default tahun sekarang
        $tahunAnggaran = (int) ($request->get('tahun_anggaran') ?? $currentYear);
        if (!in_array($tahunAnggaran, $tahunList)) {
            $tahunAnggaran = $currentYear;
        }

        // Ambil Dasar Hukum yang berlaku untuk tahun anggaran tersebut
        $dasarHukumRecord = DasarHukum::where('npsn', $npsn)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $dasarHukumList = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $dasarHukumList = $dasarHukumRecord->dasar_hukum;
        } elseif ($tahunAnggaran === $currentYear && $sekolah && !empty($sekolah->dasar_hukum)) {
            $dasarHukumList = $sekolah->dasar_hukum;
        }

        return view('sppd.create', compact(
            'pegawais',
            'pejabats',
            'sekolah',
            'sekolahContext',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList'
        ));
    }

    /**
     * Proses Simpan SPPD Baru
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // 1. VALIDASI DATA LENGKAP SESUAI FORM & DATABASE
        $request->validate([
            // Identitas Surat
            'nomor_surat' => 'required|string|max:255',
            'tahun_anggaran' => 'required|integer|digits:4',
            'tanggal_surat' => 'required|date',
            'tempat_terbit' => 'required|string|max:255',
            'pejabat_penerbit' => 'required|string|max:255',

            // Pegawai (Array)
            'pegawai_ids' => 'required|array',
            'pegawai_ids.*' => 'exists:pegawais,id',

            // Dasar & Tujuan
            'dasar_surat' => 'required|string',
            'maksud_tujuan' => 'required|string',

            // Pelaksanaan
            'asal_keberangkatan' => 'required|string|max:255',
            'tempat_tujuan' => 'required|string|max:255',
            'hari_pelaksanaan' => 'nullable|string|max:255',
            'waktu_pelaksanaan' => 'nullable|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',

            // Lain-lain
            'jenis_kendaraan' => 'required|string|max:255',
            'kode_rekening' => 'nullable|string|max:255',
            'instansi_tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        // 2. Hitung Lama Hari
        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        // 3. Siapkan Data untuk Disimpan
        $data = $request->except(['pegawai_ids']); // Pisahkan array pegawai dari data utama

        // Handle NPSN for Superadmin
        if ($user->role === 'superadmin' && $request->has('npsn_sekolah')) {
            $data['npsn_sekolah'] = $request->npsn_sekolah;
        } else {
            $data['npsn_sekolah'] = $user->npsn;
        }

        $data['lama_hari'] = $lama_hari;
        $data['status'] = 'Baru';
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

        // PENTING: Mengisi 'pegawai_id' (single) untuk memenuhi syarat database (Not Null)
        // Kita ambil pegawai pertama dari pilihan sebagai perwakilan di tabel utama
        $data['pegawai_id'] = $request->pegawai_ids[0];

        // 4. Simpan ke Database
        $sppd = Sppd::create($data);

        // 5. Simpan Relasi Many-to-Many (Pivot Table)
        $sppd->pegawais()->attach($request->pegawai_ids);

        // Redirect back with NPSN if superadmin
        if ($user->role === 'superadmin' && $request->has('npsn_sekolah')) {
            return redirect()->route('sppd.index', ['npsn' => $request->npsn_sekolah])->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
        }

        return redirect()->route('sppd.index')->with('success', 'Surat Perintah Perjalanan Dinas berhasil dibuat.');
    }

    /**
     * Form Edit SPPD
     */
    public function edit($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::with('pegawais')->where('id', $id);

        if ($user->role !== 'superadmin') {
            $sppdQuery->where('npsn_sekolah', $user->npsn);
        }

        $sppd = $sppdQuery->firstOrFail();

        // Determine context NPSN from the SPPD record itself
        $npsn = $sppd->npsn_sekolah;

        $sekolahContext = null;
        if ($user->role === 'superadmin') {
            $sekolahContext = Sekolah::where('npsn', $npsn)->first();
        }

        $sekolah = Sekolah::where('npsn', $npsn)->first();

        $pegawais = Pegawai::where('npsn_sekolah', $npsn)->get();

        $pejabats = Pegawai::where('npsn_sekolah', $npsn)
            ->whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'LIKE', '%Kepala%');
            })->get();

        if ($pejabats->isEmpty()) {
            $pejabats = $pegawais;
        }

        // Rentang 10 tahun ke belakang
        $currentYear = (int) date('Y');
        $tahunList = range($currentYear, $currentYear - 9);

        // Tahun anggaran SPPD (fallback ke tahun tanggal_surat jika null)
        $tahunAnggaran = $sppd->tahun_anggaran ?? (int) Carbon::parse($sppd->tanggal_surat)->year;

        // Ambil Dasar Hukum untuk tahun anggaran tersebut
        $dasarHukumRecord = DasarHukum::where('npsn', $npsn)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $dasarHukumList = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $dasarHukumList = $dasarHukumRecord->dasar_hukum;
        } elseif ($sekolah && !empty($sekolah->dasar_hukum)) {
            $dasarHukumList = $sekolah->dasar_hukum;
        }

        return view('sppd.edit', compact(
            'sppd',
            'pegawais',
            'pejabats',
            'sekolah',
            'sekolahContext',
            'tahunAnggaran',
            'tahunList',
            'dasarHukumList'
        ));
    }

    /**
     * Proses Update SPPD
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        // 1. VALIDASI ULANG
        $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tahun_anggaran' => 'required|integer|digits:4',
            'tanggal_surat' => 'required|date',
            'tempat_terbit' => 'required|string|max:255',
            'pejabat_penerbit' => 'required|string|max:255',
            'pegawai_ids' => 'required|array',
            'pegawai_ids.*' => 'exists:pegawais,id',
            'dasar_surat' => 'required|string',
            'maksud_tujuan' => 'required|string',
            'asal_keberangkatan' => 'required|string|max:255',
            'tempat_tujuan' => 'required|string|max:255',
            'hari_pelaksanaan' => 'nullable|string|max:255',
            'waktu_pelaksanaan' => 'nullable|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_berangkat',
            'jenis_kendaraan' => 'required|string|max:255',
            'kode_rekening' => 'nullable|string|max:255',
            'instansi_tujuan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $sppdQuery = Sppd::where('id', $id);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('npsn_sekolah', $user->npsn);
        }
        $sppd = $sppdQuery->firstOrFail();

        // Hitung ulang lama hari
        $start = Carbon::parse($request->tanggal_berangkat);
        $end = Carbon::parse($request->tanggal_kembali);
        $lama_hari = $end->diffInDays($start) + 1;

        $data = $request->except(['pegawai_ids', '_token', '_method']);
        $data['lama_hari'] = $lama_hari;
        $data['tahun_anggaran'] = (int) $request->tahun_anggaran;

        // Update perwakilan pegawai_id di tabel utama
        $data['pegawai_id'] = $request->pegawai_ids[0];

        // 2. Update Data Utama
        $sppd->update($data);

        // 3. Sinkronisasi Relasi Pegawai
        $sppd->pegawais()->sync($request->pegawai_ids);

        if ($user->role === 'superadmin') {
            return redirect()->route('sppd.index', ['npsn' => $sppd->npsn_sekolah])->with('success', 'Data SPPD berhasil diperbarui.');
        }

        return redirect()->route('sppd.index')->with('success', 'Data SPPD berhasil diperbarui.');
    }

    /**
     * Hapus SPPD
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::where('id', $id);
        if ($user->role !== 'superadmin') {
            $sppdQuery->where('npsn_sekolah', $user->npsn);
        }
        $sppd = $sppdQuery->firstOrFail();

        $npsn = $sppd->npsn_sekolah;
        $sppd->delete();

        if ($user->role === 'superadmin') {
            return redirect()->route('sppd.index', ['npsn' => $npsn])->with('success', 'Data SPPD berhasil dihapus.');
        }

        return redirect()->route('sppd.index')->with('success', 'Data SPPD berhasil dihapus.');
    }

    /**
     * Cetak PDF (Base64 Logo + Multi Pegawai)
     */
    public function print($id)
    {
        $user = Auth::user();

        $sppdQuery = Sppd::with(['pegawais.jabatan', 'pegawais.golongan'])->where('id', $id);

        if ($user->role !== 'superadmin') {
            $sppdQuery->where('npsn_sekolah', $user->npsn);
        }

        $sppd = $sppdQuery->firstOrFail();
        $npsn = $sppd->npsn_sekolah;

        $sekolah = Sekolah::where('npsn', $npsn)->first();
        $pemda = Pemda::first();

        // Logic Logo Base64 (Hosting Support)
        $logo_base64 = null;
        if ($pemda && $pemda->logo) {
            $path = storage_path('app/public/' . $pemda->logo);
            if (file_exists($path)) {
                $type = pathinfo($path, PATHINFO_EXTENSION);
                $data = file_get_contents($path);
                $logo_base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            }
        }

        // Logic Pejabat Penerbit
        $data_pejabat = Pegawai::with('jabatan')
            ->where('npsn_sekolah', $npsn)
            ->where('nama_pegawai', $sppd->pejabat_penerbit)
            ->first();

        $pejabat = $data_pejabat ? ($data_pejabat->jabatan->nama_jabatan ?? 'Kepala Sekolah') : 'Kepala Sekolah';
        $nip_pejabat = $data_pejabat ? $data_pejabat->nip : '-';

        // Logic Dasar Hukum berdasarkan Tahun Anggaran SPPD
        $tahunAnggaran = $sppd->tahun_anggaran ?? (int) Carbon::parse($sppd->tanggal_surat)->year;
        $dasarHukumRecord = DasarHukum::where('npsn', $npsn)
            ->where('tahun_anggaran', $tahunAnggaran)
            ->first();

        $defaultDasar = [];
        if ($dasarHukumRecord && !empty($dasarHukumRecord->dasar_hukum)) {
            $defaultDasar = $dasarHukumRecord->dasar_hukum;
        } elseif ($sekolah && !empty($sekolah->dasar_hukum)) {
            $defaultDasar = $sekolah->dasar_hukum;
        }

        Carbon::setLocale('id');

        $pdf = Pdf::loadView('sppd.print', compact(
            'sppd',
            'sekolah',
            'pemda',
            'pejabat',
            'nip_pejabat',
            'logo_base64',
            'defaultDasar'
        ));

        $customPaper = array(0, 0, 609.4488, 935.433); // F4
        $pdf->setPaper($customPaper, 'portrait');

        return $pdf->stream('SPPD_' . str_replace('/', '_', $sppd->nomor_surat) . '.pdf');
    }
}
