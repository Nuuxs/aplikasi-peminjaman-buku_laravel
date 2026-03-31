<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PeminjamMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isPeminjam()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Peminjam.');
        }

         if (!auth()->user()->is_active) {
        auth()->logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Akun kamu telah dinonaktifkan. Hubungi admin perpustakaan.',
        ]);
    }

        return $next($request);
    }
}
