<?php

namespace Tests\Feature\Pengawas;

use App\Enums\StatusBarang;
use App\Enums\StatusUsulanPemusnahan;
use App\Models\Barang;
use App\Models\User;
use App\Models\UsulanPemusnahan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PemusnahanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function usulan(): UsulanPemusnahan
    {
        return UsulanPemusnahan::factory()->create([
            'barang_id' => Barang::factory()->tersedia()->berumurTahun(4)->create(['nama_barang' => 'Payung Tua'])->id,
            'diajukan_oleh' => User::factory()->admin()->create()->id,
        ]);
    }

    public function test_pengawas_melihat_usulan_pemusnahan(): void
    {
        $this->usulan();

        $response = $this->actingAs(User::factory()->pengawas()->create())
            ->get(route('pengawas.pemusnahan.index'));

        $response->assertOk();
        $response->assertSee('Payung Tua');
    }

    public function test_pengawas_menyetujui_usulan_dan_barang_menjadi_dimusanahkan(): void
    {
        $pengawas = User::factory()->pengawas()->create();
        $usulan = $this->usulan();

        $response = $this->actingAs($pengawas)
            ->patch(route('pengawas.pemusnahan.setujui', $usulan));

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $usulan->refresh();
        $this->assertSame(StatusUsulanPemusnahan::Disetujui, $usulan->status);
        $this->assertSame($pengawas->id, $usulan->disetujui_oleh);
        $this->assertNotNull($usulan->tanggal_keputusan);
        $this->assertSame(StatusBarang::Dimusnahkan, $usulan->barang->refresh()->status);
    }

    public function test_penolakan_wajib_menyertakan_alasan(): void
    {
        $usulan = $this->usulan();

        $response = $this->actingAs(User::factory()->pengawas()->create())
            ->patch(route('pengawas.pemusnahan.tolak', $usulan), ['alasan_pengawas' => '']);

        $response->assertSessionHasErrors('alasan_pengawas');
        $this->assertSame(StatusUsulanPemusnahan::Diajukan, $usulan->refresh()->status);
    }

    public function test_pengawas_menolak_usulan_dan_barang_tetap_tersedia(): void
    {
        $usulan = $this->usulan();

        $response = $this->actingAs(User::factory()->pengawas()->create())
            ->patch(route('pengawas.pemusnahan.tolak', $usulan), [
                'alasan_pengawas' => 'Barang masih layak disimpan.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $usulan->refresh();
        $this->assertSame(StatusUsulanPemusnahan::Ditolak, $usulan->status);
        $this->assertSame('Barang masih layak disimpan.', $usulan->alasan_pengawas);
        $this->assertSame(StatusBarang::Tersedia, $usulan->barang->refresh()->status);
    }

    public function test_usulan_yang_sudah_diputuskan_tidak_bisa_disetujui_lagi(): void
    {
        $pengawas = User::factory()->pengawas()->create();
        $usulan = $this->usulan();

        $this->actingAs($pengawas)->patch(route('pengawas.pemusnahan.setujui', $usulan))->assertSessionHas('status');
        $kedua = $this->actingAs($pengawas)->patch(route('pengawas.pemusnahan.setujui', $usulan));

        $kedua->assertSessionHas('error');
        $this->assertSame(StatusUsulanPemusnahan::Disetujui, $usulan->refresh()->status);
    }

    public function test_admin_tidak_dapat_mengakses_halaman_pemusnahan(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('pengawas.pemusnahan.index'))
            ->assertForbidden();
    }
}
