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
        $this->post(route('admin.arsip.ekspor'))->assertRedirect(route('login'));
    }

    public function test_pengawas_tidak_dapat_mengakses_arsip(): void
    {
        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($pengawas)->get(route('admin.arsip.index'))->assertForbidden();
        $this->actingAs($pengawas)->post(route('admin.arsip.ekspor'))->assertForbidden();
    }

    public function test_admin_dapat_membuka_halaman_arsip(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.arsip.index'))
            ->assertOk()
            ->assertSee('Impor dan Ekspor Data')
            ->assertSee('Unduh Data ZIP');
    }

    public function test_ekspor_mengunduh_zip_berisi_manifest_dan_data(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Kategori::factory()->create(['nama_kategori' => 'Aksesori']);
        Barang::factory()->create(['nama_barang' => 'Buku Catatan']);

        $response = $this->actingAs($this->admin())->post(route('admin.arsip.ekspor'));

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

    public function test_ekspor_dan_impor_memulihkan_foto_barang_ke_disk_publik(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $kategori = Kategori::factory()->create(['nama_kategori' => 'Perangkat Keras']);
        $foto = UploadedFile::fake()->image('mouse.png', 400, 400);
        $pathFoto = $foto->store('barang', 'public');

        Barang::factory()->create([
            'kategori_id' => $kategori->id,
            'nama_barang' => 'Mouse Nirkabel',
            'foto' => $pathFoto,
        ]);

        $response = $this->actingAs($this->admin())->post(route('admin.arsip.ekspor'));
        $response->assertOk();

        $pathUnduhan = $response->baseResponse->getFile()->getPathname();
        $salinanUpload = tempnam(sys_get_temp_dir(), 'arsip-salin-').'.zip';
        copy($pathUnduhan, $salinanUpload);

        Barang::query()->delete();
        Kategori::query()->delete();
        Storage::disk('public')->deleteDirectory('barang');

        $arsipUpload = new UploadedFile($salinanUpload, 'arsip-roundtrip.zip', 'application/zip', null, true);

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $arsipUpload,
                'mode' => 'abaikan',
            ])
            ->assertRedirect(route('admin.arsip.index'))
            ->assertSessionHasNoErrors();

        $barangPulih = Barang::query()->where('nama_barang', 'Mouse Nirkabel')->firstOrFail();
        $this->assertNotNull($barangPulih->foto);
        $this->assertStringStartsWith('barang/', $barangPulih->foto);
        Storage::disk('public')->assertExists($barangPulih->foto);
    }

    public function test_impor_menolak_manifest_tanpa_sidik_jari_sha256(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $path = tempnam(sys_get_temp_dir(), 'arsip-tanpa-hash-').'.zip';
        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('kategori.json', json_encode([['id' => 1, 'nama_kategori' => 'Tanpa Hash']]));
        $zip->addFromString('barang.json', '[]');
        $zip->addFromString('manifest.json', json_encode([
            'format' => 'lost-and-found-fasilkom',
            'versi' => 1,
        ]));
        $zip->close();

        $arsip = new UploadedFile($path, 'tanpa-hash.zip', 'application/zip', null, true);

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $arsip,
                'mode' => 'abaikan',
            ])
            ->assertSessionHasErrors('arsip');

        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Tanpa Hash']);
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

    public function test_ekspor_dengan_kata_sandi_menghasilkan_wadah_terenkripsi(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        Kategori::factory()->create(['nama_kategori' => 'Rahasia']);
        Barang::factory()->create(['nama_barang' => 'Buku Rahasia']);

        $response = $this->actingAs($this->admin())->post(route('admin.arsip.ekspor'), [
            'kata_sandi' => 'sandi-uji-123',
        ]);

        $response->assertOk();
        $pathUnduhan = $response->baseResponse->getFile()->getPathname();
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($pathUnduhan) === true);
        $this->assertSame(1, $zip->numFiles);
        $this->assertNotFalse($zip->locateName('arsip.lock'));
        $this->assertSame(false, $zip->locateName('manifest.json'));
        $wadah = json_decode((string) $zip->getFromName('arsip.lock'), true);
        $this->assertSame('lost-and-found-fasilkom-encrypted', $wadah['format']);
        $this->assertStringNotContainsString('Buku Rahasia', (string) $wadah['payload']);
        $zip->close();
    }

    public function test_impor_terenkripsi_terdeteksi_otomatis_dan_terpulihkan(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $terenkripsi = $this->buatArsipTerenkripsi('sandi-uji-123');

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $terenkripsi,
                'mode' => 'abaikan',
                'kata_sandi' => 'sandi-uji-123',
            ])
            ->assertRedirect(route('admin.arsip.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('kategori', ['nama_kategori' => 'Terenkripsi']);
        $this->assertDatabaseHas('barang', ['nama_barang' => 'Kunci Rahasia']);
    }

    public function test_impor_terenkripsi_tanpa_kata_sandi_ditolak(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $terenkripsi = $this->buatArsipTerenkripsi('sandi-uji-123');

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $terenkripsi,
                'mode' => 'abaikan',
            ])
            ->assertSessionHasErrors('arsip');

        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Terenkripsi']);
    }

    public function test_impor_terenkripsi_kata_sandi_salah_ditolak(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $terenkripsi = $this->buatArsipTerenkripsi('sandi-uji-123');

        $this->actingAs($this->admin())
            ->post(route('admin.arsip.impor'), [
                'arsip' => $terenkripsi,
                'mode' => 'abaikan',
                'kata_sandi' => 'sandi-salah-999',
            ])
            ->assertSessionHasErrors('arsip');

        $this->assertDatabaseMissing('kategori', ['nama_kategori' => 'Terenkripsi']);
    }

    /**
     * Buat arsip terenkripsi persis seperti ekspor: ZIP dalam dibungkus
     * menjadi satu-satunya entri arsip.lock (Argon2id + secretbox).
     */
    private function buatArsipTerenkripsi(string $kataSandi): UploadedFile
    {
        $kategori = json_encode([['id' => 9101, 'nama_kategori' => 'Terenkripsi']]);
        $barang = json_encode([[
            'id' => 9102,
            'kategori_id' => 9101,
            'nama_barang' => 'Kunci Rahasia',
            'nama_penemu' => null,
            'lokasi_penemuan' => 'Lobi',
            'tanggal_ditemukan' => '2026-11-01',
            'deskripsi' => 'Kunci rumah dengan gantungan.',
            'foto' => null,
            'status' => 'tersedia',
            'created_at' => '2026-11-01T08:00:00+07:00',
        ]]);

        $pathDalam = tempnam(sys_get_temp_dir(), 'arsip-dalam-').'.zip';
        $zipDalam = new ZipArchive;
        $zipDalam->open($pathDalam, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zipDalam->addFromString('kategori.json', $kategori);
        $zipDalam->addFromString('barang.json', $barang);
        $zipDalam->addFromString('manifest.json', json_encode([
            'format' => 'lost-and-found-fasilkom',
            'versi' => 1,
            'diekspor_pada' => '2026-12-14T00:00:00+07:00',
            'diekspor_oleh' => 'penguji',
            'sertakan_permintaan' => false,
            'jumlah' => ['kategori' => 1, 'barang' => 1],
            'sha256' => [
                'kategori.json' => hash('sha256', $kategori),
                'barang.json' => hash('sha256', $barang),
            ],
        ]));
        $zipDalam->close();

        $salt = random_bytes(16);
        $kunci = sodium_crypto_pwhash(SODIUM_CRYPTO_SECRETBOX_KEYBYTES, $kataSandi, $salt, SODIUM_CRYPTO_PWHASH_OPSLIMIT_INTERACTIVE, SODIUM_CRYPTO_PWHASH_MEMLIMIT_INTERACTIVE);
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox((string) file_get_contents($pathDalam), $nonce, $kunci);
        sodium_memzero($kunci);

        $pathLuar = tempnam(sys_get_temp_dir(), 'arsip-luar-').'.zip';
        $zipLuar = new ZipArchive;
        $zipLuar->open($pathLuar, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zipLuar->addFromString('arsip.lock', json_encode([
            'format' => 'lost-and-found-fasilkom-encrypted',
            'algoritma' => 'xchacha20-poly1305-arg2id',
            'salt' => base64_encode($salt),
            'nonce' => base64_encode($nonce),
            'payload' => base64_encode($cipher),
        ]));
        $zipLuar->close();

        return new UploadedFile($pathLuar, 'arsip-terenkripsi.zip', 'application/zip', null, true);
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

    public function test_halaman_arsip_menampilkan_antarmuka_terstruktur_tanpa_teks_usang_dan_dialog_konfirmasi(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.arsip.index'))
            ->assertOk()
            ->assertSee('Ekspor Data')
            ->assertSee('Impor Data')
            ->assertSee('manifest.json')
            ->assertSee('Abaikan yang sudah ada')
            ->assertSee('Timpa berdasarkan ID lama')
            ->assertSee('id="lf-confirm-dialog"', false)
            ->assertSee('Konfirmasi tindakan')
            ->assertDontSee('ui.confirm.')
            ->assertDontSee('Bila dicentang, arsip juga memuat')
            ->assertDontSee('style="', false);
    }
}
