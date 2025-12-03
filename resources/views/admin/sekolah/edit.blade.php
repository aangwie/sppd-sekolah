<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Sekolah - Superadmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 p-8 flex justify-center">

    <div class="w-full max-w-2xl bg-white rounded-xl shadow-lg p-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit Data Sekolah</h2>
        
        <form action="{{ route('sekolah.update', $sekolah->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NPSN (Tidak dapat diubah)</label>
                <input type="text" value="{{ $sekolah->npsn }}" disabled class="w-full bg-gray-200 text-gray-600 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none cursor-not-allowed">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Sekolah</label>
                <input type="text" name="nama_sekolah" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" required class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Sekolah</label>
                <input type="email" name="email_sekolah" value="{{ old('email_sekolah', $sekolah->email_sekolah) }}" class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Alamat Lengkap</label>
                <textarea name="alamat_sekolah" rows="3" required class="w-full bg-gray-50 text-gray-700 border border-gray-300 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-blue-500">{{ old('alamat_sekolah', $sekolah->alamat_sekolah) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('sekolah.index') }}" class="text-gray-500 hover:text-gray-700 font-medium">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</body>
</html>