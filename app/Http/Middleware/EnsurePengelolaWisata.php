<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePengelolaWisata
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $role = strtolower((string) ($user->role ?? $user->level ?? ''));

        // Sesuaikan nilai role dengan database Anda (misal: pengelola_wisata atau pengelola)
        if (! in_array($role, ['pengelola_wisata', 'pengelola', 'wisata'], true)) {
            abort(403, 'Akses khusus pengelola wisata.');
        }

        return $next($request);
    }
}
