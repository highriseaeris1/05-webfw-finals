<?php

use App\Http\Middleware\AuditSensitiveAccess;
use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\AuthenticateSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'active' => EnsureUserIsActive::class,
        ]);

        // Cek password hash sesi agar sesi lain tercabut setelah kata sandi diubah.
        $middleware->web(append: [
            SetLocale::class,
            AuthenticateSession::class,
            ContentSecurityPolicy::class,
            SecurityHeaders::class,
            AuditSensitiveAccess::class,
        ]);

        // Aktifkan validasi Host; daftar host dibaca lewat config di AppServiceProvider.
        $middleware->trustHosts();

        // Trusted proxy dibaca lewat config/trustedproxy.php agar aman setelah config:cache.

        // Pengguna yang sudah login dan membuka halaman tamu diarahkan ke dashboard perannya.
        $middleware->redirectUsersTo(function (Request $request): string {
            return $request->user()->isAdmin()
                ? route('admin.dashboard')
                : route('pengawas.dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
