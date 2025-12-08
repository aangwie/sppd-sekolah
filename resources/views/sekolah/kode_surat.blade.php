@extends('layouts.app')
@section('title', 'Kode Surat')
@section('header_title', 'Pengaturan Kode Surat')
@section('content')

<div class="flex h-screen overflow-hidden">
    <div class="flex-1 flex flex-col overflow-hidden relative">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shadow-sm z-10">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 lg:hidden"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg></button>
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
                        <span class="bg-indigo-100 text-indigo-700 p-2 rounded-lg mr-2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg></span>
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
@endsection