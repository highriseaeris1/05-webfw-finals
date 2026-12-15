<?php

namespace Tests\Feature;

use App\Enums\StatusBarang;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitorGuideTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_pemicu_tunggal_di_header_publik_tanpa_duplikat_strip(): void
    {
        $barang = Barang::factory()->create(['status' => StatusBarang::Tersedia]);

        $beranda = $this->get(route('beranda'));

        $beranda->assertOk()
            ->assertSee('data-dialog-open="visitor-guide-dialog"', false)
            ->assertSee('id="visitor-guide-dialog"', false)
            ->assertDontSee('lf-guide-strip', false);

        $this->assertSame(
            1,
            substr_count((string) $beranda->getContent(), 'data-dialog-open="visitor-guide-dialog"'),
            'Pemicu panduan di beranda harus tunggal dari header publik.',
        );

        foreach ([
            route('beranda.show', $barang),
            route('pengajuan.create', $barang),
            route('pengajuan.cek-status'),
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('data-dialog-open="visitor-guide-dialog"', false)
                ->assertSee('id="visitor-guide-dialog"', false)
                ->assertDontSee('lf-guide-strip', false);
        }
    }

    public function test_pemicu_dan_dialog_tidak_ada_di_panel_dan_login(): void
    {
        $admin = User::factory()->admin()->create();
        $pengawas = User::factory()->pengawas()->create();

        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('visitor-guide-dialog', false);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('visitor-guide-dialog', false);

        $this->actingAs($pengawas)
            ->get(route('pengawas.dashboard'))
            ->assertOk()
            ->assertDontSee('visitor-guide-dialog', false);
    }

    public function test_dialog_indonesia_memuat_salinan_lengkap(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('Panduan Pengajuan Barang')
            ->assertSee('Cari dan verifikasi barang')
            ->assertSee('barang yang sesuai')
            ->assertSee('Siapkan foto asli')
            ->assertSee('KTP atau KTM')
            ->assertSee('bersama barang yang diklaim')
            ->assertSee('Ajukan permohonan klaim')
            ->assertSee('tanpa membuat akun')
            ->assertSee('LF-YYYYMMDD-NNNN')
            ->assertSee('Simpan kode resi')
            ->assertSee('Pantau status secara online')
            ->assertSee('bawa identitas asli dan kode resi')
            ->assertSee('Tata Usaha Fasilkom')
            ->assertSee('Data Anda bersifat private')
            ->assertSee('hanya dikelola oleh Admin')
            ->assertSee('Foto KTP/KTM dan swafoto')
            ->assertSee('tidak ditampilkan ke publik')
            ->assertSee('Lacak status')
            ->assertSee('Tutup');
    }

    public function test_dialog_inggris_memuat_salinan_lengkap(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get(route('beranda'));

        $response->assertOk()
            ->assertSee('Item Claim Guide')
            ->assertSee('Find and verify the item')
            ->assertSee('Prepare your original ID photo')
            ->assertSee('together with the claimed item')
            ->assertSee('Submit a claim request')
            ->assertSee('without creating an account')
            ->assertSee('Track the status online')
            ->assertSee('bring your original ID and receipt code')
            ->assertSee('Fasilkom Administration')
            ->assertSee('Your data is private')
            ->assertSee('managed only by Admins')
            ->assertSee('Track status')
            ->assertSee('Close');
    }

    public function test_pemicu_halus_di_formulir_klaim(): void
    {
        $barang = Barang::factory()->create(['status' => StatusBarang::Tersedia]);

        $this->get(route('pengajuan.create', $barang))
            ->assertOk()
            ->assertSee('Lihat panduan pengajuan')
            ->assertSee('data-dialog-open="visitor-guide-dialog"', false)
            ->assertSee('Isi data diri dan unggah identitas. Tidak perlu login.')
            ->assertSee('Semua kolom wajib diisi. Kode resi akan muncul setelah pengajuan berhasil.')
            ->assertSee('Format JPG, JPEG, atau PNG. Maksimal 2 MB.')
            ->assertSee('Setelah pengajuan dikirim, segera screenshot atau catat kode resi Anda')
            ->assertDontSee('Screenshot atau catat kode resi ini sekarang');

        $this->withSession(['locale' => 'en'])
            ->get(route('pengajuan.create', $barang))
            ->assertOk()
            ->assertSee('View claim guide')
            ->assertSee('Fill in your details and upload your ID. No login required.')
            ->assertSee('All fields are required. Your receipt code will appear after submission.')
            ->assertSee('JPG, JPEG, or PNG format. Maximum 2 MB.')
            ->assertSee('Once submitted, immediately screenshot or note your receipt code')
            ->assertDontSee('Screenshot or note this receipt code now');
    }

    public function test_beranda_dan_panduan_memuat_catatan_perangkat_pribadi_dan_grid_terambil(): void
    {
        Barang::factory()->terambil()->create(['nama_barang' => 'Kunci Motor']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertDontSee('lf-hint-inline', false)
            ->assertSee('Tanpa akun masuk: riwayat hanya di browser ini.')
            ->assertSee('lf-list-title', false)
            ->assertSee('lf-list-cat', false)
            ->assertSee('lf-list-date', false);

        $this->withSession(['locale' => 'en'])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('No sign-in: history lives only in this browser.');
    }

    public function test_mockup_panduan_inert_tidak_ada_form(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk();
        $konten = (string) $response->getContent();
        $mulai = strpos($konten, '<dialog id="visitor-guide-dialog"');
        $selesai = strpos($konten, '</dialog>');
        $this->assertNotFalse($mulai);
        $this->assertNotFalse($selesai);
        $dialog = substr($konten, $mulai, $selesai - $mulai);
        $this->assertStringNotContainsString('<form', $dialog);
        $this->assertStringContainsString('inert', $dialog);
    }

    public function test_pemicu_header_berbahasa_inggris(): void
    {
        Barang::factory()->create(['status' => StatusBarang::Tersedia]);

        $this->withSession(['locale' => 'en'])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('>Guide<', false);
    }
}
