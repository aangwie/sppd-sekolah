<?php

namespace App\Http\Controllers;

use App\Models\SmtpSetting;
use Illuminate\Http\Request;

class SmtpController extends Controller
{
    public function index()
    {
        $smtp = SmtpSetting::first();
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

        $smtp = SmtpSetting::first();
        $smtp->update($request->all());

        return redirect()->back()->with('success', 'Pengaturan Email berhasil diperbarui.');
    }
}