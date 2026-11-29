<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusBarang;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\User;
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
}
