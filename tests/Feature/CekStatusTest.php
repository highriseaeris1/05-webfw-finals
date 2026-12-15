<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class CekStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        $this->withoutVite();
    }

    public function test_halaman_cek_status_dapat_dibuka(): void
    {
        $this->get(route('pengajuan.cek-status'))
            ->assertOk()
            ->assertSee('Cek Status Permintaan');
    }

    public function test_kode_resi_valid_menampilkan_status_dan_alasan(): void
    {
        $permintaan = Permintaan::factory()->create([
            'kode_resi' => 'LF-20261129-0001',
            'nomor_permintaan' => 'REQ-0001',
            'nama_pemohon' => 'Rina Amelia',
            'status' => 'ditolak',
            'alasan_admin' => 'Ciri barang tidak sesuai dengan data pemohon.',
        ]);

        $response = $this->get(route('pengajuan.cek-status', [
            'kode_resi' => 'LF-20261129-0001',
        ]));

        $response->assertOk();
        $response->assertSee('LF-20261129-0001');
        $response->assertSee(Str::mask('Rina Amelia', '*', 1));
        $response->assertDontSee('Rina Amelia');
        $response->assertSee('Ditolak');
        $response->assertDontSee('Ciri barang tidak sesuai dengan data pemohon.');
        $response->assertDontSee($permintaan->foto_identitas);
    }

    public function test_kode_resi_tidak_ditemukan_menampilkan_pesan(): void
    {
        $response = $this->get(route('pengajuan.cek-status', [
            'kode_resi' => 'LF-20990101-0001',
        ]));

        $response->assertOk();
        $response->assertSee('Kode resi tidak ditemukan');
    }

    public function test_kode_resi_huruf_kecil_tetap_ditemukan(): void
    {
        Permintaan::factory()->create([
            'kode_resi' => 'LF-20261129-0002',
            'nomor_permintaan' => 'REQ-0002',
        ]);

        $response = $this->get(route('pengajuan.cek-status', [
            'kode_resi' => 'lf-20261129-0002',
        ]));

        $response->assertOk();
        $response->assertSee('LF-20261129-0002');
    }

    public function test_kode_resi_terlalu_panjang_ditolak(): void
    {
        $response = $this->get(route('pengajuan.cek-status', [
            'kode_resi' => str_repeat('A', 21),
        ]));

        $response->assertSessionHasErrors('kode_resi');
    }

    public function test_format_kode_resi_tidak_valid_ditolak(): void
    {
        $response = $this->get(route('pengajuan.cek-status', [
            'kode_resi' => 'ABC-123',
        ]));

        $response->assertSessionHasErrors([
            'kode_resi' => 'Format kode resi tidak valid. Contoh: LF-99991120-001.',
        ]);
    }

    public function test_cek_status_menampilkan_foto_barang_yang_diajukan(): void
    {
        Storage::fake('public');

        $foto = UploadedFile::fake()->image('pensil.jpg', 400, 400)->store('barang', 'public');
        $barang = Barang::factory()->create([
            'nama_barang' => 'Pensil Biru',
            'foto' => $foto,
        ]);
        $permintaan = Permintaan::factory()->create([
            'kode_resi' => 'LF-20261215-0099',
            'nomor_permintaan' => 'REQ-0099',
        ]);

        DetailPermintaan::create([
            'permintaan_id' => $permintaan->getKey(),
            'barang_id' => $barang->getKey(),
        ]);

        $this->get(route('pengajuan.cek-status', ['kode_resi' => 'LF-20261215-0099']))
            ->assertOk()
            ->assertSee('Pensil Biru')
            ->assertSee($foto);
    }
}
