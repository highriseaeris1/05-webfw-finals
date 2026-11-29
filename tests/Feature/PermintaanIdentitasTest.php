<?php

namespace Tests\Feature;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PermintaanIdentitasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
    }

    public function test_admin_dapat_melihat_halaman_identitas(): void
    {
        $admin = User::factory()->admin()->create();
        $permintaan = Permintaan::factory()->create([
            'nama_pemohon' => 'Rina Amelia',
            'email' => 'rina@example.com',
            'foto_identitas' => 'pengajuan/identitas/ktp.jpg',
            'foto_selfie' => 'pengajuan/selfie/selfie.jpg',
        ]);

        Storage::disk('local')->put($permintaan->foto_identitas, 'ktp');
        Storage::disk('local')->put($permintaan->foto_selfie, 'selfie');

        $response = $this->actingAs($admin)->get(route('admin.permintaan.identitas', $permintaan));

        $response->assertOk();
        $response->assertSee('Rina Amelia');
        $response->assertSee('rina@example.com');
        $response->assertSee($permintaan->kode_resi);
    }

    public function test_tamu_diarahkan_ke_login_dan_pengawas_ditolak_dari_halaman_identitas(): void
    {
        $permintaan = Permintaan::factory()->create();
        $pengawas = User::factory()->pengawas()->create();

        $this->get(route('admin.permintaan.identitas', $permintaan))
            ->assertRedirect(route('login'));

        $this->actingAs($pengawas)
            ->get(route('admin.permintaan.identitas', $permintaan))
            ->assertForbidden();
    }

    public function test_admin_dapat_membuka_berkas_identitas_dan_selfie(): void
    {
        $admin = User::factory()->admin()->create();
        $permintaan = Permintaan::factory()->create([
            'foto_identitas' => 'pengajuan/identitas/ktp.jpg',
            'foto_selfie' => 'pengajuan/selfie/selfie.jpg',
        ]);

        Storage::disk('local')->put($permintaan->foto_identitas, 'ktp');
        Storage::disk('local')->put($permintaan->foto_selfie, 'selfie');

        $this->actingAs($admin)
            ->get(route('admin.permintaan.identitas.berkas', [$permintaan, 'identitas']))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.permintaan.identitas.berkas', [$permintaan, 'selfie']))
            ->assertOk();
    }

    public function test_tamu_dan_pengawas_tidak_dapat_membuka_berkas_identitas(): void
    {
        $permintaan = Permintaan::factory()->create([
            'foto_identitas' => 'pengajuan/identitas/ktp.jpg',
            'foto_selfie' => 'pengajuan/selfie/selfie.jpg',
        ]);

        Storage::disk('local')->put($permintaan->foto_identitas, 'ktp');
        Storage::disk('local')->put($permintaan->foto_selfie, 'selfie');

        $this->get(route('admin.permintaan.identitas.berkas', [$permintaan, 'identitas']))
            ->assertRedirect(route('login'));

        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($pengawas)
            ->get(route('admin.permintaan.identitas.berkas', [$permintaan, 'selfie']))
            ->assertForbidden();
    }

    public function test_berkas_identitas_yang_tidak_ada_menghasilkan_404(): void
    {
        $admin = User::factory()->admin()->create();
        $permintaan = Permintaan::factory()->create([
            'foto_identitas' => 'pengajuan/identitas/tidak-ada.jpg',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.permintaan.identitas.berkas', [$permintaan, 'identitas']))
            ->assertNotFound();
    }
}
