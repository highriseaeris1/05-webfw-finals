<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_dapat_memulai_reset_untuk_pengguna_lain(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->pengawas()->create([
            'name' => 'Pengawas Fasilkom',
            'username' => 'pengawas',
        ]);

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.reset-password', $target));

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Reset kata sandi untuk Pengawas Fasilkom (@pengawas) dimulai. Pengguna wajib mengganti kata sandi saat login dalam 30 menit.')
            ->assertSessionHas('password_reset_info');

        $info = session('password_reset_info');
        $this->assertSame('Pengawas Fasilkom (@pengawas)', $info['nama']);
        $this->assertSame(12, strlen($info['password']));

        $target->refresh();
        $this->assertNotNull($target->password_reset_started_at);
        $this->assertTrue($target->passwordResetAktif());
        $this->assertTrue(Hash::check($info['password'], $target->password));
        $this->assertNull($target->active_session_id);

        // Pemilik akun dapat masuk memakai kata sandi sementara lalu mengganti sandi tanpa sandi lama.
        $this->post('/logout');

        $this->post('/login', [
            'identifier' => 'pengawas',
            'password' => $info['password'],
        ])->assertRedirect(route('pengawas.dashboard'));

        $this->app['auth']->forgetGuards();

        $this->get(route('pengawas.dashboard'))
            ->assertRedirect(route('password.edit'));

        $this->get(route('password.edit'))
            ->assertOk()
            ->assertDontSee('name="current_password"', false)
            ->assertSee('Kata sandi wajib diganti');

        $this->put(route('password.update'), [
            'password' => 'sandi-permanen-123',
            'password_confirmation' => 'sandi-permanen-123',
        ])->assertRedirect(route('pengawas.dashboard'))
            ->assertSessionHas('status', 'Kata sandi berhasil diperbarui.');

        $this->get(route('pengawas.dashboard'))
            ->assertOk()
            ->assertSee('Kata sandi berhasil diperbarui.');
    }

    public function test_admin_tidak_dapat_mereset_akun_sendiri(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.reset-password', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertNull($admin->refresh()->password_reset_started_at);
    }

    public function test_pengawas_tidak_dapat_memulai_reset(): void
    {
        $pengawas = User::factory()->pengawas()->create();
        $target = User::factory()->admin()->create();

        $this->actingAs($pengawas)
            ->patch(route('admin.users.reset-password', $target))
            ->assertForbidden();

        $this->assertNull($target->refresh()->password_reset_started_at);
    }

    public function test_pengguna_dengan_reset_aktif_dipaksa_ganti_kata_sandi(): void
    {
        $target = User::factory()->pengawas()->create([
            'password_reset_started_at' => now(),
        ]);

        $this->actingAs($target)
            ->get(route('pengawas.dashboard'))
            ->assertRedirect(route('password.edit'));

        $this->actingAs($target)
            ->get(route('password.edit'))
            ->assertOk()
            ->assertDontSee('name="current_password"', false);

        $this->actingAs($target)
            ->put(route('password.update'), [
                'password' => 'password-baru-123',
                'password_confirmation' => 'password-baru-123',
            ])
            ->assertRedirect(route('pengawas.dashboard'));

        $target->refresh();
        $this->assertNull($target->password_reset_started_at);
        $this->assertTrue(Hash::check('password-baru-123', $target->password));

        $this->actingAs($target)
            ->get(route('pengawas.dashboard'))
            ->assertOk();
    }

    public function test_reset_kedaluwarsa_setelah_30_menit_tidak_memaksa(): void
    {
        $target = User::factory()->pengawas()->create([
            'password_reset_started_at' => now()->subMinutes(31),
        ]);

        $this->assertFalse($target->passwordResetAktif());

        $this->actingAs($target)
            ->get(route('pengawas.dashboard'))
            ->assertOk();
    }

    public function test_login_ditolak_jika_reset_kedaluwarsa_lebih_dari_30_menit(): void
    {
        User::factory()->pengawas()->create([
            'username' => 'telat.reset',
            'password_reset_started_at' => now()->subMinutes(31),
        ]);

        $this->from('/login')
            ->post('/login', [
                'identifier' => 'telat.reset',
                'password' => 'password',
            ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('auth');

        $this->assertGuest();
    }

    public function test_remember_me_login_berhasil_dan_membersihkan_percobaan(): void
    {
        $user = User::factory()->admin()->create([
            'email' => 'ingat@contoh.id',
            'username' => 'ingat',
        ]);

        $response = $this->post('/login', [
            'identifier' => 'ingat',
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty($user->refresh()->remember_token);
    }
}
