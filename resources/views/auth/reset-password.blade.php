<!DOCTYPE html>
<html lang="id">
<head>
    <title>Buat Password Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body{font-family:'Inter',sans-serif;}</style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md border-t-4 border-purple-600">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Password Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 text-sm rounded">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" required class="w-full border-gray-300 rounded-lg px-4 py-2 border bg-gray-50" placeholder="Masukkan email Anda kembali">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="password" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-purple-500">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" required class="w-full border-gray-300 rounded-lg px-4 py-2 border focus:ring-purple-500">
            </div>

            <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-lg transition shadow">
                Ubah Password
            </button>
        </form>
    </div>
</body>
</html>