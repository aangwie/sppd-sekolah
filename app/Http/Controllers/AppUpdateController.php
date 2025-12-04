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

            // Cek apakah fungsi shell_exec diizinkan hosting
            if (!function_exists('shell_exec')) {
                throw new \Exception("Fungsi shell_exec dinonaktifkan oleh hosting. Fitur update tidak bisa berjalan.");
            }

            // 1. Masuk Mode Maintenance
            Artisan::call('down');
            $output[] = "Aplikasi masuk ke Mode Maintenance.";

            // 2. Jalankan Git Pull (Menggunakan shell_exec manual agar lebih kompatibel di shared hosting)
            // 2>&1 berguna menangkap error output
            // 2. Jalankan Git Force Update (Fetch + Reset Hard)
            // Strategi: Ambil info terbaru, lalu paksa file lokal sama dengan remote
            $command = 'cd ' . base_path() . ' && git fetch origin main && git reset --hard origin/main 2>&1';

            $gitOutput = shell_exec($command);

            // Cek output untuk memastikan sukses
            if (strpos($gitOutput, 'HEAD is now at') !== false || strpos($gitOutput, 'Fetching') !== false) {
                $output[] = "Git Update Berhasil (Force Mode):\n" . $gitOutput;
            } else {
                // Jika output aneh, tetap catat tapi mungkin warning
                $output[] = "Git Output:\n" . $gitOutput;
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

            $source = base_path('public'); // Folder public di dalam project
            $dest   = $_SERVER['DOCUMENT_ROOT']; // Folder public_html hosting

            // Fungsi copy folder recursive sederhana
            $this->copyFolder($source, $dest);
            $output[] = "Aset Public berhasil disinkronkan.";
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

    // Tambahkan function ini di dalam Class AppUpdateController (paling bawah)
    // FUNGSI COPY FOLDER REVISI (Anti Error getSubPathName)
    private function copyFolder($source, $dest)
    {
        // 1. Buat folder tujuan jika belum ada
        if (!is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        // 2. Siapkan Iterator
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($source, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        // 3. Loop setiap file/folder
        foreach ($iterator as $item) {

            // LOGIKA BARU: Hitung Relative Path secara manual
            // Contoh: 
            // Source: /home/user/project/public
            // Item:   /home/user/project/public/css/style.css
            // Hasil:  /css/style.css

            // Ambil path lengkap file saat ini
            $currentPath = $item->getPathname();

            // Hapus bagian 'Source' dari 'Current Path' untuk dapat sub-folder nya
            $subPath = substr($currentPath, strlen($source));

            // Gabungkan dengan tujuan
            $targetPath = $dest . $subPath;

            // Proses Copy
            if ($item->isDir()) {
                // Jika Folder, buat foldernya di tujuan
                if (!is_dir($targetPath)) {
                    mkdir($targetPath, 0755, true);
                }
            } else {
                // Jika File, copy filenya
                $fileName = $item->getFilename();

                // Pengecualian: Jangan timpa index.php dan .htaccess utama
                if ($fileName != 'index.php' && $fileName != '.htaccess') {
                    copy($currentPath, $targetPath);
                }
            }
        }
    }
}
