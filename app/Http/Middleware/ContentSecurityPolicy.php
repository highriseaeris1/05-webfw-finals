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

        // Origin Vite hanya diperlukan saat server pengembangan berjalan.
        $devHttp = app()->environment('local')
            ? ' http://localhost:5173 http://127.0.0.1:5173'
            : '';
        $devWs = app()->environment('local')
            ? ' ws://localhost:5173 ws://127.0.0.1:5173'
            : '';

        $policy = "default-src 'self'; "
            ."script-src 'self' 'nonce-{$nonce}'{$devHttp}{$devWs}; "
            ."style-src 'self' 'unsafe-inline'{$devHttp}; "
            ."img-src 'self' data:{$devHttp}; "
            ."font-src 'self' data:{$devHttp}; "
            ."connect-src 'self'{$devHttp}{$devWs}; "
            ."object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

        $response->headers->set('Content-Security-Policy', $policy);

        return $response;
    }
}
