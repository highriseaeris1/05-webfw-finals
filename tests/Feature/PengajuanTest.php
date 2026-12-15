<?php

namespace Tests\Feature;

use App\Enums\StatusBarang;
use App\Enums\StatusPermintaan;
use App\Enums\StatusUsulanPemusnahan;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\User;
use App\Models\UsulanPemusnahan;
use App\Services\PengajuanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Cache::flush();
        $this->withoutVite();
    }

    protected function tearDown(): void
    {
        DetailPermintaan::flushEventListeners();

        parent::tearDown();
    }

    public function test_form_pengajuan_menampilkan_nama_barang(): void
    {
        $barang = Barang::factory()->create(['nama_barang' => 'Proyektor Epson']);

        $response = $this->get(route('pengajuan.create', $barang));

        $response->assertOk();
        $response->assertSee('Proyektor Epson');
        $response->assertSee('Ajukan Pengambilan Barang');
        $response->assertSee('NPM atau NIP');
        $response->assertDontSee('NPM atau NIK');
    }

    public function test_form_pengajuan_404_untuk_barang_tidak_tersedia(): void
    {
        $barang = Barang::factory()->terambil()->create();

        $this->get(route('pengajuan.create', $barang))->assertNotFound();
    }

    public function test_pengajuan_sukses_membuat_permintaan_dan_detail(): void
    {
        $barang = Barang::factory()->create(['nama_barang' => 'Proyektor Epson']);

        $response = $this->post(route('pengajuan.store', $barang), $this->dataPengajuan());

        $response->assertRedirect(route('pengajuan.berhasil'));
        $response->assertSessionHas('kode_resi');

        $permintaan = Permintaan::query()->firstOrFail();

        $this->assertSame(StatusPermintaan::Diajukan, $permintaan->status);
        $this->assertNotNull($permintaan->consent_at);
        $this->assertMatchesRegularExpression('/^LF-\d{8}-0001$/', $permintaan->kode_resi);
        $this->assertDatabaseCount('permintaan', 1);
        $this->assertDatabaseCount('detail_permintaan', 1);
        $this->assertDatabaseHas('detail_permintaan', [
            'permintaan_id' => $permintaan->getKey(),
            'barang_id' => $barang->getKey(),
        ]);
        $this->assertSame(StatusBarang::Diajukan, $barang->refresh()->status);
        Storage::disk('local')->assertExists($permintaan->foto_identitas);
        Storage::disk('local')->assertExists($permintaan->foto_selfie);

        $this->get(route('pengajuan.berhasil'))
            ->assertOk()
            ->assertSee($permintaan->kode_resi)
            ->assertSee('hanya tersimpan di browser perangkat ini')
            ->assertSee('lf_riwayat', false);
    }

    public function test_pengajuan_ditolak_bila_barang_tidak_tersedia(): void
    {
        $barang = Barang::factory()->diajukan()->create();

        $response = $this->post(route('pengajuan.store', $barang), $this->dataPengajuan());

        $response->assertSessionHasErrors('barang');
        $this->assertDatabaseCount('permintaan', 0);
        $this->assertDatabaseCount('detail_permintaan', 0);
        $this->assertSame(StatusBarang::Diajukan, $barang->refresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('pengajuan'));
    }

    public function test_pengajuan_ditolak_bila_barang_sudah_punya_permintaan_aktif(): void
    {
        $barang = Barang::factory()->create();
        $permintaanAktif = Permintaan::factory()->create([
            'kode_resi' => 'LF-20260101-0001',
            'nomor_permintaan' => 'REQ-0001',
            'status' => StatusPermintaan::Diajukan,
        ]);

        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaanAktif->getKey(),
            'barang_id' => $barang->getKey(),
        ]);

        $response = $this->post(route('pengajuan.store', $barang), $this->dataPengajuan());

        $response->assertSessionHasErrors('barang');
        $this->assertDatabaseCount('permintaan', 1);
        $this->assertDatabaseCount('detail_permintaan', 1);
        $this->assertSame(StatusBarang::Tersedia, $barang->refresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('pengajuan'));
    }

    public function test_pengajuan_wajib_menyetujui_pemrosesan_data_identitas(): void
    {
        $barang = Barang::factory()->create();
        $data = $this->dataPengajuan();
        unset($data['persetujuan']);

        $response = $this->post(route('pengajuan.store', $barang), $data);

        $response->assertSessionHasErrors([
            'persetujuan' => 'Anda harus menyetujui pemberitahuan pemrosesan data identitas.',
        ]);
        $this->assertDatabaseCount('permintaan', 0);
    }

    public function test_validasi_pengajuan_menolak_email_berkas_dan_ukuran(): void
    {
        $barang = Barang::factory()->create();

        $response = $this->post(route('pengajuan.store', $barang), array_merge($this->dataPengajuan(), [
            'email' => 'bukan-email',
        ]));
        $response->assertSessionHasErrors(['email' => 'Format email tidak valid.']);

        $response = $this->post(route('pengajuan.store', $barang), array_merge($this->dataPengajuan(), [
            'foto_identitas' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]));
        $response->assertSessionHasErrors(['foto_identitas' => 'Foto KTP atau KTM harus berformat JPG, JPEG, atau PNG.']);

        $response = $this->post(route('pengajuan.store', $barang), array_merge($this->dataPengajuan(), [
            'foto_identitas' => UploadedFile::fake()->image('ktp.jpg', 800, 600)->size(3000),
        ]));
        $response->assertSessionHasErrors(['foto_identitas' => 'Foto KTP atau KTM maksimal 2048 KB.']);

        $this->assertDatabaseCount('permintaan', 0);
        $this->assertDatabaseCount('detail_permintaan', 0);
        $this->assertSame(StatusBarang::Tersedia, $barang->refresh()->status);
    }

    public function test_foto_identitas_yang_terlalu_kecil_ditolak(): void
    {
        $barang = Barang::factory()->create();

        $response = $this->post(route('pengajuan.store', $barang), array_merge($this->dataPengajuan(), [
            'foto_identitas' => UploadedFile::fake()->image('ktp.jpg', 200, 200),
        ]));

        $response->assertSessionHasErrors([
            'foto_identitas' => 'Foto KTP atau KTM harus berukuran 300–4000 piksel per sisi.',
        ]);
        $this->assertDatabaseCount('permintaan', 0);
    }

    public function test_pengajuan_atomik_bila_detail_gagal_disimpan(): void
    {
        $barang = Barang::factory()->create();
        $data = $this->dataPengajuan();

        DetailPermintaan::creating(function (DetailPermintaan $detail): void {
            throw new RuntimeException('Simulasi gagal menyimpan detail.');
        });

        try {
            app(PengajuanService::class)->buat(
                $barang,
                [
                    'nama_pemohon' => $data['nama_pemohon'],
                    'email' => $data['email'],
                    'npm_nik' => $data['npm_nik'],
                ],
                $data['foto_identitas'],
                $data['foto_selfie'],
            );

            $this->fail('Pengajuan seharusnya gagal.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulasi gagal menyimpan detail.', $exception->getMessage());
        } finally {
            DetailPermintaan::flushEventListeners();
        }

        $this->assertDatabaseCount('permintaan', 0);
        $this->assertDatabaseCount('detail_permintaan', 0);
        $this->assertSame(StatusBarang::Tersedia, $barang->refresh()->status);
        $this->assertSame([], Storage::disk('local')->allFiles('pengajuan'));
    }

    public function test_pengajuan_ditolak_jika_barang_memiliki_usulan_pemusnahan_aktif(): void
    {
        $admin = User::factory()->admin()->create();
        $barang = Barang::factory()->create([
            'status' => StatusBarang::Tersedia->value,
        ]);

        UsulanPemusnahan::create([
            'barang_id' => $barang->getKey(),
            'diajukan_oleh' => $admin->getKey(),
            'status' => StatusUsulanPemusnahan::Diajukan->value,
            'alasan' => 'Sudah melampaui masa simpan.',
            'tanggal_pengajuan' => now(),
        ]);

        $this->post(route('pengajuan.store', $barang), $this->dataPengajuan())
            ->assertSessionHasErrors('barang');

        $this->assertDatabaseCount('permintaan', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('pengajuan'));
    }

    /**
     * @return array{nama_pemohon: string, email: string, npm_nik: string, foto_identitas: UploadedFile, foto_selfie: UploadedFile}
     */
    private function dataPengajuan(): array
    {
        return [
            'nama_pemohon' => 'Rina Amelia',
            'email' => 'rina@example.com',
            'npm_nik' => '1234567890',
            'foto_identitas' => UploadedFile::fake()->image('ktp.jpg', 800, 600),
            'foto_selfie' => UploadedFile::fake()->image('selfie.jpg', 800, 600),
            'persetujuan' => '1',
        ];
    }
}
