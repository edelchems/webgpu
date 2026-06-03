<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        // Jika belum login, tendang ke halaman login
        if (!auth()->check()) {
            return redirect('/');
        }

        // Jika role user saat ini TIDAK SAMA dengan role yang diminta di Route
        if ($request->user()->role !== $role) {
            // Tampilkan halaman error 403 (Akses Ditolak)
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
