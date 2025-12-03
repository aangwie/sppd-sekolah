<!DOCTYPE html>
<html lang="id">

<head>
    <title>Buat Surat SPPD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 p-6">

    <div class="max-w-6xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 px-8 py-5 flex justify-between items-center">
            <h1 class="text-xl font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Formulir Surat Perintah Perjalanan Dinas
            </h1>
            <a href="{{ route('sppd.index') }}" class="text-blue-100 hover:text-white text-sm">Kembali</a>
        </div>

        <form action="{{ route('sppd.store') }}" method="POST" class="p-8 space-y-8">
            @csrf

            <div>
                <h3 class="text-blue-600 font-bold border-b border-blue-100 pb-2 mb-4">1. Identitas Surat</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Surat</label>
                        <input type="text" name="nomor_surat" required
                            value="{{ $sekolah->kode_surat }}/ ... /{{ $sekolah->kode_lembaga }}"
                            class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500 font-mono text-sm"
                            placeholder="Nomor Surat Lengkap">
                        <p class="text-xs text-gray-400 mt-1">Sesuaikan nomor urut di tengah.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Surat Di Keluarkan</label>
                        <input type="date" name="tanggal_surat" value="{{ date('Y-m-d') }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Diterbitkan</label>
                        <input type="text" name="tempat_terbit" required placeholder="Contoh: Sudimoro" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pejabat Penerbit</label>
                        <div class="relative">
                            <select name="pejabat_penerbit" required
                                class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500 appearance-none bg-white">
                                <option value="" disabled selected>-- Pilih Pejabat Penandatangan --</option>

                                @foreach($pejabats as $pejabat)
                                <option value="{{ $pejabat->nama_pegawai }}">
                                    {{ $pejabat->nama_pegawai }} ({{ $pejabat->jabatan->nama_jabatan ?? 'Jabatan Tidak Diketahui' }})
                                </option>
                                @endforeach

                                <option value="an. Kepala Sekolah">an. Kepala Sekolah (Manual/Lainnya)</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Otomatis menyaring jabatan "Kepala Sekolah"</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-blue-600 font-bold border-b border-blue-100 pb-2 mb-4">2. Personil yang Diperintah</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Pegawai</label>
                        <select name="pegawai_id" required class="w-full border-gray-300 rounded-lg px-4 py-3 border focus:ring-blue-500 bg-white">
                            <option value="" disabled selected>-- Cari Nama Pegawai --</option>
                            @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->id }}">
                                {{ $pegawai->nama_pegawai }} - (NIP: {{ $pegawai->nip ?? 'Non-ASN' }}) - {{ $pegawai->jabatan->nama_jabatan ?? '-' }}
                            </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-400 mt-1">*Hanya menampilkan pegawai di sekolah ini.</p>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-blue-600 font-bold border-b border-blue-100 pb-2 mb-4">3. Dasar & Tujuan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Dasar Surat</label>
                        <textarea name="dasar_surat" rows="3" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500" placeholder="Contoh: Undangan dari Dinas Pendidikan No..."></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Maksud & Tujuan Perjalanan</label>
                        <textarea name="maksud_tujuan" rows="3" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500" placeholder="Contoh: Mengikuti Bimtek Kurikulum Merdeka"></textarea>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-blue-600 font-bold border-b border-blue-100 pb-2 mb-4">4. Detail Perjalanan & Waktu</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Asal Keberangkatan</label>
                        <input type="text" name="asal_keberangkatan" value="{{ Auth::user()->sekolah->nama_sekolah }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Tujuan</label>
                        <input type="text" name="tempat_tujuan" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                            <option>Kendaraan Umum</option>
                            <option>Kendaraan Dinas</option>
                            <option>Kendaraan Pribadi</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Berangkat</label>
                        <input type="date" name="tanggal_berangkat" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Lama Kegiatan (Hari)</label>
                        <input type="number" name="lama_hari" min="1" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hari Pelaksanaan</label>
                        <input type="text" name="hari_pelaksanaan" placeholder="Contoh: Senin s.d Rabu" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu / Jam</label>
                        <input type="text" name="waktu_pelaksanaan" placeholder="Contoh: 08.00 - Selesai" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-blue-600 font-bold border-b border-blue-100 pb-2 mb-4">5. Lain-lain (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Instansi Tujuan / Pembebanan Anggaran</label>
                        <input type="text" name="instansi_tujuan" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Rekening</label>
                        <input type="text" name="kode_rekening" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Tambahan</label>
                        <textarea name="keterangan" rows="2" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-blue-500"></textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                <a href="{{ route('sppd.index') }}" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-lg font-bold hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg font-bold shadow-lg hover:bg-blue-700 transform hover:-translate-y-1 transition">
                    Terbitkan Surat Perintah
                </button>
            </div>

        </form>
    </div>

</body>

</html>