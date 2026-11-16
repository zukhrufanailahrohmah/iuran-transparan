<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        // Memeriksa apakah pengguna sudah login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Memeriksa kesesuaian peran pengguna
        if ($request->user()->peran !== $peran) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
