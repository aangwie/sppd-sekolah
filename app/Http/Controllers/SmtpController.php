<?php

namespace App\Http\Controllers;

use App\Models\SmtpSetting;
use Illuminate\Http\Request;

class SmtpController extends Controller
{
    public function index()
    {
        // Ambil data pertama, atau buat baru jika tidak ada
        $smtp = SmtpSetting::firstOrCreate(
            ['id' => 1],
            [
                'mail_driver' => 'smtp',
                'mail_host' => '',
                'mail_port' => '587',
                'mail_username' => '',
                'mail_password' => '',
                'mail_encryption' => 'tls',
                'mail_from_address' => '',
                'mail_from_name' => ''
            ]
        );
        return view('admin.smtp.index', compact('smtp'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'mail_host' => 'required',
            'mail_port' => 'required',
            'mail_username' => 'required',
            'mail_password' => 'required',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
        ]);

        // Ambil data pertama, atau buat baru jika tidak ada
        $smtp = SmtpSetting::firstOrCreate(
            ['id' => 1],
            [
                'mail_driver' => 'smtp',
                'mail_host' => '',
                'mail_port' => '587',
                'mail_username' => '',
                'mail_password' => '',
                'mail_encryption' => 'tls',
                'mail_from_address' => '',
                'mail_from_name' => ''
            ]
        );
        $smtp->update($request->all());

        return redirect()->back()->with('success', 'Pengaturan Email berhasil diperbarui.');
    }
}