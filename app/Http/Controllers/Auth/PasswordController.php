<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PasswordController extends Controller
{
    /**
     * Tampilkan formulir ubah kata sandi.
     */
    public function edit(): View
    {
        return view('auth.password');
    }

    /**
     * Simpan kata sandi baru setelah kata sandi lama diverifikasi.
     */
    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $sedangReset = $user->passwordResetAktif();
        $sessionTokenBaru = Str::random(64);

        $user->forceFill([
            'password' => Hash::make($request->validated('password')),
            'password_reset_started_at' => null,
            'active_session_id' => $sessionTokenBaru,
            'remember_token' => null,
        ])->save();

        // Putar sesi lokal serta token remember agar sesi maupun cookie perangkat lama segera gugur.
        Auth::logoutOtherDevices($request->validated('password'));
        $request->session()->regenerate();
        $request->session()->regenerateToken();
        $request->session()->put('single_session_token', $sessionTokenBaru);

        $guard = Auth::guard('web');

        if (method_exists($guard, 'getRecallerName')) {
            Cookie::queue(Cookie::forget($guard->getRecallerName()));
        }

        $tujuan = $sedangReset ? $user->dashboardRoute() : route('password.edit');

        return redirect()
            ->to($tujuan)
            ->with('status', __('messages.flash.password_updated'));
    }
}
