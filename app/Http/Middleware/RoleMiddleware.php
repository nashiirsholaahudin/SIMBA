<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Menangani permintaan masuk (request).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah terautentikasi (login)
        if (!Auth::check()) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        $user = Auth::user();

        // Periksa apakah pengguna memiliki salah satu dari role yang ditentukan
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // Jika tidak memiliki role yang diizinkan, kembalikan response 403 Forbidden
        abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
    }
}
