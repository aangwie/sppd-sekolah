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

        {{-- SUPERADMIN: Form Pilih Sekolah & Tahun Anggaran --}}
        @if(Auth::user()->role == 'superadmin')
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6">
                <div class="bg-gradient-to-r from-purple-700 to-purple-800 px-6 py-4 border-b border-purple-600">
                    <h2 class="text-white font-bold text-lg flex items-center">
                        <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Pilih Sekolah & Tahun Anggaran
                    </h2>
                    <p class="text-purple-200 text-sm">Pilih sekolah dan tahun anggaran untuk mengatur dasar hukum yang berlaku.</p>
                </div>

                <form action="{{ route('dasar_hukum.get_sekolah') }}" method="POST" class="p-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Dropdown Pilih Sekolah --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Sekolah</label>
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
                            <label class="block text-sm font-bold text-gray-700 mb-2">Atau NPSN Manual</label>
                            <div class="flex gap-2">
                                <input type="text" name="npsn_manual" id="manual-npsn" 
                                    placeholder="Contoh: 12345678"
                                    value="{{ $selectedNpsn }}"
                                    class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition">
                                <button type="submit" onclick="document.querySelector('[name=npsn]').value = document.getElementById('manual-npsn').value"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold px-4 py-3 rounded-lg transition">
                                    Cari
                                </button>
                            </div>
                        </div>

                        {{-- Dropdown Tahun Anggaran --}}
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Anggaran</label>
                            <select name="tahun" id="dropdown-tahun"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition font-semibold text-gray-800"
                                onchange="this.form.submit()">
                                @foreach($tahunList as $thn)
                                    <option value="{{ $thn }}" {{ $selectedTahun == $thn ? 'selected' : '' }}>
                                        Tahun {{ $thn }} {{ $thn == date('Y') ? '(Tahun Berjalan)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        @else
            {{-- ADMIN SEKOLAH: Bar Pemilih Tahun Anggaran --}}
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden mb-6 p-5 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <h3 class="font-bold text-gray-800 text-base flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Pilih Tahun Anggaran
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Atur dasar hukum khusus untuk tahun anggaran yang dipilih.</p>
                </div>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <label for="admin-tahun-select" class="text-sm font-semibold text-gray-700 whitespace-nowrap">Tahun:</label>
                    <select id="admin-tahun-select"
                        onchange="window.location.href = '{{ route('dasar_hukum.index') }}?tahun=' + this.value"
                        class="border border-gray-300 rounded-lg px-4 py-2 text-sm font-bold text-blue-700 bg-blue-50 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                        @foreach($tahunList as $thn)
                            <option value="{{ $thn }}" {{ $selectedTahun == $thn ? 'selected' : '' }}>
                                Tahun {{ $thn }} {{ $thn == date('Y') ? '(Tahun Berjalan)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        {{-- Form Edit Dasar Hukum (tampil jika sekolah sudah dipilih) --}}
        @if($sekolah)
            <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-6 py-4 border-b border-slate-600 flex flex-col sm:flex-row justify-between sm:items-center gap-2">
                    <div>
                        <h2 class="text-white font-bold text-lg flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            Dasar Hukum Sekolah
                        </h2>
                        <p class="text-gray-300 text-sm">{{ $sekolah->nama_sekolah }} (NPSN: {{ $sekolah->npsn }})</p>
                    </div>
                    <div class="bg-blue-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold self-start sm:self-auto flex items-center gap-1.5 shadow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Tahun Anggaran: {{ $selectedTahun }}
                    </div>
                </div>

                <form action="{{ route('dasar_hukum.update') }}" method="POST" class="p-8">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="npsn" value="{{ $sekolah->npsn }}">
                    <input type="hidden" name="tahun_anggaran" value="{{ $selectedTahun }}">

                    <div class="space-y-5">
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg text-xs text-blue-800 mb-4">
                            <strong>Catatan:</strong> Dasar hukum di bawah ini berlaku untuk <strong>Tahun Anggaran {{ $selectedTahun }}</strong> dan akan dicetak otomatis pada Surat Perintah Tugas (SPT) dan SPPD yang menggunakan Tahun Anggaran {{ $selectedTahun }}.
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Daftar Dasar Hukum (Tahun Anggaran {{ $selectedTahun }})
                            </label>
                            <div id="dasar-hukum-container" class="space-y-3">
                                @php
                                    $items = $dasarHukumList;
                                    if (empty($items)) {
                                        $items = [''];
                                    }
                                @endphp

                                @foreach($items as $index => $item)
                                    <div class="flex gap-2 items-center">
                                        <span class="font-bold text-gray-500 text-sm w-6 text-center">{{ $loop->iteration }}.</span>
                                        <input type="text" name="dasar_hukum[]" value="{{ $item }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-slate-500 focus:outline-none transition text-sm"
                                            placeholder="Contoh: Peraturan Daerah Nomor ... tentang APBD Tahun Anggaran {{ $selectedTahun }}">
                                        <button type="button" onclick="removeDasarHukum(this)"
                                            title="Hapus baris"
                                            class="text-red-500 hover:text-red-700 p-1.5 transition">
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
                                class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-semibold flex items-center transition">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Tambah Baris
                            </button>
                        </div>

                        <div class="pt-4 flex justify-between items-center border-t border-gray-100">
                            <span class="text-xs text-gray-500">
                                Menyimpan untuk Tahun Anggaran: <strong>{{ $selectedTahun }}</strong>
                            </span>
                            <button type="submit"
                                class="bg-slate-800 hover:bg-slate-900 text-white font-bold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-0.5">
                                Simpan Dasar Hukum (Tahun {{ $selectedTahun }})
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
                        <p class="text-sm">Gunakan dropdown atau masukkan NPSN di atas untuk memilih sekolah yang akan diatur dasar hukumnya.</p>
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
                    class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-slate-500 focus:outline-none transition text-sm"
                    placeholder="Contoh: Peraturan Daerah Nomor ... tentang APBD Tahun Anggaran {{ $selectedTahun }}">
                <button type="button" onclick="removeDasarHukum(this)" title="Hapus baris" class="text-red-500 hover:text-red-700 p-1.5 transition">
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
