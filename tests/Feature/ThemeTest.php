<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_publik_memuat_kontrol_dan_skrip_tema(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('lf-theme', false);
    }

    public function test_halaman_login_memuat_kontrol_dan_skrip_tema(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('lf-theme', false);
    }

    public function test_panel_admin_memuat_kontrol_dan_skrip_tema(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('lf-theme', false);
    }
}
