<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusPermintaan;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BerkasPermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('local');
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function pengawas(): User
    {
        return User::factory()->pengawas()->create();
    }

    private function permintaanDenganBerkas(): Permintaan
    {
        $identitas = UploadedFile::fake()->image('ktp.jpg')->store('pengajuan/identitas', 'local');
        $selfie = UploadedFile::fake()->image('selfie.jpg')->store('pengajuan/selfie', 'local');

        return Permintaan::factory()->create([
            'nama_pemohon' => 'Rina Amelia',
            'foto_identitas' => $identitas,
            'foto_selfie' => $selfie,
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $permintaan = $this->permintaanDenganBerkas();

        $this->get(route('admin.permintaan.berkas.show', $permintaan))->assertRedirect(route('login'));
        $this->get(route('admin.permintaan.berkas.identitas', $permintaan))->assertRedirect(route('login'));
        $this->get(route('admin.permintaan.berkas.selfie', $permintaan))->assertRedirect(route('login'));
    }

    public function test_pengawas_tidak_dapat_mengakses_berkas(): void
    {
        $permintaan = $this->permintaanDenganBerkas();
        $pengawas = $this->pengawas();

        $this->actingAs($pengawas)->get(route('admin.permintaan.berkas.show', $permintaan))->assertForbidden();
        $this->actingAs($pengawas)->get(route('admin.permintaan.berkas.identitas', $permintaan))->assertForbidden();
        $this->actingAs($pengawas)->get(route('admin.permintaan.berkas.selfie', $permintaan))->assertForbidden();
    }

    public function test_admin_dapat_membuka_viewer_identitas(): void
    {
        $permintaan = $this->permintaanDenganBerkas();

        $this->actingAs($this->admin())
            ->get(route('admin.permintaan.berkas.show', $permintaan))
            ->assertOk()
            ->assertSee($permintaan->kode_resi)
            ->assertSee($permintaan->nama_pemohon)
            ->assertSee(route('admin.permintaan.berkas.identitas', $permintaan), false)
            ->assertSee(route('admin.permintaan.berkas.selfie', $permintaan), false);
    }

    public function test_admin_dapat_membuka_berkas_identitas_dan_selfie(): void
    {
        $permintaan = $this->permintaanDenganBerkas();
        $admin = $this->admin();

        $identitas = $this->actingAs($admin)->get(route('admin.permintaan.berkas.identitas', $permintaan));
        $identitas->assertOk();
        $this->assertStringStartsWith('image/', (string) $identitas->headers->get('content-type'));
        $this->assertStringContainsString('no-store', (string) $identitas->headers->get('cache-control'));

        $selfie = $this->actingAs($admin)->get(route('admin.permintaan.berkas.selfie', $permintaan));
        $selfie->assertOk();
        $this->assertStringStartsWith('image/', (string) $selfie->headers->get('content-type'));
        $this->assertStringContainsString('no-store', (string) $selfie->headers->get('cache-control'));
    }

    public function test_berkas_hilang_menampilkan_pesan_dan_404(): void
    {
        $permintaan = Permintaan::factory()->create([
            'foto_identitas' => 'private/identitas/tidak-ada.jpg',
            'foto_selfie' => 'private/selfie/tidak-ada.jpg',
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.permintaan.berkas.show', $permintaan))
            ->assertOk()
            ->assertSee('Berkas KTP/KTM tidak tersedia')
            ->assertSee('Berkas selfie tidak tersedia');

        $this->actingAs($admin)->get(route('admin.permintaan.berkas.identitas', $permintaan))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.permintaan.berkas.selfie', $permintaan))->assertNotFound();
    }

    public function test_tabel_permintaan_menampilkan_aksi_periksa_identitas_untuk_admin(): void
    {
        $permintaan = Permintaan::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.permintaan.index'))
            ->assertOk()
            ->assertSee(route('admin.permintaan.berkas.show', $permintaan), false)
            ->assertDontSee(route('admin.permintaan.setujui', $permintaan), false)
            ->assertDontSee(route('admin.permintaan.tolak', $permintaan), false);
    }

    public function test_halaman_periksa_menampilkan_data_lengkap_pengaju_dan_aksi_keputusan(): void
    {
        Storage::fake('public');

        $fotoBarang = UploadedFile::fake()->image('dompet.png', 400, 400)->store('barang', 'public');
        $barang = Barang::factory()->create(['foto' => $fotoBarang, 'nama_barang' => 'Dompet Hitam']);
        $permintaan = Permintaan::factory()->create([
            'status' => StatusPermintaan::Diajukan->value,
            'nomor_whatsapp' => '081299998888',
        ]);

        DetailPermintaan::create([
            'permintaan_id' => $permintaan->getKey(),
            'barang_id' => $barang->getKey(),
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.permintaan.berkas.show', $permintaan))
            ->assertOk()
            ->assertSee('081299998888')
            ->assertSee('Dompet Hitam')
            ->assertSee($fotoBarang)
            ->assertSee(route('admin.permintaan.setujui', $permintaan), false)
            ->assertSee(route('admin.permintaan.tolak', $permintaan), false);
    }
}
