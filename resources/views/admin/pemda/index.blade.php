@extends('layouts.app')
@section('title', 'Profil Pemda')
@section('header_title', 'Profil Pemerintah Daerah')
@section('content')
    <div class="max-w-4xl mx-auto">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-6 py-4 border-b border-slate-600">
                <h2 class="text-white font-bold text-lg flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    Edit Pemerintah Daerah
                </h2>
                <p class="text-gray-500 text-sm">Pengaturan Kop Surat dan Identitas Daerah.</p>
            </div>

            <form action="{{ route('pemda.update') }}" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="col-span-1 flex flex-col items-center">
                        <label class="block text-sm font-bold text-gray-700 mb-3">Logo Daerah</label>

                        <div class="relative group">
                            <div
                                class="w-48 h-48 border-2 border-dashed border-gray-300 rounded-xl flex items-center justify-center bg-gray-50 overflow-hidden relative">
                                <img id="logo-preview"
                                    src="{{ $pemda->logo ? asset('storage/' . $pemda->logo) : 'https://via.placeholder.com/150?text=No+Logo' }}"
                                    class="object-contain h-full w-full p-2" alt="Logo Preview"
                                    onerror="console.log('Gagal memuat: ' + this.src)">

                                <div
                                    class="absolute inset-0 bg-black bg-opacity-40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                    <p class="text-white text-xs font-bold">Ganti Logo</p>
                                </div>
                            </div>

                            <input type="file" name="logo" id="logo-input" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                onchange="previewImage(event)">
                        </div>
                        <p class="text-xs text-gray-500 mt-2 text-center">Klik gambar untuk mengubah.<br>Format: JPG/PNG,
                            Max: 2MB</p>
                    </div>

                    <div class="col-span-1 md:col-span-2 space-y-5">

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pemerintah Daerah</label>
                            <input type="text" name="nama_pemda" value="{{ old('nama_pemda', $pemda->nama_pemda) }}"
                                required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 focus:outline-none transition"
                                placeholder="Contoh: PEMERINTAH KABUPATEN BOGOR">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Kantor Pusat</label>
                            <textarea name="alamat_pemda" rows="4" required
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-slate-500 focus:outline-none transition"
                                placeholder="Alamat lengkap untuk Kop Surat...">{{ old('alamat_pemda', $pemda->alamat_pemda) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Dasar Hukum (Otomatis muncul di
                                SPPD)</label>
                            <div id="dasar-hukum-container" class="space-y-3">
                                @php
                                    $dasarHukum = $pemda->dasar_hukum ?? [];
                                    if (empty($dasarHukum)) {
                                        $dasarHukum = [''];
                                    }
                                @endphp

                                @foreach($dasarHukum as $index => $item)
                                    <div class="flex gap-2 items-center">
                                        <span
                                            class="font-bold text-gray-500 text-sm w-4 text-center">{{ $loop->iteration }}.</span>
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
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function () {
                const output = document.getElementById('logo-preview');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        function addDasarHukum() {
            const container = document.getElementById('dasar-hukum-container');
            const count = container.children.length + 1;

            const div = document.createElement('div');
            div.className = 'flex gap-2 items-center';
            div.innerHTML = `
                <span class="font-bold text-gray-500 text-sm w-4 text-center">${count}.</span>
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