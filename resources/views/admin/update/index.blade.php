<!DOCTYPE html>
<html lang="id">
<head>
    <title>Update Aplikasi - Superadmin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 p-6">

    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">System Update SPPD</h1>
                <p class="text-gray-500 text-sm">Tarik pembaruan terbaru dari Repository GitHub.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                &larr; Kembali
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-1 bg-white p-6 rounded-xl shadow-lg h-fit">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-100 text-blue-600 mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold">Cek Pembaruan Aplikasi</h3>
                    <p class="text-sm text-gray-500 mt-2">Pastikan server terhubung ke internet dan GitHub.</p>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                    <p class="text-xs text-yellow-700">
                        <strong>Peringatan:</strong> Aplikasi akan masuk mode maintenance (offline) selama beberapa detik saat proses update berlangsung.
                    </p>
                </div>

                <form action="{{ route('app.update.process') }}" method="POST" onsubmit="return confirm('Yakin ingin melakukan update sistem sekarang?');">
                    @csrf
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg transition flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        Update Sekarang
                    </button>
                </form>
            </div>

            <div class="md:col-span-2 bg-slate-900 rounded-xl shadow-lg p-6 text-slate-300 font-mono text-sm overflow-hidden flex flex-col min-h-[400px]">
                <div class="border-b border-slate-700 pb-2 mb-4 flex justify-between">
                    <span>Terminal Log Output</span>
                    <span class="flex gap-1">
                        <span class="w-3 h-3 rounded-full bg-red-500"></span>
                        <span class="w-3 h-3 rounded-full bg-yellow-500"></span>
                        <span class="w-3 h-3 rounded-full bg-green-500"></span>
                    </span>
                </div>

                <div class="flex-1 overflow-y-auto space-y-2">
                    @if(session('logs'))
                        @foreach(session('logs') as $log)
                            <div class="border-b border-slate-800 pb-1 mb-1">
                                <span class="text-green-400">$ system ></span> 
                                <span class="whitespace-pre-wrap">{{ $log }}</span>
                            </div>
                        @endforeach
                        
                        @if(session('update_status') == 'success')
                            <div class="text-green-400 font-bold mt-4">>> UPDATE COMPLETED SUCCESSFULLY.</div>
                        @else
                            <div class="text-red-400 font-bold mt-4">>> UPDATE FAILED / ERROR ENCOUNTERED.</div>
                        @endif
                    @else
                        <p class="opacity-50 italic">Menunggu perintah update...</p>
                        <p class="opacity-50">server@sppd:~$ _</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

</body>
</html>