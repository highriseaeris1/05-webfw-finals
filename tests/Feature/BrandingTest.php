<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_publik_memakai_ikon_dan_favicon_proyek(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('icon.png', false)
            ->assertSee('favicon.ico', false)
            ->assertSee('apple-touch-icon.png', false)
            ->assertSee('Logo Lost and Found Fasilkom');
    }

    public function test_halaman_login_dan_panel_memakai_ikon_proyek(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('icon.png', false)
            ->assertSee('favicon.ico', false);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('icon.png', false)
            ->assertSee('favicon.ico', false);
    }
}
