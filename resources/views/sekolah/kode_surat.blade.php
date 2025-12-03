<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Kode Surat - SPPD</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } [x-cloak] { display: none !important; } </style>
</head>
<body class="bg-gray-50 text-gray-800" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">
        
        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"></div>
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-xl flex flex-col">
            <div class="flex items-center justify-center h-20 border-b border-slate-700 bg-slate-900/50">
                <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-cyan-300">APP SPPD</h1>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg> Dashboard
                </a>
                
                <a href="{{ route('kode_surat.index') }}" class="flex items-center px-4 py-3 bg-indigo-600 text-white rounded-xl shadow-lg transition-all">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                    Kode Surat
                </a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">
            <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shadow-sm z-10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 lg:hidden"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg></button>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Pengaturan Kode Surat</h2>
                        <p class="text-xs text-gray-500">Konfigurasi nomor otomatis untuk SPPD</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm">{{ session('success') }}</div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                            <span class="bg-indigo-100 text-indigo-700 p-2 rounded-lg mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg></span>
                            Edit Format Kode
                        </h3>
                        
                        <form action="{{ route('kode_surat.update') }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Klasifikasi Surat (Default)</label>
                                <input type="text" name="kode_surat" value="{{ old('kode_surat', $sekolah->kode_surat) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 px-4 py-3 border"
                                    placeholder="Contoh: 800.1.2">
                                <p class="text-xs text-gray-400 mt-1">Kode ini akan muncul di awal nomor surat.</p>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Lembaga Sekolah</label>
                                <input type="text" name="kode_lembaga" value="{{ old('kode_lembaga', $sekolah->kode_lembaga) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500 px-4 py-3 border"
                                    placeholder="Contoh: 408.37.15.50/2025">
                                <p class="text-xs text-gray-400 mt-1">Kode identitas sekolah dan tahun anggaran.</p>
                            </div>

                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transition">Simpan Pengaturan</button>
                        </form>
                    </div>

                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-xl shadow-lg p-6 text-white flex flex-col justify-center">
                        <h3 class="text-lg font-bold mb-6 text-indigo-300">Simulasi Nomor Surat</h3>
                        
                        <div class="bg-white/10 p-6 rounded-xl border border-white/10 backdrop-blur-sm">
                            <p class="text-sm text-slate-300 mb-2 uppercase tracking-widest">Format SPPD Nanti:</p>
                            <div class="text-2xl md:text-3xl font-mono font-bold text-white break-all">
                                <span class="text-yellow-400">{{ $sekolah->kode_surat ?? 'XXX' }}</span>/<span class="text-green-400">001</span>/<span class="text-cyan-400">{{ $sekolah->kode_lembaga ?? 'XXX/YYYY' }}</span>
                            </div>
                        </div>

                        <div class="mt-6 space-y-3 text-sm text-slate-400">
                            <div class="flex items-center">
                                <span class="w-4 h-4 rounded-full bg-yellow-400 mr-3"></span>
                                <span>Kode Klasifikasi (800...)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-4 h-4 rounded-full bg-green-400 mr-3"></span>
                                <span>Nomor Urut (Otomatis)</span>
                            </div>
                            <div class="flex items-center">
                                <span class="w-4 h-4 rounded-full bg-cyan-400 mr-3"></span>
                                <span>Kode Lembaga</span>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>
</body>
</html>