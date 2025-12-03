<!DOCTYPE html>
<html lang="id">

<head>
    <title>Edit Surat SPPD</title>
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

        <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-8 py-5 flex justify-between items-center">
            <h1 class="text-xl font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Surat Perintah
            </h1>
            <a href="{{ route('sppd.index') }}" class="text-yellow-100 hover:text-white text-sm font-medium">Kembali</a>
        </div>

        <form action="{{ route('sppd.update', $sppd->id) }}" method="POST" class="p-8 space-y-8">
            @csrf
            @method('PUT') <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">1. Identitas Surat</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Surat</label>
                        <input type="text" name="nomor_surat" required
                            value="{{ old('nomor_surat', $sppd->nomor_surat) }}"
                            class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500 font-mono text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Surat</label>
                        <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $sppd->tanggal_surat->format('Y-m-d')) }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Diterbitkan</label>
                        <input type="text" name="tempat_terbit" value="{{ old('tempat_terbit', $sppd->tempat_terbit) }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pejabat Penerbit</label>
                        <div class="relative">
                            <select name="pejabat_penerbit" required
                                class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500 appearance-none bg-white">
                                <option value="" disabled>-- Pilih Pejabat Penandatangan --</option>

                                @foreach($pejabats as $pejabat)
                                <option value="{{ $pejabat->nama_pegawai }}" {{ $sppd->pejabat_penerbit == $pejabat->nama_pegawai ? 'selected' : '' }}>
                                    {{ $pejabat->nama_pegawai }} ({{ $pejabat->jabatan->nama_jabatan ?? '-' }})
                                </option>
                                @endforeach

                                <option value="{{ $sppd->pejabat_penerbit }}"
                                    {{ $pejabats->where('nama_pegawai', $sppd->pejabat_penerbit)->isEmpty() ? 'selected' : '' }}
                                    class="hidden">
                                    {{ $sppd->pejabat_penerbit }} (Data Saat Ini)
                                </option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">2. Personil yang Diperintah</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Pegawai</label>
                        <select name="pegawai_id" required class="w-full border-gray-300 rounded-lg px-4 py-3 border focus:ring-orange-500 bg-white">
                            <option value="" disabled>-- Cari Nama Pegawai --</option>
                            @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->id }}" {{ $sppd->pegawai_id == $pegawai->id ? 'selected' : '' }}>
                                {{ $pegawai->nama_pegawai }} - (NIP: {{ $pegawai->nip ?? 'Non-ASN' }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">3. Dasar & Tujuan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Dasar Surat</label>
                        <textarea name="dasar_surat" rows="3" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">{{ old('dasar_surat', $sppd->dasar_surat) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Maksud & Tujuan Perjalanan</label>
                        <textarea name="maksud_tujuan" rows="3" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">{{ old('maksud_tujuan', $sppd->maksud_tujuan) }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">4. Detail Perjalanan & Waktu</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Asal Keberangkatan</label>
                        <input type="text" name="asal_keberangkatan" value="{{ old('asal_keberangkatan', $sppd->asal_keberangkatan) }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tempat Tujuan</label>
                        <input type="text" name="tempat_tujuan" value="{{ old('tempat_tujuan', $sppd->tempat_tujuan) }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                            @php $kendaraan = ['Kendaraan Umum', 'Kendaraan Dinas', 'Pesawat Udara', 'Kereta Api', 'Kapal Laut']; @endphp
                            @foreach($kendaraan as $k)
                            <option value="{{ $k }}" {{ $sppd->jenis_kendaraan == $k ? 'selected' : '' }}>{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Berangkat</label>
                        <input type="date" name="tanggal_berangkat" value="{{ old('tanggal_berangkat', $sppd->tanggal_berangkat->format('Y-m-d')) }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $sppd->tanggal_kembali->format('Y-m-d')) }}" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Lama Kegiatan (Hari)</label>
                        <input type="number" name="lama_hari" value="{{ old('lama_hari', $sppd->lama_hari) }}" min="1" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Hari Pelaksanaan</label>
                        <input type="text" name="hari_pelaksanaan" value="{{ old('hari_pelaksanaan', $sppd->hari_pelaksanaan) }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu / Jam</label>
                        <input type="text" name="waktu_pelaksanaan" value="{{ old('waktu_pelaksanaan', $sppd->waktu_pelaksanaan) }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-orange-600 font-bold border-b border-orange-100 pb-2 mb-4">5. Lain-lain (Opsional)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Instansi Tujuan / Pembebanan Anggaran</label>
                        <input type="text" name="instansi_tujuan" value="{{ old('instansi_tujuan', $sppd->instansi_tujuan) }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Rekening</label>
                        <input type="text" name="kode_rekening" value="{{ old('kode_rekening', $sppd->kode_rekening) }}" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan Tambahan</label>
                        <textarea name="keterangan" rows="2" class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-orange-500">{{ old('keterangan', $sppd->keterangan) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-100">
                <a href="{{ route('sppd.index') }}" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-lg font-bold hover:bg-gray-200 transition">Batal</a>
                <button type="submit" class="px-8 py-3 bg-orange-500 text-white rounded-lg font-bold shadow-lg hover:bg-orange-600 transform hover:-translate-y-1 transition">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</body>

</html>