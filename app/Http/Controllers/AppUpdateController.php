<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use App\Models\AppSetting;

class AppUpdateController extends Controller
{
    public function index()
    {
        $githubToken = AppSetting::getValue('github_token', '');
        return view('admin.update.index', compact('githubToken'));
    }

    /**
     * Save GitHub Token to database
     */
    public function saveToken(Request $request)
    {
        $request->validate([
            'github_token' => ['required', 'string', 'regex:/^github_pat_[a-zA-Z0-9_]+$/']
        ], [
            'github_token.regex' => 'Format token harus github_pat_xxxxxxxxxx'
        ]);

        try {
            AppSetting::setValue('github_token', $request->github_token);
            return redirect()->route('app.update.index')->with([
                'update_status' => 'success',
                'logs' => ['Token GitHub berhasil disimpan.']
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal menyimpan token: " . $e->getMessage());
            return redirect()->route('app.update.index')->with([
                'update_status' => 'error',
                'logs' => ['Gagal menyimpan token: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Clear configuration cache
     */
    public function clearConfig()
    {
        try {
            Artisan::call('config:clear');
            return redirect()->route('app.update.index')->with([
                'update_status' => 'success',
                'logs' => ['Config cache berhasil dihapus.', Artisan::output()]
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal hapus config cache: " . $e->getMessage());
            return redirect()->route('app.update.index')->with([
                'update_status' => 'error',
                'logs' => ['Gagal hapus config cache: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Clear application cache
     */
    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            return redirect()->route('app.update.index')->with([
                'update_status' => 'success',
                'logs' => ['Cache berhasil dihapus (cache, view, route).']
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal hapus cache: " . $e->getMessage());
            return redirect()->route('app.update.index')->with([
                'update_status' => 'error',
                'logs' => ['Gagal hapus cache: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Run database migrations
     */
    public function runMigration()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            return redirect()->route('app.update.index')->with([
                'update_status' => 'success',
                'logs' => ['Database migration berhasil dijalankan.', Artisan::output()]
            ]);
        } catch (\Exception $e) {
            Log::error("Gagal menjalankan migrasi: " . $e->getMessage());
            return redirect()->route('app.update.index')->with([
                'update_status' => 'error',
                'logs' => ['Gagal menjalankan migrasi: ' . $e->getMessage()]
            ]);
        }
    }

    /**
     * Create storage symlink
     * - Localhost: uses default Laravel storage:link
     * - Shared Hosting: /root/laravel_sppd/storage/app/public -> /root/public_html/storage
     */
    public function symlinkStorage()
    {
        try {
            // Detect if running on shared hosting (check if /root/laravel_sppd exists)
            $laravelPath = '/root/laravel_sppd';
            $publicPath = '/root/public_html';

            if (is_dir($laravelPath) && is_dir($publicPath)) {
                // Shared hosting mode
                $target = $laravelPath . '/storage/app/public';
                $link = $publicPath . '/storage';

                // Remove existing symlink/directory if exists
                if (is_link($link)) {
                    unlink($link);
                } elseif (is_dir($link)) {
                    // If it's a real directory, we should not delete it
                    return redirect()->route('app.update.index')->with([
                        'update_status' => 'error',
                        'logs' => ['Folder /root/public_html/storage sudah ada dan bukan symlink. Hapus manual terlebih dahulu.']
                    ]);
                }

                // Create symlink
                if (symlink($target, $link)) {
                    return redirect()->route('app.update.index')->with([
                        'update_status' => 'success',
                        'logs' => ["Symlink berhasil dibuat: $link -> $target"]
                    ]);
                } else {
                    throw new \Exception("Gagal membuat symlink.");
                }
            } else {
                // Localhost mode - use default Laravel command
                Artisan::call('storage:link');
                return redirect()->route('app.update.index')->with([
                    'update_status' => 'success',
                    'logs' => ['Storage symlink berhasil dibuat (mode localhost).', Artisan::output()]
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Gagal membuat symlink: " . $e->getMessage());
            return redirect()->route('app.update.index')->with([
                'update_status' => 'error',
                'logs' => ['Gagal membuat symlink: ' . $e->getMessage()]
            ]);
        }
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

            // 1b. Cek Izin Direktori
            if (!is_writable(base_path())) {
                $output[] = "WARNING: Direktori utama (" . base_path() . ") tidak dapat ditulis (Read-only). Update mungkin gagal.";
            }
            if (is_dir(base_path('.git')) && !is_writable(base_path('.git'))) {
                $output[] = "WARNING: Direktori .git tidak dapat ditulis. Git tidak akan bisa mengupdate file.";
            }

            // 2. Jalankan Git Pull (Menggunakan shell_exec manual agar lebih kompatibel di shared hosting)
            // 2>&1 berguna menangkap error output
            // 2. Jalankan Git Force Update (Fetch + Reset Hard)
            // Strategi: Ambil info terbaru, lalu paksa file lokal sama dengan remote
            
            // Ambil GitHub Token dari database untuk autentikasi
            $githubToken = AppSetting::getValue('github_token', '');
            
            if (empty($githubToken)) {
                throw new \Exception("Token GitHub belum diatur. Silakan simpan token terlebih dahulu.");
            }
            
            // Dapatkan URL remote origin
            $getRemoteCmd = 'cd ' . base_path() . ' && git remote get-url origin 2>&1';
            $remoteUrl = trim(shell_exec($getRemoteCmd));
            $output[] = "Remote URL saat ini: " . $remoteUrl;
            
            // Ubah URL remote untuk menggunakan token
            // Format: https://TOKEN@github.com/user/repo.git
            if (strpos($remoteUrl, 'https://') === 0) {
                // Hapus https:// jika ada
                $urlPart = substr($remoteUrl, 8);
                // Hapus token/user lama jika ada (format: user@...)
                if (strpos($urlPart, '@') !== false) {
                    $urlPart = substr($urlPart, strpos($urlPart, '@') + 1);
                }
                $authenticatedUrl = "https://{$githubToken}@{$urlPart}";
            } else {
                // Jika format lain (SSH), kita tidak bisa otomatis injeksi token via HTTPS
                $authenticatedUrl = $remoteUrl;
                $output[] = "WARNING: Format remote URL bukan HTTPS. Token mungkin tidak berpengaruh.";
            }
            
            // Set remote URL dengan token secara sementara
            $output[] = "Mencoba set remote URL dengan token (hidden)...";
            $setRemoteCmd = 'cd ' . base_path() . ' && git remote set-url origin "' . $authenticatedUrl . '" 2>&1';
            $setResult = shell_exec($setRemoteCmd);
            if ($setResult) $output[] = "Set Remote Result: " . $setResult;
            
            // Cek koneksi ke remote (fetch)
            $output[] = "Menjalankan git fetch origin main...";
            $fetchCmd = 'cd ' . base_path() . ' && git fetch origin main 2>&1';
            $fetchOutput = shell_exec($fetchCmd);
            $output[] = "Fetch Output:\n" . ($fetchOutput ?: "(Tidak ada output)");

            // Lakukan reset hard
            $output[] = "Menjalankan git reset --hard origin/main...";
            $resetCmd = 'cd ' . base_path() . ' && git reset --hard origin/main 2>&1';
            $resetOutput = shell_exec($resetCmd);
            $output[] = "Reset Output:\n" . ($resetOutput ?: "(Tidak ada output)");
            
            // Kembalikan URL remote ke format asli (untuk keamanan)
            $output[] = "Mengembalikan remote URL asli...";
            $restoreRemoteCmd = 'cd ' . base_path() . ' && git remote set-url origin "' . $remoteUrl . '" 2>&1';
            shell_exec($restoreRemoteCmd);

            // Cek hasil akhir git
            if (strpos($resetOutput, 'HEAD is now at') !== false) {
                $output[] = "Git Update Berhasil (Force Mode).";
            } else {
                $status = 'error'; // Jika reset gagal, tandai error
                $output[] = "ERROR: Git Update mungkin gagal. Silakan periksa output di atas.";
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

