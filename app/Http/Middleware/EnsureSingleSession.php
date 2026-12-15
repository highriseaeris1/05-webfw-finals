<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pastikan setiap pengguna hanya memiliki satu sesi aktif pada satu waktu.
 * Jika akun baru saja masuk di perangkat lain, sesi lama diputus dan
 * diarahkan kembali ke halaman login dengan pemberitahuan popup.
 */
class EnsureSingleSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $request->hasSession()) {
            return $next($request);
        }

        $sessionToken = (string) $request->session()->get('single_session_token', '');

        // Biarkan sesi uji PHPUnit ($this->actingAs) yang tidak menerbitkan token sesi tunggal,
        // namun tolak jika browser pernah memiliki token tetapi token aktif di DB telah dicabut.
        if ($user->active_session_id === null && $sessionToken === '') {
            return $next($request);
        }

        if (
            $user->active_session_id !== null
            && $sessionToken !== ''
            && hash_equals($user->active_session_id, $sessionToken)
        ) {
            return $next($request);
        }

        $guard = Auth::guard('web');

        // Jika sesi baru dipulihkan dari cookie "Ingat saya" pada akun yang masih aktif,
        // terbitkan token sesi tunggal baru agar perangkat ini tetap masuk.
        if ($user->isActive() && method_exists($guard, 'viaRemember') && $guard->viaRemember()) {
            $tokenBaru = Str::random(64);
            $request->session()->put('single_session_token', $tokenBaru);

            User::query()
                ->whereKey($user->getKey())
                ->update(['active_session_id' => $tokenBaru]);
            $user->active_session_id = $tokenBaru;

            return $next($request);
        }

        // Putuskan hanya perangkat ini agar remember_token milik sesi baru di database tetap utuh.
        if (method_exists($guard, 'logoutCurrentDevice')) {
            $guard->logoutCurrentDevice();
        } else {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('messages.error.auth_session_replaced'),
            ], 401);
        }

        return redirect()
            ->route('login')
            ->with('session_replaced', __('messages.error.auth_session_replaced'));
    }
}
