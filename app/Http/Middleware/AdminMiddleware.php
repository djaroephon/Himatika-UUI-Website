<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Izinkan kalau dia super_admin ATAU pengurus
        if (auth()->check() && in_array(auth()->user()->role, ['super_admin', 'pengurus'])) {
            return $next($request);
        }

        abort(403, 'Akses Ditolak! Halaman ini khusus Admin HIMATIKA lek.');
    }
}