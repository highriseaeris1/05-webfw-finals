<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Client\Response as HttpResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class UserAvatarService
{
    private const MAX_BYTES = 524288;

    // PNG transparan 1x1 sebagai respons netral agar placeholder inisial CSS tampil tanpa HTTP 404 di browser.
    private const PLACEHOLDER_PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=';

    /** @var list<string> */
    private const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
        'image/gif',
    ];

    /** @var list<string> */
    private const GOOGLE_ALLOWED_HOSTS = [
        'profiles.google.com',
        'lh3.googleusercontent.com',
        'lh4.googleusercontent.com',
        'lh5.googleusercontent.com',
        'lh6.googleusercontent.com',
    ];

    /** @var list<string> */
    private const GRAVATAR_ALLOWED_HOSTS = [
        'www.gravatar.com',
        'secure.gravatar.com',
        '0.gravatar.com',
        '1.gravatar.com',
        '2.gravatar.com',
    ];

    /**
     * Ambil avatar pengguna dengan urutan prioritas:
     * 1) foto akun Google berdasarkan email,
     * 2) Gravatar berdasarkan email,
     * 3) placeholder.
     *
     * @return array{source: string, mime: string, body: string}
     */
    public function resolve(User $user): array
    {
        $cacheKey = "user-avatar:v2:{$user->getKey()}:{$user->avatarCacheFingerprint()}";
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && isset($cached['source'], $cached['mime'], $cached['body_b64'])) {
            $decoded = base64_decode((string) $cached['body_b64'], true);

            if ($decoded !== false) {
                return [
                    'source' => (string) $cached['source'],
                    'mime' => (string) $cached['mime'],
                    'body' => $decoded,
                ];
            }
        }

        $resolved = $this->resolveLive($user);
        $ttl = $resolved['source'] === 'placeholder' ? now()->addMinutes(30) : now()->addHours(6);

        Cache::put($cacheKey, [
            'source' => $resolved['source'],
            'mime' => $resolved['mime'],
            'body_b64' => base64_encode($resolved['body']),
        ], $ttl);

        return $resolved;
    }

    /**
     * @return array{source: string, mime: string, body: string}
     */
    private function resolveLive(User $user): array
    {
        $email = strtolower(trim((string) $user->email));

        if ($this->emailBisaDiperiksa($email)) {
            $google = $this->ambilDariGoogle($email);
            if ($google !== null) {
                return ['source' => 'google', ...$google];
            }

            $gravatar = $this->ambilDariGravatar($email);
            if ($gravatar !== null) {
                return ['source' => 'gravatar', ...$gravatar];
            }
        }

        return [
            'source' => 'placeholder',
            'mime' => 'image/png',
            'body' => (string) base64_decode(self::PLACEHOLDER_PNG_BASE64, true),
        ];
    }

    /**
     * Lewati lookup eksternal berbasis email untuk domain dummy/lokal.
     */
    private function emailBisaDiperiksa(string $email): bool
    {
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        $domain = substr(strrchr($email, '@') ?: '', 1);
        if ($domain === '') {
            return false;
        }

        $blockedDomains = ['localhost', 'contoh.id', 'example.com', 'example.org', 'example.net'];
        if (in_array($domain, $blockedDomains, true)) {
            return false;
        }

        return ! preg_match('/\.(test|local|invalid|example)$/i', $domain);
    }

    /**
     * @return array{mime: string, body: string}|null
     */
    private function ambilDariGoogle(string $email): ?array
    {
        $template = (string) config('services.avatar.google_endpoint', 'https://profiles.google.com/s2/photos/profile/{email}?sz=96');
        $url = str_replace('{email}', rawurlencode($email), $template);

        return $this->fetchVerifiedImage($url, self::GOOGLE_ALLOWED_HOSTS);
    }

    /**
     * @return array{mime: string, body: string}|null
     */
    private function ambilDariGravatar(string $email): ?array
    {
        $hash = md5($email);
        $url = "https://www.gravatar.com/avatar/{$hash}?s=96&d=404";

        return $this->fetchVerifiedImage($url, self::GRAVATAR_ALLOWED_HOSTS);
    }

    /**
     * Unduh gambar jarak jauh secara aman dengan validasi skema HTTPS, host allowlist per hop
     * redirect (mencegah SSRF), batas ukuran, serta verifikasi Content-Type non-SVG.
     *
     * @param  list<string>  $allowedHosts
     * @return array{mime: string, body: string}|null
     */
    private function fetchVerifiedImage(string $url, array $allowedHosts): ?array
    {
        $currentUrl = $url;

        for ($hop = 0; $hop <= 3; $hop++) {
            if (! $this->isAllowedHttpsUrl($currentUrl, $allowedHosts)) {
                return null;
            }

            try {
                /** @var HttpResponse $response */
                $response = Http::timeout(2)
                    ->connectTimeout(1.5)
                    ->withOptions(['allow_redirects' => false])
                    ->withHeaders(['User-Agent' => 'lost-found-fasilkom'])
                    ->get($currentUrl);
            } catch (\Throwable) {
                return null;
            }

            $status = $response->status();

            if ($status >= 300 && $status < 400) {
                $location = trim((string) $response->header('Location'));
                if ($location === '') {
                    return null;
                }
                $currentUrl = $location;

                continue;
            }

            if ($status !== 200) {
                return null;
            }

            $rawMime = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
            if (! in_array($rawMime, self::ALLOWED_MIMES, true)) {
                return null;
            }

            $body = $response->body();
            if ($body === '' || strlen($body) > self::MAX_BYTES) {
                return null;
            }

            return [
                'mime' => $rawMime,
                'body' => $body,
            ];
        }

        return null;
    }

    /**
     * @param  list<string>  $allowedHosts
     */
    private function isAllowedHttpsUrl(string $url, array $allowedHosts): bool
    {
        $parts = parse_url($url);
        if (! is_array($parts)) {
            return false;
        }

        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if ($scheme !== 'https' || $host === '' || filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return false;
        }

        return in_array($host, $allowedHosts, true);
    }
}
