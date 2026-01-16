@extends('layouts.app')
@section('title', 'Data Seluruh Sekolah')
@section('header_title', 'Data Sekolah Terdaftar')
@section('content')
    <div class="flex items-center gap-3">
        <span class="text-sm text-gray-500 hidden sm:block">Total Sekolah:</span>
        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full border border-blue-200">
            {{ $sekolahs->count() }} Unit
        </span>
    </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">

        @if(session('success'))
            <div
                class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-md shadow-sm flex items-start animate-fade-in-down">
                <svg class="h-5 w-5 text-green-400 mr-2 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <h3 class="text-sm font-medium text-green-800">Berhasil!</h3>
                    <div class="text-sm text-green-700 mt-1">{{ session('success') }}</div>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="p-5 border-b border-gray-100 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div class="relative max-w-sm w-full">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <input type="text"
                        class="pl-10 w-full text-sm border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 p-2.5 bg-gray-50"
                        placeholder="Cari Nama Sekolah atau NPSN...">
                </div>

            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 font-semibold">
                        <tr>
                            <th scope="col" class="px-6 py-4 w-16">No</th>
                            <th scope="col" class="px-6 py-4">Identitas Sekolah</th>
                            <th scope="col" class="px-6 py-4">NPSN</th>
                            <th scope="col" class="px-6 py-4">Kontak & Akun</th>
                            <th scope="col" class="px-6 py-4 text-center w-32">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($sekolahs as $index => $sekolah)
                            <tr class="bg-white hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $index + 1 }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900 text-base mb-1">{{ $sekolah->nama_sekolah }}</div>
                                    <div class="text-xs text-gray-500 max-w-xs leading-relaxed">
                                        {{ Str::limit($sekolah->alamat_sekolah, 60) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-indigo-100 text-indigo-700 py-1 px-3 rounded-md text-xs font-bold font-mono">
                                        {{ $sekolah->npsn }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2 mb-1">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                        <span class="text-gray-700">{{ $sekolah->email_sekolah ?? '-' }}</span>
                                    </div>
                                    <div class="text-xs text-gray-400 pl-6">Registered:
                                        {{ $sekolah->created_at->format('d M Y') }}</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('sppd.index', ['npsn' => $sekolah->npsn]) }}"
                                            class="p-2 text-blue-600 hover:text-blue-800 bg-blue-100 hover:bg-blue-200 rounded-lg transition"
                                            title="Kelola SPPD">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                        </a>

                                        <a href="{{ route('sekolah.edit', $sekolah->id) }}"
                                            class="p-2 text-yellow-600 hover:text-yellow-800 bg-yellow-100 hover:bg-yellow-200 rounded-lg transition"
                                            title="Edit Data">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>

                                        {{-- Reset Password Button --}}
                                        <button type="button" 
                                            @click="$dispatch('open-reset-modal', { id: {{ $sekolah->id }}, nama: '{{ $sekolah->nama_sekolah }}' })"
                                            class="p-2 text-purple-600 hover:text-purple-800 bg-purple-100 hover:bg-purple-200 rounded-lg transition"
                                            title="Reset Password">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z">
                                                </path>
                                            </svg>
                                        </button>

                                        <form action="{{ route('sekolah.destroy', $sekolah->id) }}" method="POST"
                                            onsubmit="return confirm('PERINGATAN KERAS:\n\nMenghapus Sekolah {{ $sekolah->nama_sekolah }} akan menghapus seluruh data terkait:\n- Akun Admin Sekolah\n- Data Pegawai\n- Data SPPD\n\nTindakan ini tidak dapat dibatalkan. Lanjutkan?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-red-600 hover:text-red-800 bg-red-100 hover:bg-red-200 rounded-lg transition"
                                                title="Hapus Permanen">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                <td colspan="5" class="px-6 py-12 text-center bg-gray-50">
                                    <div class="flex flex-col items-center justify-center">
                                        <div class="bg-gray-100 p-4 rounded-full mb-3">
                                            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                </path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-500 font-medium">Belum ada sekolah yang terdaftar.</p>
                                        <p class="text-gray-400 text-sm mt-1">Sekolah baru akan muncul di sini setelah melakukan
                                            registrasi.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
                <span class="text-xs text-gray-500">Menampilkan seluruh data sekolah.</span>
            </div>
        </div>

    </main>

    {{-- Reset Password Modal --}}
    <div x-data="{ 
            open: false, 
            sekolahId: null, 
            sekolahNama: '',
            newPassword: '',
            confirmPassword: ''
         }"
         @open-reset-modal.window="open = true; sekolahId = $event.detail.id; sekolahNama = $event.detail.nama; newPassword = ''; confirmPassword = '';"
         x-show="open"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        {{-- Backdrop --}}
        <div x-show="open" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div x-show="open"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     @click.outside="open = false"
                     class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                    
                    {{-- Header --}}
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 px-6 py-4">
                        <h3 class="text-lg font-bold text-white flex items-center">
                            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            Reset Password Admin Sekolah
                        </h3>
                        <p class="text-purple-200 text-sm mt-1" x-text="sekolahNama"></p>
                    </div>

                    {{-- Body --}}
                    <form :action="'/sekolah/' + sekolahId + '/reset-password'" method="POST" class="p-6">
                        @csrf
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Password Baru</label>
                                <input type="password" name="new_password" x-model="newPassword" required minlength="6"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition"
                                    placeholder="Minimal 6 karakter">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Konfirmasi Password</label>
                                <input type="password" name="new_password_confirmation" x-model="confirmPassword" required minlength="6"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:outline-none transition"
                                    placeholder="Ulangi password baru">
                            </div>

                            <div x-show="newPassword && confirmPassword && newPassword !== confirmPassword" 
                                 class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 rounded text-sm">
                                Password tidak cocok!
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="mt-6 flex justify-end gap-3">
                            <button type="button" @click="open = false"
                                class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition">
                                Batal
                            </button>
                            <button type="submit" 
                                :disabled="!newPassword || !confirmPassword || newPassword !== confirmPassword"
                                :class="{'opacity-50 cursor-not-allowed': !newPassword || !confirmPassword || newPassword !== confirmPassword}"
                                class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-bold transition">
                                Reset Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('error'))
    <script>
        alert('{{ session('error') }}');
    </script>
    @endif

@endsection