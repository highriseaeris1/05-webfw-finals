<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UserAvatarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_tidak_dapat_mengakses_endpoint_avatar_dan_pengawas_terbatas_pada_diri_sendiri(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@contoh.id', 'username' => null]);
        $pengawas = User::factory()->pengawas()->create(['email' => 'pengawas@contoh.id', 'username' => null]);

        $this->get(route('panel.users.avatar', $admin))
            ->assertRedirect(route('login'));

        $this->actingAs($pengawas)
            ->get(route('panel.users.avatar', $admin))
            ->assertForbidden();

        Http::fake();

        $this->actingAs($pengawas)
            ->get(route('panel.users.avatar', $pengawas))
            ->assertOk()
            ->assertHeader('X-Avatar-Source', 'placeholder');
    }

    public function test_prioritas_pertama_mengambil_foto_google_berdasarkan_email(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'staf@gmail.com',
            'username' => 'staf-gh',
        ]);

        Http::fake([
            'https://profiles.google.com/*' => Http::response('FAKE_GOOGLE_JPEG', 200, ['Content-Type' => 'image/jpeg']),
            'https://www.gravatar.com/*' => Http::response('FAKE_GRAVATAR_PNG', 200, ['Content-Type' => 'image/png']),
        ]);

        $this->actingAs($admin)
            ->get(route('panel.users.avatar', $admin))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Avatar-Source', 'google');
    }

    public function test_fallback_ke_gravatar_saat_foto_google_tidak_tersedia(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'pengguna@unsika.ac.id',
            'username' => 'pengguna-gh',
        ]);

        Http::fake([
            'https://profiles.google.com/*' => Http::response('', 404),
            'https://www.gravatar.com/*' => Http::response('FAKE_GRAVATAR_PNG', 200, ['Content-Type' => 'image/png']),
        ]);

        $this->actingAs($admin)
            ->get(route('panel.users.avatar', $admin))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Avatar-Source', 'gravatar');
    }

    public function test_tidak_mengambil_avatar_dari_github_saat_google_dan_gravatar_kosong(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'email-berbeda@unsika.ac.id',
            'username' => 'highriseaeris1',
        ]);

        Http::fake([
            'https://profiles.google.com/*' => Http::response('', 404),
            'https://www.gravatar.com/*' => Http::response('', 404),
        ]);

        $this->actingAs($admin)
            ->get(route('panel.users.avatar', $admin))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Avatar-Source', 'placeholder');

        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'github.com'));
    }

    public function test_fallback_ke_placeholder_saat_semua_sumber_gagal_atau_tidak_aman(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'user@gmail.com',
            'username' => 'user-aman',
        ]);

        // Redirect berbahaya atau MIME SVG berbahaya wajib ditolak oleh filter SSRF/MIME.
        Http::fake([
            'https://profiles.google.com/*' => Http::response('', 302, ['Location' => 'http://127.0.0.1/internal.png']),
            'https://www.gravatar.com/*' => Http::response('<svg></svg>', 200, ['Content-Type' => 'image/svg+xml']),
        ]);

        $this->actingAs($admin)
            ->get(route('panel.users.avatar', $admin))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png')
            ->assertHeader('X-Avatar-Source', 'placeholder');
    }

    public function test_indikator_avatar_tampil_di_sidebar_dan_halaman_kelola_pengguna(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Admin Utama', 'username' => 'adminutama']);
        $pengawas = User::factory()->pengawas()->create(['name' => 'Pengawas Satu', 'username' => 'pengawassatu']);

        $response = $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();

        $response->assertSee('lf-user-avatar', false)
            ->assertSee('lf-sidebar__user-name', false)
            ->assertSee(route('panel.users.avatar', ['user' => $admin, 'v' => $admin->avatarCacheFingerprint()]), false)
            ->assertSee(route('panel.users.avatar', ['user' => $pengawas, 'v' => $pengawas->avatarCacheFingerprint()]), false);
    }
}
