<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Layout publik memakai @vite; matikan Vite agar test tidak membutuhkan hasil build.
        $this->withoutVite();
    }

    public function test_beranda_menampilkan_barang_tersedia_dan_sudah_terambil(): void
    {
        Barang::factory()->create(['nama_barang' => 'Proyektor Epson']);
        Barang::factory()->terambil()->create(['nama_barang' => 'Kunci Motor']);
        Barang::factory()->dimusnahkan()->create(['nama_barang' => 'Botol Minum']);

        $response = $this->get(route('beranda'));

        $response->assertOk();
        $response->assertDontSee('Dashboard pengunjung');
        $response->assertSee('Riwayat Permintaan Anda');
        $response->assertSee('Proyektor Epson');
        $response->assertSee('Sudah terambil');
        $response->assertSee('Kunci Motor');
        $response->assertDontSee('Botol Minum');
    }

    public function test_pencarian_publik_berdasarkan_nama_barang(): void
    {
        Barang::factory()->create(['nama_barang' => 'Proyektor Epson']);
        Barang::factory()->create(['nama_barang' => 'Kunci Motor']);

        $response = $this->get(route('beranda', ['q' => 'Proyektor']));

        $response->assertOk();
        $response->assertSee('Proyektor Epson');
        $response->assertDontSee('Kunci Motor');
    }

    public function test_filter_kategori_publik(): void
    {
        $elektronik = Kategori::factory()->create(['nama_kategori' => 'Elektronik']);
        $dokumen = Kategori::factory()->create(['nama_kategori' => 'Dokumen']);

        Barang::factory()->create([
            'kategori_id' => $elektronik->getKey(),
            'nama_barang' => 'Charger Laptop',
        ]);
        Barang::factory()->create([
            'kategori_id' => $dokumen->getKey(),
            'nama_barang' => 'KTM Fasilkom',
        ]);

        $response = $this->get(route('beranda', ['kategori_id' => $elektronik->getKey()]));

        $response->assertOk();
        $response->assertSee('Charger Laptop');
        $response->assertDontSee('KTM Fasilkom');
    }

    public function test_detail_barang_tersedia_menampilkan_tombol_ajukan(): void
    {
        $barang = Barang::factory()->create(['nama_barang' => 'Proyektor Epson']);

        $response = $this->get(route('beranda.show', $barang));

        $response->assertOk();
        $response->assertSee('Proyektor Epson');
        $response->assertSee('Ajukan pengambilan');
        $response->assertSee(route('pengajuan.create', $barang), false);
    }

    public function test_detail_barang_terambil_tidak_menampilkan_tombol_ajukan(): void
    {
        $barang = Barang::factory()->terambil()->create(['nama_barang' => 'Kunci Motor']);

        $response = $this->get(route('beranda.show', $barang));

        $response->assertOk();
        $response->assertSee('Kunci Motor');
        $response->assertSee('sudah diambil');
        // Tombol "Ajukan pengambilan" boleh muncul hanya di dalam dialog panduan
        // (mockup pratinjau), bukan sebagai aksi di halaman detail barang.
        $html = (string) $response->getContent();
        $mulai = strpos($html, '<dialog id="visitor-guide-dialog"');
        $selesai = strpos($html, '</dialog>');
        $konten = ($mulai === false || $selesai === false)
            ? $html
            : substr($html, 0, $mulai).substr($html, $selesai + strlen('</dialog>'));
        $this->assertStringNotContainsString('Ajukan pengambilan', $konten);
    }

    public function test_detail_barang_dimusnahkan_404(): void
    {
        $barang = Barang::factory()->dimusnahkan()->create();

        $this->get(route('beranda.show', $barang))->assertNotFound();
    }

    public function test_judul_beranda_menampilkan_cari_barang_hilang_di_fasilkom_unsika(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('<title>Cari barang hilang di Fasilkom UNSIKA', false);

        $this->withSession(['locale' => 'en'])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('<title>Find lost items at Fasilkom UNSIKA', false);
    }

    public function test_halaman_404_memakai_header_dan_kartu_seragam_tanpa_subjudul_ganda(): void
    {
        $this->get('/halaman-yang-tidak-ada')
            ->assertNotFound()
            ->assertSee('lf-header', false)
            ->assertSee('lf-auth-shell lf-auth-card', false)
            ->assertDontSee('2026 Fasilkom UNSIKA');
    }

    public function test_foto_barang_di_beranda_dan_detail_memuat_pemicu_lightbox(): void
    {
        Storage::fake('public');

        $foto = UploadedFile::fake()->image('tas.png', 400, 400)->store('barang', 'public');
        $barang = Barang::factory()->create([
            'nama_barang' => 'Tas Abu',
            'foto' => $foto,
        ]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('id="lf-image-lightbox"', false)
            ->assertSee('data-lightbox-src="', false);

        $this->get(route('beranda.show', $barang))
            ->assertOk()
            ->assertSee('id="lf-image-lightbox"', false)
            ->assertSee('data-lightbox-src="', false);
    }
}
