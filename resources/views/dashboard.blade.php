<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi SPPD</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800" x-data="{ sidebarOpen: false }">

    <div class="flex h-screen overflow-hidden">

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity
            class="fixed inset-0 z-20 bg-black bg-opacity-50 lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transition-transform duration-300 ease-in-out lg:static lg:translate-x-0 shadow-xl flex flex-col">

            <div class="flex items-center justify-center h-20 border-b border-slate-700 bg-slate-900/50">
                <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-cyan-300">
                    E-SPT & SPPD
                </h1>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Utama</p>
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 bg-blue-600 text-white rounded-xl shadow-lg shadow-blue-500/30 transition-all">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard
                </a>

                @if(Auth::user()->role == 'superadmin')
                <div class="mt-6">
                    <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Superadmin</p>

                    <a href="{{ route('sekolah.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Data Sekolah
                    </a>
                    <a href="{{ route('master.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        Master Data (Ref)
                    </a>
                    <a href="{{ route('pemda.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all {{ request()->routeIs('pemda.*') ? 'bg-blue-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        Profil Pemda (Kop)
                    </a>
                    <a href="{{ route('smtp.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all {{ request()->routeIs('smtp.*') ? 'bg-blue-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Setting Email (SMTP)
                    </a>
                    <a href="{{ route('superadmin.profile') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all {{ request()->routeIs('superadmin.profile') ? 'bg-gray-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                        </svg>
                        Ganti Password Admin
                    </a>
                    <a href="{{ route('app.update.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all {{ request()->routeIs('app.update.*') ? 'bg-blue-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Update Aplikasi (Git)
                    </a>
                </div>
                @endif

                @if(Auth::user()->role == 'admin_sekolah')
                <div class="mt-6">
                    <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Administrasi</p>

                    <a href="{{ route('sppd.index') }}"
                        class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all {{ request()->routeIs('sppd.*') ? 'bg-cyan-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Buat SPPD (Surat)
                    </a>
                    <a href="{{ route('kode_surat.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-700 hover:text-white rounded-xl transition-all {{ request()->routeIs('kode_surat.*') ? 'bg-indigo-600 text-white shadow-lg' : '' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                        </svg>
                        Kode Surat
                    </a>
                    <a href="{{ route('pegawai.index') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Data Pegawai
                    </a>

                    <a href="{{ route('sekolah.profile') }}" class="flex items-center px-4 py-3 text-slate-300 hover:bg-slate-800 hover:text-white rounded-xl transition-all">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        Pengaturan Sekolah
                    </a>
                </div>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-700 bg-slate-900/30">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center py-2 px-4 text-xs font-semibold text-red-400 bg-red-900/20 hover:bg-red-900/40 rounded-lg transition border border-red-900/30">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden relative">

            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-100 shadow-sm z-10">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <div>
                        <h2 class="text-xl font-bold text-gray-800 tracking-tight">Dashboard</h2>

                        @if(Auth::user()->role == 'admin_sekolah' && Auth::user()->sekolah)
                        <p class="text-xs font-semibold text-blue-600 flex items-center mt-0.5 animate-fade-in-down">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            {{ Auth::user()->sekolah->nama_sekolah }}
                        </p>
                        @elseif(Auth::user()->role == 'superadmin')
                        <p class="text-xs text-purple-600 font-semibold mt-0.5">Mode Administrator Pusat</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex flex-col items-end">
                        <span class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] text-gray-400 uppercase tracking-wide font-bold">{{ Auth::user()->role == 'superadmin' ? 'Superadmin' : 'NPSN: '. Auth::user()->npsn }}</span>
                    </div>
                    <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold shadow-md border-2 border-white">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">

                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-8 text-white shadow-xl mb-8 relative overflow-hidden group">
                    <div class="absolute right-0 top-0 h-full w-1/2 bg-white opacity-5 transform skew-x-12 translate-x-10 pointer-events-none transition group-hover:translate-x-5"></div>
                    <div class="absolute -bottom-10 right-10 opacity-10 pointer-events-none">
                        <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <h3 class="text-3xl font-extrabold mb-2 tracking-tight">
                            Halo, {{ Str::before(Auth::user()->name, ' ') }}! 👋
                        </h3>

                        @if(Auth::user()->role == 'admin_sekolah' && Auth::user()->sekolah)
                        <div class="max-w-2xl mt-3">
                            <p class="text-blue-100 text-lg leading-relaxed">
                                Selamat datang di Panel Administrasi SPPD. Anda sedang mengelola data untuk instansi:
                            </p>
                            <div class="mt-2 inline-block bg-white/10 backdrop-blur-sm border border-white/20 rounded-lg px-4 py-2">
                                <p class="font-bold text-white text-lg">{{ Auth::user()->sekolah->nama_sekolah }}</p>
                                <p class="text-xs text-blue-200 mt-1 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    {{ Str::limit(Auth::user()->sekolah->alamat_sekolah, 80) }}
                                </p>
                            </div>
                        </div>
                        @else
                        <p class="text-blue-100 max-w-xl text-lg mt-2">
                            Selamat datang di Panel Superadmin. Anda memiliki kontrol penuh atas Master Data, Data Sekolah, dan Pengguna Sistem.
                        </p>
                        @endif

                        <div class="mt-8 flex gap-3">
                            @if(Auth::user()->role == 'admin_sekolah')
                            <a href="{{ route('sppd.index') }}" class="px-5 py-2.5 bg-white text-blue-700 font-bold rounded-lg shadow-lg hover:bg-gray-50 hover:scale-105 transition transform text-sm flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Buat Surat Baru
                            </a>
                            <a href="{{ route('sekolah.profile') }}" class="px-5 py-2.5 bg-blue-800 bg-opacity-40 text-white font-semibold rounded-lg hover:bg-opacity-60 transition text-sm backdrop-blur-sm border border-white/20">
                                Update Profil
                            </a>
                            @else
                            <a href="{{ route('sekolah.index') }}" class="px-5 py-2.5 bg-white text-blue-700 font-bold rounded-lg shadow-lg hover:bg-gray-50 transition text-sm">
                                Kelola Sekolah
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">

                    <div class="bg-gradient-to-br from-blue-600 to-cyan-500 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                        <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                        </div>

                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <h4 class="text-blue-100 text-xs font-bold uppercase tracking-wider">
                                    {{ Auth::user()->role == 'superadmin' ? 'Total Sekolah' : 'Total Surat' }}
                                </h4>
                                <span class="text-3xl font-extrabold mt-2 block">
                                    {{ $jumlah_surat }}
                                </span>
                                <p class="text-xs text-blue-100 mt-2 bg-white/20 inline-block px-2 py-1 rounded">
                                    Data Tahun {{ date('Y') }}
                                </p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-purple-600 to-pink-500 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                        <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                            </svg>
                        </div>

                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <h4 class="text-purple-100 text-xs font-bold uppercase tracking-wider">
                                    {{ Auth::user()->role == 'superadmin' ? 'Total Pegawai' : 'Pegawai Terdaftar' }}
                                </h4>
                                <span class="text-3xl font-extrabold mt-2 block">
                                    {{ $jumlah_pegawai }}
                                </span>
                                <p class="text-xs text-purple-100 mt-2 bg-white/20 inline-block px-2 py-1 rounded">
                                    ASN & Non-ASN
                                </p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-orange-500 to-yellow-400 rounded-2xl p-6 shadow-lg text-white relative overflow-hidden group hover:scale-[1.02] transition-transform duration-300">
                        <div class="absolute right-0 top-0 opacity-10 transform translate-x-2 -translate-y-2">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2.25a3 3 0 013 3v1h2a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h1zm5-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                            </svg>
                        </div>

                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <h4 class="text-orange-100 text-xs font-bold uppercase tracking-wider">
                                    {{ Auth::user()->role == 'superadmin' ? 'Master Jabatan' : 'Jabatan Terisi' }}
                                </h4>
                                <span class="text-3xl font-extrabold mt-2 block">
                                    {{ $jumlah_jabatan }}
                                </span>
                                <p class="text-xs text-orange-100 mt-2 bg-white/20 inline-block px-2 py-1 rounded">
                                    Variasi Jabatan
                                </p>
                            </div>
                            <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

</body>

</html>