<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusBarang;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\User;
use App\Models\UsulanPemusnahan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BarangDeleteGuardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_barang_yang_pernah_masuk_permintaan_tidak_dapat_dihapus(): void
    {
        $barang = Barang::factory()->create(['status' => StatusBarang::Tersedia]);
        $permintaan = Permintaan::factory()->create();

        DetailPermintaan::create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barang->id,
        ]);

        $response = $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.barang.destroy', $barang));

        $response->assertRedirect(route('admin.barang.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('barang', ['id' => $barang->id]);
    }

    public function test_barang_yang_punya_usulan_pemusnahan_tidak_dapat_dihapus(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->create(['status' => StatusBarang::Tersedia]);

        UsulanPemusnahan::factory()->create([
            'barang_id' => $barang->id,
            'diajukan_oleh' => $admin->id,
        ]);

        $response = $this->actingAs($admin)
            ->delete(route('admin.barang.destroy', $barang));

        $response->assertRedirect(route('admin.barang.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('barang', ['id' => $barang->id]);
        $this->assertDatabaseHas('usulan_pemusnahan', ['barang_id' => $barang->id]);
    }
}
