<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Pasang CSP dengan nonce untuk script inline dan aset Vite.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));

        Vite::useCspNonce($nonce);
        View::share('cspNonce', $nonce);

        $response = $next($request);

        // Origin Vite dibaca dari berkas "hot" agar CSP tetap cocok ketika port
        // pengembangan berubah, bukan bergantung pada nilai yang ditulis manual.
        $devOrigin = app()->environment('local') ? $this->devOrigin() : null;

        $devHttp = $devOrigin === null ? '' : " {$devOrigin}";
        $devWs = $devOrigin === null ? '' : ' '.preg_replace('/^http/', 'ws', $devOrigin);

        $policy = "default-src 'self'; "
            ."script-src 'self' 'nonce-{$nonce}'{$devHttp}{$devWs}; "
            ."style-src 'self' 'unsafe-inline'{$devHttp}; "
            ."img-src 'self' data: https://avatars.githubusercontent.com{$devHttp}; "
            ."font-src 'self' data:{$devHttp}; "
            ."connect-src 'self'{$devHttp}{$devWs}; "
            ."object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

        $response->headers->set('Content-Security-Policy', $policy);

        return $response;
    }

    /**
     * Origin server pengembangan Vite yang sedang aktif, bila ada.
     */
    protected function devOrigin(): ?string
    {
        $hotFile = Vite::hotFile();

        if (! is_file($hotFile)) {
            return null;
        }

        $origin = rtrim(trim((string) file_get_contents($hotFile)), '/');

        return $origin === '' ? null : $origin;
    }
}
