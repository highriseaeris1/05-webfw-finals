<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Tampilkan formulir login staf.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Proses login lalu arahkan ke halaman panel.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = $request->user();

        if ($user->password_reset_started_at !== null && ! $user->passwordResetAktif()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'auth' => __('messages.error.auth_reset_expired'),
            ]);
        }

        // Cegah session fixation dengan mengganti ID sesi setelah login berhasil.
        $request->session()->regenerate();

        $sessionToken = Str::random(64);
        $request->session()->put('single_session_token', $sessionToken);
        $guard = Auth::guard('web');

        // Satu sesi aktif per pengguna: tandai token sesi terbaru dan putar atau hapus
        // remember_token agar sesi maupun cookie "Ingat saya" perangkat lama gugur.
        $remember = $request->boolean('remember');
        $token = $remember ? Str::random(60) : null;

        User::query()
            ->whereKey($user->getKey())
            ->update([
                'active_session_id' => $sessionToken,
                'remember_token' => $token,
            ]);

        $user->setRememberToken($token);
        $user->active_session_id = $sessionToken;

        if (method_exists($guard, 'getRecallerName')) {
            if ($remember && method_exists($guard, 'hashPasswordForCookie')) {
                Cookie::queue(
                    $guard->getRecallerName(),
                    $user->getAuthIdentifier().'|'.$token.'|'.$guard->hashPasswordForCookie($user->getAuthPassword()),
                    (int) config('auth.guards.web.remember', 10080),
                );
            } else {
                Cookie::queue(Cookie::forget($guard->getRecallerName()));
            }
        }

        return redirect()->intended($user->dashboardRoute());
    }

    /**
     * Akhiri sesi pengguna lalu kembalikan ke halaman login.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Hapus sesi lama dan buat token CSRF baru agar sesi tidak dapat dipakai ulang.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', __('messages.flash.logged_out'));
    }
}
