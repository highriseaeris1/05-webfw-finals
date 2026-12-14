<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TentangAplikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_melihat_menu_dan_dialog_tentang_aplikasi(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Tentang Aplikasi')
            ->assertSee('data-dialog-open="about-app-dialog"', false)
            ->assertSee('id="about-app-dialog"', false)
            ->assertSee('Rilis 14 Desember 2026');
    }

    public function test_pengawas_tidak_melihat_menu_tentang_aplikasi(): void
    {
        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($pengawas)
            ->get(route('pengawas.dashboard'))
            ->assertOk()
            ->assertDontSee('Tentang Aplikasi')
            ->assertDontSee('about-app-dialog', false);
    }
}
