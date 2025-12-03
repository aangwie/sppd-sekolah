<!DOCTYPE html>
<html lang="id">
<head>
    <title>Daftar SPPD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">
    <div class="flex h-screen overflow-hidden">
        
        <aside class="w-64 bg-slate-900 text-white hidden lg:flex flex-col">
             <div class="p-4">
                 <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white">&larr; Kembali Dashboard</a>
             </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
             <header class="bg-white border-b border-gray-200 px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-800">Arsip SPPD</h1>
                <a href="{{ route('sppd.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Buat Surat Baru
                </a>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">{{ session('success') }}</div>
                @endif

                <div class="bg-white rounded-xl shadow border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-100 text-xs uppercase font-bold text-gray-700">
                                <tr>
                                    <th class="px-6 py-4">Nomor Surat</th>
                                    <th class="px-6 py-4">Pegawai Ditugaskan</th>
                                    <th class="px-6 py-4">Tujuan</th>
                                    <th class="px-6 py-4">Tanggal</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($sppds as $sppd)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 font-bold text-gray-800">{{ $sppd->nomor_surat }}</td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-900 font-medium">{{ $sppd->pegawai->nama_pegawai }}</div>
                                        <div class="text-xs text-gray-500">NIP: {{ $sppd->pegawai->nip ?? '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-gray-900">{{ $sppd->tempat_tujuan }}</div>
                                        <div class="text-xs text-gray-500 truncate max-w-xs">{{ Str::limit($sppd->maksud_tujuan, 40) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-semibold">
                                            {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->format('d M') }} - 
                                            {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->format('d M Y') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            
                                            <a href="{{ route('sppd.print', $sppd->id) }}" target="_blank" class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700" title="Cetak PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                            </a>

                                            <a href="{{ route('sppd.edit', $sppd->id) }}" class="bg-yellow-500 text-white p-2 rounded hover:bg-yellow-600" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>

                                            <form action="{{ route('sppd.destroy', $sppd->id) }}" method="POST" onsubmit="return confirm('Hapus surat ini?')">
                                                @csrf @method('DELETE')
                                                <button class="bg-red-600 text-white p-2 rounded hover:bg-red-700" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada surat yang dibuat.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>