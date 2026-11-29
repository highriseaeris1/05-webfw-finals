<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusBarang;
use App\Enums\StatusUsulanPemusnahan;
use App\Models\Barang;
use App\Models\User;
use App\Models\UsulanPemusnahan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UmurBarangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_melihat_barang_tersedia_yang_berumur_lebih_dari_setahun(): void
    {
        $barang = Barang::factory()->tersedia()->berumurTahun(2)->create(['nama_barang' => 'Payung Tua']);

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.umur-barang.index'));

        $response->assertOk();
        $response->assertSee('Payung Tua');
        $response->assertViewHas('rentang', '1');
        $this->assertSame(StatusBarang::Tersedia, $barang->refresh()->status);
    }

    public function test_barang_baru_atau_tidak_tersedia_tidak_muncul(): void
    {
        Barang::factory()->tersedia()->create([
            'nama_barang' => 'Barang Baru',
            'tanggal_ditemukan' => now()->subMonth()->toDateString(),
        ]);
        Barang::factory()->diajukan()->berumurTahun(2)->create(['nama_barang' => 'Barang Diajukan Tua']);

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.umur-barang.index'));

        $response->assertOk();
        $response->assertDontSee('Barang Baru');
        $response->assertDontSee('Barang Diajukan Tua');
    }

    public function test_filter_rentang_tiga_tahun_hanya_menampilkan_barang_lebih_tua(): void
    {
        Barang::factory()->tersedia()->berumurTahun(2)->create(['nama_barang' => 'Barang Dua Tahun']);
        Barang::factory()->tersedia()->berumurTahun(4)->create(['nama_barang' => 'Barang Empat Tahun']);

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.umur-barang.index', ['rentang' => '3']));

        $response->assertOk();
        $response->assertSee('Barang Empat Tahun');
        $response->assertDontSee('Barang Dua Tahun');
    }

    public function test_admin_dapat_mengajukan_pemusnahan(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->tersedia()->berumurTahun(4)->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.umur-barang.ajukan', $barang), ['alasan' => 'Sudah tiga tahun tidak diambil.']);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('usulan_pemusnahan', [
            'barang_id' => $barang->id,
            'diajukan_oleh' => $admin->id,
            'status' => StatusUsulanPemusnahan::Diajukan->value,
        ]);
    }

    public function test_barang_yang_belum_berumur_tiga_tahun_tidak_dapat_diajukan_pemusnahan(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->tersedia()->berumurTahun(2)->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.umur-barang.ajukan', $barang), ['alasan' => 'Baru dua tahun.']);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('usulan_pemusnahan', 0);
    }

    public function test_barang_tidak_tersedia_tidak_dapat_diajukan_pemusnahan(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->diajukan()->berumurTahun(4)->create();

        $response = $this->actingAs($admin)
            ->post(route('admin.umur-barang.ajukan', $barang), ['alasan' => 'Sudah tua.']);

        $response->assertSessionHas('error');
        $this->assertDatabaseCount('usulan_pemusnahan', 0);
    }

    public function test_usulan_ganda_untuk_barang_yang_sama_ditolak(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->tersedia()->berumurTahun(4)->create();

        UsulanPemusnahan::factory()->create([
            'barang_id' => $barang->id,
            'diajukan_oleh' => $admin->id,
        ]);

        $response = $this->actingAs($admin)
            ->post(route('admin.umur-barang.ajukan', $barang));

        $response->assertSessionHas('error');
        $this->assertSame(1, UsulanPemusnahan::query()->count());
    }

    public function test_pengawas_tidak_dapat_membuka_halaman_umur_barang(): void
    {
        $this->actingAs(User::factory()->pengawas()->create())
            ->get(route('admin.umur-barang.index'))
            ->assertForbidden();
    }
}
