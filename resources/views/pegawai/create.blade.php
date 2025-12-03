<!DOCTYPE html>
<html lang="id">

<head>
    <title>Tambah Pegawai - SPPD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4 border-b border-blue-700">
            <h2 class="text-white font-bold text-lg">Tambah Pegawai Baru</h2>
        </div>

        <form action="{{ route('pegawai.store') }}" method="POST" class="p-6 md:p-8 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_pegawai" value="{{ old('nama_pegawai') }}" required placeholder="Contoh: Ahmad Fauzi, S.Pd"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIP (Nomor Induk Pegawai)</label>
                <input type="number" name="nip" value="{{ old('nip') }}" placeholder="Kosongkan jika Non-ASN"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 border">
                <p class="text-xs text-gray-400 mt-1">Hanya angka. Biarkan kosong untuk Honorer.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                <select name="jabatan_id" required class="w-full border p-2 rounded">
                    <option value="" disabled selected>-- Pilih Jabatan --</option>
                    @foreach($jabatans as $jabatan)
                    <option value="{{ $jabatan->id }}">{{ $jabatan->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pangkat / Golongan</label>
                <select name="golongan_id" required class="w-full border p-2 rounded">
                    <option value="" disabled selected>-- Pilih Golongan --</option>
                    @foreach($golongans as $golongan)
                    <option value="{{ $golongan->id }}">{{ $golongan->nama_golongan }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center justify-end pt-4 space-x-3">
                <a href="{{ route('pegawai.index') }}" class="text-gray-500 hover:text-gray-700 font-medium text-sm">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

</body>

</html>