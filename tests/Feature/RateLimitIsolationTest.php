<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RateLimitIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Cache::flush();
    }

    public function test_kunjungan_beranda_tidak_menghabiskan_kuota_login(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->get('/')->assertOk();
        }

        $this->post('/login', [
            'identifier' => 'tidak-ada@contoh.id',
            'password' => 'salah',
        ])->assertRedirect();
    }

    public function test_halaman_login_tidak_menghabiskan_kuota_cek_resi(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->get('/login')->assertOk();
        }

        $this->get('/cek-status')->assertOk();
    }
}
