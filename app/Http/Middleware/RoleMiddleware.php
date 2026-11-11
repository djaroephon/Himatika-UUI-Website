<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika belum login, lempar ke home
        if (! $request->user()) {
            return redirect('/');
        }

        // Cek apakah role user yang sedang login ada di dalam daftar $roles yang diizinkan
        if (! in_array($request->user()->role, $roles)) {
            abort(403, 'Akses Ditolak! Lu gak punya hak akses ke halaman ini.');
        }

        return $next($request);
    }
}