<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Jabatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style> body { font-family: sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-xl font-bold mb-4 text-blue-600">Edit Nama Jabatan</h2>
        
        <form action="{{ route('master.jabatan.update', $jabatan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jabatan</label>
                <input type="text" name="nama_jabatan" value="{{ $jabatan->nama_jabatan }}" required 
                    class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('master.index') }}" class="px-4 py-2 text-gray-500 hover:bg-gray-100 rounded-lg">Batal</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>