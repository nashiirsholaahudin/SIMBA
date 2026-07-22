<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountActive
{
    /**
     * Menangani permintaan masuk (request).
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // 1. Periksa apakah akun dinonaktifkan secara manual oleh Admin
            if (!$user->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->withErrors([
                    'username' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
                ]);
            }

            // 2. Periksa apakah otomatis nonaktif karena periode magang selesai (khusus peserta)
            if ($user->hasRole('peserta')) {
                $peserta = $user->peserta;
                if ($peserta && $peserta->periode_selesai && \Carbon\Carbon::parse($peserta->periode_selesai)->endOfDay()->isPast()) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect()->route('login')->withErrors([
                        'username' => 'Akun Anda telah dinonaktifkan otomatis karena periode magang Anda telah selesai.',
                    ]);
                }
            }
        }

        return $next($request);
    }
}
