@extends('layouts.app')
@section('title', 'Dasar Hukum')
@section('header_title', 'Pengaturan Dasar Hukum')
@section('content')
    <div class="max-w-4xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm">
                {{ session('error') }}
            </div>
        @endif

        {{-- SUPERADMIN: Form Pilih Sekolah --}}
        @if(Auth::user()->role == 'superadmin')
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-purple-700 to-purple-800 px-6 py-4 border-b border-purple-600">
                    <h2 class="text-white font-bold text-lg flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Pilih Sekolah
                    </h2>
                    <p class="text-purple-200 text-sm">Pilih dari dropdown atau masukkan NPSN secara manual.</p>
                </div>

                <form action="{{ route('dasar_hukum.get_sekolah') }}" method="POST" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Dropdown Pilih Sekolah --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih dari Daftar Sekolah</label>
                            <select name="npsn" id="dropdown-npsn"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition"
                                onchange="this.form.submit()">
                                <option value="">-- Pilih Sekolah --</option>
                                @foreach($sekolahs as $s)
                                    <option value="{{ $s->npsn }}" {{ $selectedNpsn == $s->npsn ? 'selected' : '' }}>
                                        {{ $s->nama_sekolah }} ({{ $s->npsn }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Input NPSN Manual --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Atau Masukkan NPSN</label>
                            <div class="flex gap-2">
                                <input type="text" name="npsn_manual" id="manual-npsn" 
                                    placeholder="Contoh: 12345678"
                                    value="{{ $selectedNpsn }}"
                                    class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition">
                                <button type="submit" onclick="document.querySelector('[name=npsn]').value = document.getElementById('manual-npsn').value"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-6 py-3 rounded-lg transition">
                                    Cari
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        {{-- Form Edit Dasar Hukum (tampil jika sekolah sudah dipilih) --}}
        @if($sekolah)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-6 py-4 border-b border-slate-600">
                    <h2 class="text-white font-bold text-lg flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        Dasar Hukum
                    </h2>
                    <p class="text-gray-300 text-sm">{{ $sekolah->nama_sekolah }} (NPSN: {{ $sekolah->npsn }})</p>
                </div>

                <form action="{{ route('dasar_hukum.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="npsn" value="{{ $sekolah->npsn }}">

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Dasar Hukum SPT (Otomatis muncul di SPT & SPPD)</label>
                            <div id="dasar-hukum-container" class="space-y-3">
                                @php
                                    $dasarHukum = $sekolah->dasar_hukum ?? [];
                                    if (empty($dasarHukum)) {
                                        $dasarHukum = [''];
                                    }
                                @endphp

                                @foreach($dasarHukum as $index => $item)
                                    <div class="flex gap-2 items-center">
                                        <span class="font-bold text-gray-500 text-sm w-6 text-center">{{ $loop->iteration }}.</span>
                                        <input type="text" name="dasar_hukum[]" value="{{ $item }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-slate-500 focus:outline-none transition text-sm"
                                            placeholder="Isi Dasar Hukum...">
                                        <button type="button" onclick="removeDasarHukum(this)"
                                            class="text-red-500 hover:text-red-700 p-1">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addDasarHukum()"
                                class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Tambah Baris
                            </button>
                        </div>

                        <div class="pt-4 flex justify-end">
                            <button type="submit"
                                class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @elseif(Auth::user()->role == 'admin_sekolah')
            {{-- Admin sekolah tapi sekolah tidak ditemukan --}}
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-6 rounded shadow-sm">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                    <div>
                        <p class="font-bold">Sekolah Tidak Ditemukan</p>
                        <p class="text-sm">Data sekolah dengan NPSN <strong>{{ Auth::user()->npsn }}</strong> belum terdaftar. Hubungi Administrator.</p>
                    </div>
                </div>
            </div>
        @else
            {{-- Superadmin belum pilih sekolah --}}
            <div class="bg-blue-50 border border-blue-200 text-blue-700 p-6 rounded-xl">
                <div class="flex items-center">
                    <svg class="w-8 h-8 mr-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <p class="font-bold text-lg">Pilih Sekolah Terlebih Dahulu</p>
                        <p class="text-sm">Gunakan dropdown atau masukkan NPSN di atas untuk memilih sekolah yang akan diubah dasar hukumnya.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        function addDasarHukum() {
            const container = document.getElementById('dasar-hukum-container');
            const count = container.children.length + 1;

            const div = document.createElement('div');
            div.className = 'flex gap-2 items-center';
            div.innerHTML = `
                <span class="font-bold text-gray-500 text-sm w-6 text-center">${count}.</span>
                <input type="text" name="dasar_hukum[]" value=""
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-slate-500 focus:outline-none transition text-sm"
                    placeholder="Isi Dasar Hukum...">
                <button type="button" onclick="removeDasarHukum(this)" class="text-red-500 hover:text-red-700 p-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            `;
            container.appendChild(div);
        }

        function removeDasarHukum(btn) {
            const container = document.getElementById('dasar-hukum-container');
            if (container.children.length > 1) {
                btn.parentElement.remove();
                // Re-numbering
                Array.from(container.children).forEach((child, index) => {
                    child.querySelector('span').innerText = (index + 1) + '.';
                });
            }
        }
    </script>

@endsection
