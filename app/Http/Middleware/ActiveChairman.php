<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\GugusLeader;

class ActiveChairman
{
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Cari siapa ketua yang statusnya aktif saat ini
        $activeChairman = GugusLeader::where('is_active', true)->first();

        // Jika ada ketua aktif, DAN ID user yang login sama dengan ID ketua tersebut
        if ($activeChairman && Auth::id() === $activeChairman->user_id) {
            return $next($request); // Silakan masuk
        }

        // Jika tidak cocok, tolak aksesnya dengan halaman 403 Forbidden
        abort(403, 'Akses Ditolak. Halaman ini diproteksi secara ketat hanya untuk Ketua Gugus Pengelola Usaha yang aktif.');
    }
}
