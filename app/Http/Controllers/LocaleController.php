<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class LocaleController
{
    /**
     * Simpan pilihan bahasa ke sesi dan cookie, lalu kembali ke halaman sebelumnya.
     * Tujuan redirect hanya diterima bila host referer sama dengan host aplikasi.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'locale' => ['required', 'in:id,en'],
        ]);

        $locale = $validated['locale'];
        $request->session()->put('locale', $locale);
        // Terapkan langsung agar sisa request ini sudah memakai bahasa pilihan.
        App::setLocale($locale);

        $cookie = Cookie::make(
            'lf_locale',
            $locale,
            60 * 24 * 365,
            '/',
            null,
            app()->isProduction(),
            false,
            false,
            'lax'
        );
        Cookie::queue($cookie);

        $referer = $request->headers->get('referer');

        if (is_string($referer) && $referer !== '') {
            $hostReferer = parse_url($referer, PHP_URL_HOST);
            $hostAplikasi = parse_url((string) config('app.url'), PHP_URL_HOST);

            // Tanpa host aplikasi yang eksplisit, host request adalah acuan yang aman.
            if (! is_string($hostAplikasi) || $hostAplikasi === '') {
                $hostAplikasi = $request->getHost();
            }

            if (is_string($hostReferer) && strcasecmp($hostReferer, $hostAplikasi) === 0) {
                return redirect()->away($referer);
            }
        }

        return redirect()->route('beranda');
    }
}
