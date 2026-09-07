@extends('layouts.app')

@section('title', 'Arsip SPPD')
@section('header_title', 'Daftar SPPD')

@section('content')

    <div class="flex-1 flex flex-col overflow-hidden" x-data="{ openYearModal: false }">
        <header
            class="bg-white border-b border-gray-200 px-6 py-4 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-800">Arsip SPPD</h1>
                @if(isset($sekolahContext))
                    <p class="text-sm text-blue-600 font-medium mt-1">
                        Sekolah: {{ $sekolahContext->nama_sekolah }} ({{ $sekolahContext->npsn }})
                    </p>
                @endif
            </div>

            <div class="flex gap-3">
                @if(isset($sekolahContext))
                    <a href="{{ route('sekolah.index') }}"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 rounded-lg font-medium shadow-sm transition">
                        &larr; Data Sekolah
                    </a>
                @endif

                <button type="button" @click="openYearModal = true"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow flex items-center transition transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Buat Surat Baru
                </button>
            </div>
        </header>

        <!-- Modal Pilih Tahun Anggaran SPPD -->
        <div x-show="openYearModal" 
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            
            <div @click.away="openYearModal = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden border border-gray-100">
                
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-5 text-white">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white/10 rounded-xl">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold">Pilih Tahun Anggaran</h3>
                                <p class="text-xs text-blue-100">Tetapkan dasar hukum untuk SPPD ini</p>
                            </div>
                        </div>
                        <button type="button" @click="openYearModal = false" class="text-blue-200 hover:text-white transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <form action="{{ route('sppd.create') }}" method="GET" class="p-6">
                    @if(isset($sekolahContext))
                        <input type="hidden" name="npsn" value="{{ $sekolahContext->npsn }}">
                    @endif

                    <div class="mb-5">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Anggaran Surat</label>
                        <select name="tahun_anggaran" required
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 font-semibold text-gray-800 bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:bg-white focus:outline-none transition">
                            @foreach($tahunList as $thn)
                                <option value="{{ $thn }}" {{ $thn == date('Y') ? 'selected' : '' }}>
                                    Tahun Anggaran {{ $thn }} {{ $thn == date('Y') ? '(Tahun Berjalan)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                            Dasar Hukum pada SPT & SPPD akan otomatis mengikuti data yang telah diatur pada Tahun Anggaran tersebut.
                        </p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="openYearModal = false"
                            class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 font-semibold text-sm transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-md hover:shadow-lg transition flex items-center gap-1.5">
                            <span>Lanjutkan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">

            @if(session('success'))
                <div
                    class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white rounded-xl shadow border border-gray-200 p-6">
                <table id="sppdTable" class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-100 text-xs uppercase font-bold text-gray-700">
                        <tr>
                            <th class="px-6 py-4 border-b border-gray-300" style="display:none;">ID</th>
                            <th class="px-6 py-4 border-b border-gray-300">Nomor Surat</th>
                            <th class="px-6 py-4 border-b border-gray-300">Pegawai Ditugaskan</th>
                            <th class="px-6 py-4 border-b border-gray-300">Tujuan</th>
                            <th class="px-6 py-4 border-b border-gray-300">Tanggal</th>
                            <th class="px-6 py-4 border-b border-gray-300 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sppds as $sppd)
                            <tr class="bg-white hover:bg-gray-50 transition">
                                <td style="display:none;">{{ $sppd->id }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800 align-top border-b border-gray-200">
                                    <div>{{ $sppd->nomor_surat }}</div>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            TA {{ $sppd->tahun_anggaran ?? \Carbon\Carbon::parse($sppd->tanggal_surat)->year }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top border-b border-gray-200">
                                    <div class="flex flex-col gap-2">
                                        @forelse($sppd->pegawais as $pgw)
                                            <div class="pb-1">
                                                <div class="text-gray-900 font-medium">{{ $pgw->nama_pegawai }}</div>
                                                <div class="text-xs text-gray-500">NIP: {{ $pgw->nip ?? '-' }}</div>
                                            </div>
                                        @empty
                                            <span class="text-red-400 italic text-xs">Data tidak ditemukan</span>
                                        @endforelse
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top border-b border-gray-200">
                                    <div class="text-gray-900 font-medium">{{ $sppd->tempat_tujuan }}</div>
                                    <div class="text-xs text-gray-500 mt-1 max-w-xs">
                                        {{ Str::limit($sppd->maksud_tujuan, 50) }}
                                    </div>
                                </td>

                                <td class="px-6 py-4 align-top whitespace-nowrap border-b border-gray-200">
                                    <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-xs font-semibold border border-blue-100">
                                        {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->format('d M') }} -
                                        {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->format('d M Y') }}
                                    </span>
                                    <div class="text-[10px] text-gray-400 mt-1 text-center">
                                        {{ $sppd->lama_hari }} Hari
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-center align-top border-b border-gray-200">
                                    <div class="flex items-center justify-center space-x-2">

                                        <a href="{{ route('sppd.print', $sppd->id) }}" target="_blank"
                                            class="bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 shadow-sm transition"
                                            title="Cetak PDF">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                </path>
                                            </svg>
                                        </a>

                                        <a href="{{ route('sppd.edit', $sppd->id) }}"
                                            class="bg-yellow-500 text-white p-2 rounded-lg hover:bg-yellow-600 shadow-sm transition"
                                            title="Edit Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>

                                        <form action="{{ route('sppd.destroy', $sppd->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus surat ini? Data tidak bisa dikembalikan.')">
                                            @csrf @method('DELETE')
                                            <button
                                                class="bg-red-600 text-white p-2 rounded-lg hover:bg-red-700 shadow-sm transition"
                                                title="Hapus Permanen">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <p class="text-sm font-medium">Belum ada surat perjalanan dinas.</p>
                                        <button type="button" @click="openYearModal = true"
                                            class="mt-2 text-blue-600 hover:underline text-xs">Buat surat pertama Anda</button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.tailwindcss.css">

    <style>
        /* Memaksa mode terang (light mode) agar selaras dengan desain aplikasi */
        .dt-container select,
        .dt-container input {
            background-color: #ffffff !important;
            color: #374151 !important;
            border-color: #d1d5db !important;
        }

        .dt-container select:focus,
        .dt-container input:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 1px #3b82f6 !important;
            outline: none !important;
        }

        /* Gaya khusus untuk tombol Pagination bawaan Tailwind */
        .dt-paging-button {
            background-color: #ffffff !important;
            color: #374151 !important;
            border-color: #d1d5db !important;
        }

        .dt-paging-button:hover:not(.current):not(.disabled):not([disabled]) {
            background-color: #f3f4f6 !important;
        }

        .dt-paging-button.current {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            border-color: #3b82f6 !important;
            z-index: 10 !important;
        }

        .dt-paging-button.disabled, .dt-paging-button[disabled] {
            background-color: #f9fafb !important;
            color: #9ca3af !important;
        }

        /* Mencegah styling Dark Mode bawaan DataTables merusak header dan isi tabel */
        table.dataTable thead th,
        table.dataTable tbody td {
            color: inherit !important;
        }
        
        /* Memaksa semua baris tabel menjadi putih seragam (Menghapus efek zebra gelap) */
        table.dataTable tbody tr > * {
            background-color: #ffffff !important;
            box-shadow: none !important;
        }
        
        /* Mengembalikan efek hover yang hilang akibat override di atas */
        table.dataTable tbody tr:hover > * {
            background-color: #f9fafb !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.tailwindcss.js"></script>
    <script>
        $(document).ready(function () {
            $('#sppdTable').DataTable({
                stripeClasses: [], // Nonaktifkan zebra striping
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang cocok ditemukan"
                },
                order: [[0, 'desc']], // Urutkan berdasarkan ID (kolom pertama) descending
                columnDefs: [
                    { orderable: false, targets: 5 }, // Disable sorting on Action column
                    { visible: false, targets: 0 } // Sembunyikan kolom ID
                ]
            });
        });
    </script>

@endsection