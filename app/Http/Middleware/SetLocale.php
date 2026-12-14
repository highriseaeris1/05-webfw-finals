<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * @var array<int, string>
     */
    private const LOKAL_DIIZINKAN = ['id', 'en'];

    /**
     * Tentukan locale dari sesi, lalu cookie lf_locale, lalu default id.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale');
        $locale = is_string($locale) && in_array($locale, self::LOKAL_DIIZINKAN, true)
            ? $locale
            : null;

        if ($locale === null) {
            $cookie = $request->cookie('lf_locale');
            $locale = is_string($cookie) && in_array($cookie, self::LOKAL_DIIZINKAN, true)
                ? $cookie
                : 'id';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale);

        return $next($request);
    }
}
