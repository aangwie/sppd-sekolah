@extends('layouts.app')

@section('title', 'Arsip SPPD')
@section('header_title', 'Daftar SPPD')

@section('content')

    <div class="flex-1 flex flex-col overflow-hidden">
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

                <a href="{{ route('sppd.create', isset($sekolahContext) ? ['npsn' => $sekolahContext->npsn] : []) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow flex items-center transition transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Buat Surat Baru
                </a>
            </div>
        </header>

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

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="text-lg font-semibold text-gray-800">Data Surat Perintah Perjalanan Dinas</div>
                </div>
                
                <div class="overflow-x-auto">
                    <table id="sppdTable" class="stripe hover row-border order-column text-sm text-left">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 uppercase text-xs leading-normal">
                                <th class="py-3 px-6 text-left" style="display:none;">ID</th>
                                <th class="py-3 px-6 text-left">Nomor Surat</th>
                                <th class="py-3 px-6 text-left">Pegawai Ditugaskan</th>
                                <th class="py-3 px-6 text-left">Tujuan</th>
                                <th class="py-3 px-6 text-left">Tanggal</th>
                                <th class="py-3 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm">
                            @forelse($sppds as $sppd)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                                    <td class="py-3 px-6 whitespace-nowrap" style="display:none;">{{ $sppd->id }}</td>
                                    <td class="py-3 px-6 font-bold text-gray-800 whitespace-nowrap">
                                        {{ $sppd->nomor_surat }}
                                    </td>

                                    <td class="py-3 px-6">
                                        <div class="flex flex-col gap-1">
                                            @forelse($sppd->pegawais as $pgw)
                                                <div class="py-1">
                                                    <div class="text-gray-900 font-medium">{{ $pgw->nama_pegawai }}</div>
                                                    <div class="text-xs text-gray-500">NIP: {{ $pgw->nip ?? '-' }}</div>
                                                </div>
                                            @empty
                                                <span class="text-red-400 italic text-xs">Data tidak ditemukan</span>
                                            @endforelse
                                        </div>
                                    </td>

                                    <td class="py-3 px-6">
                                        <div class="text-gray-900 font-medium">{{ $sppd->tempat_tujuan }}</div>
                                        <div class="text-xs text-gray-500 mt-1 max-w-xs">
                                            {{ Str::limit($sppd->maksud_tujuan, 50) }}
                                        </div>
                                    </td>

                                    <td class="py-3 px-6 whitespace-nowrap">
                                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                            {{ \Carbon\Carbon::parse($sppd->tanggal_berangkat)->format('d M') }} - 
                                            {{ \Carbon\Carbon::parse($sppd->tanggal_kembali)->format('d M Y') }}
                                        </span>
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ $sppd->lama_hari }} Hari
                                        </div>
                                    </td>

                                    <td class="py-3 px-6 text-center">
                                        <div class="flex item-center justify-center space-x-1">

                                            <a href="{{ route('sppd.print', $sppd->id) }}" target="_blank"
                                                class="w-8 h-8 mx-1 flex items-center justify-center rounded-full bg-blue-600 text-white hover:bg-blue-700 transition transform hover:scale-110"
                                                title="Cetak PDF">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                                    </path>
                                                </svg>
                                            </a>

                                            <a href="{{ route('sppd.edit', $sppd->id) }}"
                                                class="w-8 h-8 mx-1 flex items-center justify-center rounded-full bg-yellow-500 text-white hover:bg-yellow-600 transition transform hover:scale-110"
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
                                                <button type="submit"
                                                    class="w-8 h-8 mx-1 flex items-center justify-center rounded-full bg-red-600 text-white hover:bg-red-700 transition transform hover:scale-110"
                                                    title="Hapus">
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
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            <p class="text-base font-medium">Belum ada surat perjalanan dinas.</p>
                                            <a href="{{ route('sppd.create', isset($sekolahContext) ? ['npsn' => $sekolahContext->npsn] : []) }}"
                                                class="mt-3 text-blue-600 hover:underline text-sm">Buat surat pertama Anda</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- DataTables CSS & JS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.tailwindcss.css">

    <style>
        /* Custom styling for DataTables Tailwind */
        .dt-container {
            font-family: inherit;
        }
        
        .dt-container .dt-pagination {
            padding: 1rem;
        }
        
        .dt-container .dt-pagination .dt-paging-button {
            padding: 0.5rem 1rem;
            margin: 0 2px;
            border-radius: 0.375rem;
        }
        
        .dt-container .dt-pagination .dt-paging-button.current {
            background-color: #3b82f6 !important;
            color: white !important;
        }
        
        .dt-container .dt-length select,
        .dt-container .dt-search input {
            border-radius: 0.375rem;
            border: 1px solid #d1d5db;
            padding: 0.375rem 0.75rem;
        }
        
        .dt-container .dt-length select:focus,
        .dt-container .dt-search input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 1px #3b82f6;
            outline: none;
        }
        
        /* Table styling */
        .table stripe > tbody > tr.odd > * {
            background-color: #f9fafb;
        }
        
        .table stripe > tbody > tr.even > * {
            background-color: #ffffff;
        }
        
        .table stripe > tbody > tr.odd:hover > * {
            background-color: #f3f4f6;
        }
        
        .table stripe > tbody > tr.even:hover > * {
            background-color: #f9fafb;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.tailwindcss.js"></script>
    <script>
        $(document).ready(function () {
            $('#sppdTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                    infoFiltered: "(disaring dari _MAX_ total data)",
                    zeroRecords: "Tidak ada data yang cocok ditemukan",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                },
                order: [[0, 'desc']],
                columnDefs: [
                    { orderable: false, targets: 5 },
                    { visible: false, targets: 0 }
                ]
            });
        });
    </script>

@endsection