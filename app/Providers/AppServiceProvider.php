<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Config;
use App\Models\SmtpSetting;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Cek dulu apakah tabelnya ada (agar tidak error saat migrate fresh)
        if (Schema::hasTable('smtp_settings')) {
            $mail = SmtpSetting::first();

            if ($mail) {
                // Timpa Konfigurasi Laravel saat runtime
                $config = [
                    'driver' => $mail->mail_driver,
                    'host' => $mail->mail_host,
                    'port' => $mail->mail_port,
                    'username' => $mail->mail_username,
                    'password' => $mail->mail_password,
                    'encryption' => $mail->mail_encryption,
                    'from' => [
                        'address' => $mail->mail_from_address,
                        'name' => $mail->mail_from_name,
                    ],
                ];

                // Set Config Global
                Config::set('mail.mailers.smtp', $config);
                Config::set('mail.from.address', $mail->mail_from_address);
                Config::set('mail.from.name', $mail->mail_from_name);
            }
        }
    }
}
