<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class ArsipDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('admin.arsip.index'))->assertRedirect(route('login'));
        $this->get(route('admin.arsip.ekspor'))->assertRedirect(route('login'));
    }

    public function test_pengawas_tidak_dapat_mengakses_arsip(): void
    {
        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($pengawas)->get(route('admin.arsip.index'))->assertForbidden();
        $this->actingAs($pengawas)->get(route('admin.arsip.ekspor'))->assertForbidden();
    }

    public function test_admin_dapat_membuka_halaman_arsip(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.arsip.index'))
            ->assertOk()
            ->assertSee('Impor dan Ekspor Arsip Data')
            ->assertSee('Unduh Arsip ZIP');
    }

    public function test_ekspor_mengunduh_zip_berisi_manifest_dan_data(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Kategori::factory()->create(['nama_kategori' => 'Aksesori']);
        Barang::factory()->create(['nama_barang' => 'Buku Catatan']);

        $response = $this->actingAs($this->admin())->get(route('admin.arsip.ekspor'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/zip');

        $pathUnduhan = $response->baseResponse->getFile()->getPathname();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($pathUnduhan) === true);

        $manifest = json_decode((string) $zip->getFromName('manifest.json'), true);
        $this->assertSame('lost-and-found-fasilkom', $manifest['format']);
        $this->assertArrayHasKey('kategori.json', $manifest['sha256']);

        $barang = json_decode((string) $zip->getFromName('barang.json'), true);
        $this->assertNotEmpty($barang);
        $this->assertSame('Buku Catatan', $barang[0]['nama_barang']);

        $zip->close();
    }

    public function test_impor_zip_valid_memulihkan_data(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $kategori = $this->buatArsip([
            'kategori.json' => json_encode([['id' => 9001, 'nama_kategori' => 'Restorasi']]),
            'barang.json' => json_encode([[
                'id' => 9002,
                'kategori_id' => 9001,
                'nama_barang' => 'Payung Hitam',
                'nama_penemu' => null,
                'lokasi_penemuan' => 'Lobi',
                'tanggal_ditemukan' => '2026-11-01',
                'deskripsi' => 'Payung hitam polos.',
                'foto' => null,
                'status' => 'tersedia',
                'created_at' => '2026-11-01T08:00:00+07:00',
            ]]),
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $kategori,
                'mode' => 'abaikan',
            ])
            ->assertRedirect(route('admin.arsip.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Restorasi']);
        $this->assertDatabaseHas('barang', ['nama_barang' => 'Payung Hitam']);
    }

    public function test_impor_menolak_zip_tak_valid_tanpa_mengubah_data(): void
    {
        Storage::fake('local');

        $rusak = UploadedFile::fake()->createWithContent('arsip.zip', 'ini bukan zip sama sekali');
        $jumlahSebelum = Barang::count();

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $rusak,
                'mode' => 'abaikan',
            ])
            ->assertRedirect(route('admin.arsip.index'))
            ->assertSessionHasErrors('arsip');

        $this->assertSame($jumlahSebelum, Barang::count());
    }

    public function test_impor_menolak_jalur_traversal(): void
    {
        Storage::fake('local');

        $berbahaya = $this->buatArsip([
            'kategori.json' => json_encode([['id' => 1, 'nama_kategori' => 'Uji']]),
            'barang.json' => '[]',
            '../jahat.txt' => 'jahat',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $berbahaya,
                'mode' => 'abaikan',
            ])
            ->assertSessionHasErrors('arsip');

        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Uji']);
    }

    public function test_impor_menolak_berkas_bukan_gambar(): void
    {
        Storage::fake('local');

        $berkas = $this->buatArsip([
            'kategori.json' => json_encode([['id' => 1, 'nama_kategori' => 'Uji Gambar']]),
            'barang.json' => json_encode([[
                'id' => 2,
                'kategori_id' => 1,
                'nama_barang' => 'Barang Uji',
                'nama_penemu' => null,
                'lokasi_penemuan' => 'Lobi',
                'tanggal_ditemukan' => '2026-11-01',
                'deskripsi' => 'Uji.',
                'foto' => 'x.jpg',
                'status' => 'tersedia',
                'created_at' => '2026-11-01T08:00:00+07:00',
            ]]),
            'foto/x.jpg' => '<?php echo "bukan gambar"; ?>',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $berkas,
                'mode' => 'abaikan',
            ])
            ->assertSessionHasErrors('arsip');

        $this->assertDatabaseMissing('barang', ['nama_barang' => 'Barang Uji']);
    }

    /**
     * Buat berkas ZIP uji dengan manifest valid dan sidik jari benar.
     *
     * @param  array<string, string>  $berkasTambahan
     */
    private function buatArsip(array $berkasTambahan): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'arsip-uji-').'.zip';
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $kategori = $berkasTambahan['kategori.json'] ?? '[]';
        $barang = $berkasTambahan['barang.json'] ?? '[]';
        unset($berkasTambahan['kategori.json'], $berkasTambahan['barang.json']);

        $zip->addFromString('kategori.json', $kategori);
        $zip->addFromString('barang.json', $barang);
        $zip->addFromString('manifest.json', json_encode([
            'format' => 'lost-and-found-fasilkom',
            'versi' => 1,
            'diekspor_pada' => '2026-12-14T00:00:00+07:00',
            'diekspor_oleh' => 'penguji',
            'sertakan_permintaan' => false,
            'jumlah' => ['kategori' => 0, 'barang' => 0],
            'sha256' => [
                'kategori.json' => hash('sha256', $kategori),
                'barang.json' => hash('sha256', $barang),
            ],
        ]));

        foreach ($berkasTambahan as $nama => $isi) {
            $zip->addFromString($nama, $isi);
        }

        $zip->close();

        return new UploadedFile($path, 'arsip-uji.zip', 'application/zip', null, true);
    }
}
