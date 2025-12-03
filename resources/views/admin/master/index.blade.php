<!DOCTYPE html>
<html lang="id">
<head>
    <title>Master Data - Superadmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 p-6">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Master Data Pegawai</h1>
                <p class="text-gray-500 text-sm">Kelola referensi Jabatan dan Pangkat/Golongan secara terpusat.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                &larr; Kembali Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white rounded-xl shadow-lg border border-blue-100 overflow-hidden">
                <div class="bg-blue-600 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-white font-bold text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Master Jabatan
                    </h2>
                    <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded">{{ count($jabatans) }} Data</span>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('master.jabatan.store') }}" method="POST" class="flex gap-2 mb-6">
                        @csrf
                        <input type="text" name="nama_jabatan" required placeholder="Tambah Jabatan Baru..." 
                            class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition">
                            + Simpan
                        </button>
                    </form>

                    <div class="overflow-y-auto max-h-[400px] pr-2">
                        <ul class="space-y-2">
                            @forelse($jabatans as $jabatan)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 group hover:bg-blue-50 transition">
                                <span class="font-medium text-gray-700">{{ $jabatan->nama_jabatan }}</span>
                                <div class="flex items-center gap-2 opacity-50 group-hover:opacity-100 transition">
                                    <a href="{{ route('master.jabatan.edit', $jabatan->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    <form action="{{ route('master.jabatan.destroy', $jabatan->id) }}" method="POST" onsubmit="return confirm('Hapus jabatan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                            @empty
                                <li class="text-center text-gray-400 py-4">Belum ada data jabatan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg border border-teal-100 overflow-hidden">
                <div class="bg-teal-600 px-6 py-4 flex justify-between items-center">
                    <h2 class="text-white font-bold text-lg flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                        Master Pangkat & Golongan
                    </h2>
                    <span class="bg-teal-500 text-white text-xs px-2 py-1 rounded">{{ count($golongans) }} Data</span>
                </div>
                
                <div class="p-6">
                    <form action="{{ route('master.golongan.store') }}" method="POST" class="flex gap-2 mb-6">
                        @csrf
                        <input type="text" name="nama_golongan" required placeholder="Contoh: Pembina (IV/a)..." 
                            class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
                        <button type="submit" class="bg-teal-600 hover:bg-teal-700 text-white px-4 py-2 rounded-lg font-medium transition">
                            + Simpan
                        </button>
                    </form>

                    <div class="overflow-y-auto max-h-[400px] pr-2">
                        <ul class="space-y-2">
                            @forelse($golongans as $golongan)
                            <li class="flex justify-between items-center bg-gray-50 p-3 rounded-lg border border-gray-100 group hover:bg-teal-50 transition">
                                <span class="font-medium text-gray-700">{{ $golongan->nama_golongan }}</span>
                                <div class="flex items-center gap-2 opacity-50 group-hover:opacity-100 transition">
                                    <a href="{{ route('master.golongan.edit', $golongan->id) }}" class="text-yellow-500 hover:text-yellow-600 p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </a>
                                    <form action="{{ route('master.golongan.destroy', $golongan->id) }}" method="POST" onsubmit="return confirm('Hapus golongan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-600 p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </li>
                            @empty
                                <li class="text-center text-gray-400 py-4">Belum ada data golongan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>