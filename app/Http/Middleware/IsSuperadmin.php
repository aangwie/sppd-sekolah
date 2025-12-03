<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user login DAN role-nya superadmin
        if (!Auth::check() || Auth::user()->role !== 'superadmin') {
            abort(403, 'AKSES DITOLAK: Halaman ini khusus Superadmin.');
        }

        return $next($request);
    }
}