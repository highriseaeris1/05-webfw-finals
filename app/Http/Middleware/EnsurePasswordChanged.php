<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Paksa pengguna dengan reset kata sandi aktif (maks 30 menit sejak
 * Admin memulainya) untuk mengganti kata sandi sebelum memakai panel.
 * Rute ubah kata sandi dan logout tetap bebas agar alur tidak terjebak.
 */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null
            && $user->passwordResetAktif()
            && ! $request->routeIs('password.edit', 'password.update', 'logout')) {
            return redirect()->route('password.edit');
        }

        return $next($request);
    }
}
