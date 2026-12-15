<?php

namespace App\Providers;

use App\Models\User;
use App\Services\AuditLogger;
use App\Support\TrustedHostPattern;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Http\Middleware\TrustHosts;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gunakan templat paginasi kustom agar tampilan dan terjemahan seragam di seluruh halaman.
        Paginator::defaultView('partials.pagination');

        // Pastikan URL yang dihasilkan tetap HTTPS saat aplikasi berjalan di produksi.
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Produksi di balik reverse proxy wajib memercayai proxy agar IP klien dan skema HTTPS benar.
        if (
            ! $this->app->runningInConsole()
            && $this->app->environment('production')
            && str_starts_with((string) config('app.url'), 'https://')
            && blank(config('trustedproxy.proxies'))
        ) {
            $remoteAddress = (string) request()->server('REMOTE_ADDR');
            $privateRemote = filter_var(
                $remoteAddress,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
            ) === false;

            if ($privateRemote) {
                throw new RuntimeException('TRUSTED_PROXIES wajib diisi saat produksi berjalan di balik reverse proxy.');
            }
        }

        // Daftar host dibaca dari config agar tetap berlaku setelah config:cache.
        $hosts = config('trustedhosts.hosts');
        $patterns = is_string($hosts) ? TrustedHostPattern::fromCommaSeparated($hosts) : [];

        if ($patterns !== []) {
            TrustHosts::at($patterns, false);
        } elseif ($this->app->environment('production') && ! is_string(parse_url((string) config('app.url'), PHP_URL_HOST))) {
            throw new RuntimeException('APP_URL atau TRUSTED_HOSTS wajib diisi di produksi untuk validasi Host.');
        }

        Event::listen(
            Login::class,
            fn (Login $event) => app(AuditLogger::class)->catat('auth.login', $event->user),
        );

        Event::listen(
            Logout::class,
            function (Logout $event): void {
                if ($event->user !== null) {
                    app(AuditLogger::class)->catat('auth.logout', $event->user);

                    // Kosongkan penanda sesi aktif hanya jika sesi yang keluar memang sesi aktif saat ini.
                    if (request()->hasSession()) {
                        $sessionToken = (string) request()->session()->get('single_session_token', '');

                        if ($sessionToken !== '') {
                            User::query()
                                ->whereKey($event->user->getAuthIdentifier())
                                ->where('active_session_id', $sessionToken)
                                ->update(['active_session_id' => null]);
                        }
                    }
                }
            },
        );

        Event::listen(
            Failed::class,
            function (Failed $event): void {
                // Hanya nama kolom identifikasi yang dicatat, tidak nilainya,
                // agar jejak audit tidak menjadi daftar akun yang diserang.
                $kolom = array_keys(array_diff_key(
                    is_array($event->credentials) ? $event->credentials : [],
                    ['password' => true],
                ));

                app(AuditLogger::class)->catat('auth.failed', null, [
                    'guard' => $event->guard,
                    'kolom' => $kolom[0] ?? null,
                ]);
            },
        );
    }
}
