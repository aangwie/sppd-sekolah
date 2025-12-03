<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Golongan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-teal-600">Edit Nama Golongan</h2>
        
        <form action="{{ route('master.golongan.update', $golongan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Golongan</label>
                <input type="text" name="nama_golongan" value="{{ $golongan->nama_golongan }}" required 
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-teal-500 focus:outline-none">
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('master.index') }}" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>