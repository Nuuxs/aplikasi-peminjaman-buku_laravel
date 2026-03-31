<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfileCompleteMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // Cek hanya untuk role peminjam
        if ($user && $user->isPeminjam()) {
            $isComplete = !empty($user->name)
                       && !empty($user->phone)
                       && !empty($user->address);

            if (!$isComplete) {
                return redirect()->route('peminjam.profile')
                    ->with('error', 'Harap lengkapi data diri kamu terlebih dahulu sebelum meminjam buku.');
            }
        }

        return $next($request);
    }
}
