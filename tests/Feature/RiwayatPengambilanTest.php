<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\RiwayatPengambilan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiwayatPengambilanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function riwayat(string $kodeResi = 'LF-20261127-0001', string $namaPemohon = 'Nadia Putri'): RiwayatPengambilan
    {
        $permintaan = Permintaan::factory()->create([
            'kode_resi' => $kodeResi,
            'nama_pemohon' => $namaPemohon,
        ]);

        $barang = Barang::factory()->terambil()->create(['nama_barang' => 'Charger Laptop']);

        return RiwayatPengambilan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barang->id,
            'admin_id' => User::factory()->admin()->create()->id,
            'tanggal_diambil' => now(),
        ]);
    }

    public function test_admin_dapat_melihat_riwayat_pengambilan(): void
    {
        $this->riwayat();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.riwayat.index'));

        $response->assertOk();
        $response->assertSee('LF-20261127-0001');
        $response->assertSee('Nadia Putri');
        $response->assertSee('Charger Laptop');
    }

    public function test_pengawas_dapat_melihat_riwayat_pengambilan(): void
    {
        $this->riwayat();

        $response = $this->actingAs(User::factory()->pengawas()->create())
            ->get(route('pengawas.riwayat.index'));

        $response->assertOk();
        $response->assertSee('LF-20261127-0001');
    }

    public function test_pencarian_berdasarkan_kode_resi(): void
    {
        $this->riwayat('LF-20261127-0001', 'Nadia Putri');
        $this->riwayat('LF-20261127-0002', 'Dimas Pratama');

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.riwayat.index', ['q' => 'LF-20261127-0002']));

        $response->assertOk();
        $response->assertSee('Dimas Pratama');
        $response->assertDontSee('Nadia Putri');
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('pengawas.riwayat.index'))->assertRedirect(route('login'));
    }
}
