<!DOCTYPE html>
<html lang="id">
<head>
    <title>Master Data - Superadmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Master Data Pegawai</h1>
            <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">Kembali ke Dashboard</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-xl font-bold mb-4 text-blue-600">Master Jabatan</h2>
                <form action="{{ route('master.jabatan.store') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="nama_jabatan" required placeholder="Nama Jabatan Baru" class="flex-1 border p-2 rounded">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
                </form>
                <ul class="divide-y">
                    @foreach($jabatans as $jabatan)
                    <li class="py-2 flex justify-between items-center">
                        <span>{{ $jabatan->nama_jabatan }}</span>
                        <form action="{{ route('master.jabatan.destroy', $jabatan->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="text-red-500 text-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h2 class="text-xl font-bold mb-4 text-green-600">Master Golongan</h2>
                <form action="{{ route('master.golongan.store') }}" method="POST" class="flex gap-2 mb-4">
                    @csrf
                    <input type="text" name="nama_golongan" required placeholder="Nama Golongan Baru" class="flex-1 border p-2 rounded">
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Tambah</button>
                </form>
                <div class="max-h-96 overflow-y-auto">
                    <ul class="divide-y">
                        @foreach($golongans as $golongan)
                        <li class="py-2 flex justify-between items-center">
                            <span>{{ $golongan->nama_golongan }}</span>
                            <form action="{{ route('master.golongan.destroy', $golongan->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-500 text-sm" onclick="return confirm('Hapus?')">Hapus</button>
                            </form>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </div>
</body>
</html>