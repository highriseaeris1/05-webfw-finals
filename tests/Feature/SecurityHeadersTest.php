<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_publik_memakai_header_keamanan(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('X-Permitted-Cross-Domain-Policies', 'none')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('Cross-Origin-Resource-Policy', 'same-origin')
            ->assertHeader('X-Download-Options', 'noopen');
    }

    public function test_halaman_sensitif_tidak_di_cache_dan_tidak_diindeks(): void
    {
        $publik = $this->get(route('pengajuan.cek-status'))->assertOk();
        $this->assertStringContainsString('no-store', (string) $publik->headers->get('cache-control'));
        $this->assertStringContainsString('private', (string) $publik->headers->get('cache-control'));
        $publik->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');

        $admin = User::factory()->admin()->create();

        $panel = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->assertStringContainsString('no-store', (string) $panel->headers->get('cache-control'));
        $this->assertStringContainsString('private', (string) $panel->headers->get('cache-control'));
        $panel->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function test_csp_mengizinkan_avatar_github_hanya_untuk_gambar(): void
    {
        $policy = (string) $this->get('/')->assertOk()->headers->get('content-security-policy');

        preg_match('/img-src ([^;]+);/', $policy, $imgSrc);
        $this->assertNotEmpty($imgSrc[1] ?? null);
        $this->assertStringContainsString('https://avatars.githubusercontent.com', $imgSrc[1]);

        // Allowlist avatar tidak boleh bocor ke direktif lain (script/style/connect).
        foreach (['script-src', 'style-src', 'connect-src', 'default-src'] as $direktif) {
            if (preg_match('/'.$direktif.' ([^;]+);/', $policy, $nilai)) {
                $this->assertStringNotContainsString('avatars.githubusercontent.com', $nilai[1]);
            }
        }
    }

    public function test_csp_memakai_nonce_dan_tidak_mengizinkan_inline_script(): void
    {
        $response = $this->get('/')->assertOk();
        $policy = (string) $response->headers->get('content-security-policy');

        $this->assertStringContainsString("script-src 'self' 'nonce-", $policy);
        preg_match('/script-src ([^;]+);/', $policy, $scriptSrc);
        $this->assertNotEmpty($scriptSrc[1] ?? null);
        $this->assertStringNotContainsString("'unsafe-inline'", $scriptSrc[1]);

        preg_match("/'nonce-([^']+)'/", $policy, $nonce);
        $this->assertNotEmpty($nonce[1] ?? null);
        $response->assertSee('nonce="'.$nonce[1].'"', false);
    }

    public function test_halaman_panel_memakai_header_keamanan(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_halaman_galat_404_tetap_memakai_header_keamanan_dan_csp(): void
    {
        $response = $this->get('/halaman-yang-tidak-pernah-ada')->assertNotFound();

        $response->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Content-Security-Policy');
    }
}
