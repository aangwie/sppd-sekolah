<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class AppUpdateController extends Controller
{
    public function index()
    {
        return view('admin.update.index');
    }

    public function update(Request $request)
    {
        // Tingkatkan batas waktu eksekusi (karena update bisa lama)
        set_time_limit(300); // 5 menit

        $output = [];
        $status = 'success';

        try {
            // 1. Masuk Mode Maintenance
            Artisan::call('down');
            $output[] = "Aplikasi masuk ke Mode Maintenance.";

            // 2. Jalankan Git Pull
            // Menggunakan Process untuk menjalankan perintah shell di folder root project
            $gitPull = Process::path(base_path())->run('git pull origin main'); 
            
            if ($gitPull->successful()) {
                $output[] = "Git Pull Berhasil:\n" . $gitPull->output();
            } else {
                throw new \Exception("Gagal Git Pull: " . $gitPull->errorOutput());
            }

            // 3. Install/Update Dependencies (Opsional, jika hosting support composer)
            // $composer = Process::path(base_path())->run('composer install --no-dev --optimize-autoloader');
            // $output[] = "Composer: " . $composer->output();

            // 4. Jalankan Migrasi Database (PENTING)
            Artisan::call('migrate', ['--force' => true]);
            $output[] = "Database Migrated:\n" . Artisan::output();

            // 5. Bersihkan Cache
            Artisan::call('optimize:clear');
            $output[] = "Cache Dibersihkan.";
            
            // 6. Jalankan Storage Link (Jaga-jaga)
            // Artisan::call('storage:link');

        } catch (\Exception $e) {
            $status = 'error';
            $output[] = "ERROR TERJADI: " . $e->getMessage();
            Log::error("Update Gagal: " . $e->getMessage());
        } finally {
            // 7. Kembalikan Aplikasi Online
            Artisan::call('up');
            $output[] = "Aplikasi Kembali Online.";
        }

        return redirect()->route('app.update.index')->with([
            'update_status' => $status,
            'logs' => $output
        ]);
    }
}