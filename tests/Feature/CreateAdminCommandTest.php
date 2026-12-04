<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_membuat_admin_aktif(): void
    {
        $this->artisan('admin:create', [
            '--name' => 'Admin Produksi',
            '--username' => 'admin.produksi',
            '--email' => 'admin.produksi@contoh.id',
            '--password' => 'kata-sandi-kuat',
        ])->assertSuccessful();

        $admin = User::query()->where('username', 'admin.produksi')->firstOrFail();

        $this->assertSame('admin', $admin->role->value);
        $this->assertTrue($admin->is_active);
        $this->assertTrue(Hash::check('kata-sandi-kuat', $admin->password));
    }

    public function test_command_menolak_username_duplikat(): void
    {
        User::factory()->admin()->create(['username' => 'admin.produksi']);

        $this->artisan('admin:create', [
            '--name' => 'Admin Lain',
            '--username' => 'admin.produksi',
            '--email' => 'admin.lain@contoh.id',
            '--password' => 'kata-sandi-kuat',
        ])->assertFailed();

        $this->assertSame(0, User::query()->where('email', 'admin.lain@contoh.id')->count());
    }
}
