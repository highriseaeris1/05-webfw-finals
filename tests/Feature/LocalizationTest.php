<?php

namespace Tests\Feature;

use App\Enums\StatusBarang;
use App\Enums\StatusPermintaan;
use App\Enums\StatusUsulanPemusnahan;
use App\Enums\UserRole;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_locale_default_adalah_indonesia(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('<html lang="id"', false)
            ->assertSee('Cek status');

        $this->assertSame('id', app()->getLocale());
    }

    public function test_html_lang_mengikuti_locale_aktif_di_semua_layout(): void
    {
        $barang = Barang::factory()->create(['status' => StatusBarang::Tersedia]);
        $admin = User::factory()->admin()->create();
        $pengawas = User::factory()->pengawas()->create();

        foreach ([
            $this->get(route('beranda')),
            $this->get(route('beranda.show', $barang)),
            $this->get(route('pengajuan.create', $barang)),
            $this->get(route('pengajuan.cek-status')),
            $this->get(route('login')),
            $this->actingAs($admin)->get(route('admin.dashboard')),
            $this->actingAs($pengawas)->get(route('pengawas.dashboard')),
        ] as $response) {
            $response->assertOk()
                ->assertSee('<html lang="id"', false);
        }

        auth()->logout();

        $this->withSession(['locale' => 'en']);

        foreach ([
            $this->get(route('beranda')),
            $this->get(route('beranda.show', $barang)),
            $this->get(route('pengajuan.create', $barang)),
            $this->get(route('pengajuan.cek-status')),
            $this->get(route('login')),
            $this->actingAs($admin)->get(route('admin.dashboard')),
            $this->actingAs($pengawas)->get(route('pengawas.dashboard')),
        ] as $response) {
            $response->assertOk()
                ->assertSee('<html lang="en"', false);
        }
    }

    public function test_post_locale_en_menyimpan_sesi_dan_cookie_lalu_kembali_ke_referer(): void
    {
        $response = $this->from(route('login'))
            ->post(route('locale.update'), ['locale' => 'en']);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('locale', 'en')
            ->assertCookie('lf_locale', 'en');

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('<html lang="en"', false);

        $this->assertSame('en', app()->getLocale());
    }

    public function test_post_locale_id_sesudah_en_mengganti_bahasa_kembali(): void
    {
        $this->from(route('beranda'))
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('locale', 'en')
            ->assertCookie('lf_locale', 'en');

        $this->from(route('beranda'))
            ->post(route('locale.update'), ['locale' => 'id'])
            ->assertRedirect(route('beranda'))
            ->assertSessionHas('locale', 'id')
            ->assertCookie('lf_locale', 'id');

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('<html lang="id"', false)
            ->assertSee('Cek status');
    }

    public function test_locale_tidak_valid_ditolak_tanpa_mengubah_sesi(): void
    {
        foreach (['fr', 'de', '', 'en-US', 'ID'] as $localeTidakValid) {
            $this->from(route('beranda'))
                ->post(route('locale.update'), ['locale' => $localeTidakValid])
                ->assertSessionHasErrors('locale');
        }

        $this->from(route('beranda'))
            ->post(route('locale.update'), [])
            ->assertSessionHasErrors('locale');

        $this->assertSame('id', session('locale', 'id'));
    }

    public function test_cookie_lf_locale_dipakai_bila_sesi_kosong(): void
    {
        $response = $this->withCookie('lf_locale', 'en')->get(route('beranda'));

        $response->assertOk()
            ->assertSee('<html lang="en"', false);

        $this->assertSame('en', app()->getLocale());
    }

    public function test_sesi_mengalahkan_cookie_bila_keduanya_ada(): void
    {
        $response = $this->withCookie('lf_locale', 'en')
            ->withSession(['locale' => 'id'])
            ->get(route('beranda'));

        $response->assertOk()
            ->assertSee('<html lang="id"', false);

        $this->assertSame('id', app()->getLocale());
    }

    public function test_cookie_tidak_valid_diabaikan_dan_fallback_ke_indonesia(): void
    {
        $response = $this->withCookie('lf_locale', 'fr')->get(route('beranda'));

        $response->assertOk()
            ->assertSee('<html lang="id"', false);

        $this->assertSame('id', app()->getLocale());
    }

    public function test_referer_luar_host_ditolak_untuk_mencegah_open_redirect(): void
    {
        $response = $this->from('https://evil.example/phish')
            ->post(route('locale.update'), ['locale' => 'en']);

        $response->assertRedirect(route('beranda'));
    }

    public function test_referer_host_sama_diterima_sebagai_tujuan_kembali(): void
    {
        $response = $this->from(route('pengajuan.cek-status'))
            ->post(route('locale.update'), ['locale' => 'en']);

        $response->assertRedirect(route('pengajuan.cek-status'));
    }

    public function test_tanpa_referer_kembali_ke_beranda(): void
    {
        $this->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('beranda'));
    }

    public function test_teks_publik_beralih_ke_bahasa_inggris(): void
    {
        auth()->logout();

        $this->withSession(['locale' => 'en']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Track status')
            ->assertSee('Staff sign in')
            ->assertDontSee('Visitor dashboard')
            ->assertDontSee('Dashboard pengunjung')
            ->assertDontSee('Cek status')
            ->assertDontSee('Masuk staf');

        $this->get(route('pengajuan.cek-status'))
            ->assertOk()
            ->assertSee('Track Request Status')
            ->assertSee('Receipt code')
            ->assertDontSee('Cek Status Permintaan');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Staff sign in')
            ->assertSee('Email or username')
            ->assertDontSee('Masuk panel staf')
            ->assertDontSee('Email atau username');
    }

    public function test_teks_panel_admin_dan_pengawas_beralih_ke_bahasa_inggris(): void
    {
        $admin = User::factory()->admin()->create();
        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($admin)
            ->withSession(['locale' => 'en'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Admin dashboard')
            ->assertSee('Requests')
            ->assertDontSee('Permintaan');

        $this->actingAs($pengawas)
            ->withSession(['locale' => 'en'])
            ->get(route('pengawas.dashboard'))
            ->assertOk()
            ->assertSee('Supervisor dashboard')
            ->assertSee('Report summary')
            ->assertDontSee('Laporan rekap');
    }

    public function test_kontrol_locale_adalah_tombol_ghost_satu_form_post(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('lf-locale-btn', false)
            ->assertSee('name="locale" value="en"', false)
            ->assertDontSee('name="locale" value="id"', false);

        $this->withSession(['locale' => 'en']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('lf-locale-btn', false)
            ->assertSee('name="locale" value="id"', false)
            ->assertDontSee('name="locale" value="en"', false);
    }

    public function test_label_enum_indonesia_tetap_verbatim(): void
    {
        $this->assertSame('Tersedia', StatusBarang::Tersedia->label());
        $this->assertSame('Diajukan', StatusBarang::Diajukan->label());
        $this->assertSame('Terambil', StatusBarang::Terambil->label());
        $this->assertSame('Dimusnahkan', StatusBarang::Dimusnahkan->label());
        $this->assertSame('Diajukan', StatusPermintaan::Diajukan->label());
        $this->assertSame('Disetujui', StatusPermintaan::Disetujui->label());
        $this->assertSame('Diambil', StatusPermintaan::Diambil->label());
        $this->assertSame('Ditolak', StatusPermintaan::Ditolak->label());
        $this->assertSame('Menunggu persetujuan', StatusUsulanPemusnahan::Diajukan->label());
        $this->assertSame('Disetujui', StatusUsulanPemusnahan::Disetujui->label());
        $this->assertSame('Ditolak', StatusUsulanPemusnahan::Ditolak->label());
        $this->assertSame('Admin', UserRole::Admin->label());
        $this->assertSame('Pengawas', UserRole::Pengawas->label());
    }

    public function test_label_enum_berbahasa_inggris(): void
    {
        app()->setLocale('en');

        $this->assertSame('Available', StatusBarang::Tersedia->label());
        $this->assertSame('Claimed', StatusBarang::Diajukan->label());
        $this->assertSame('Collected', StatusBarang::Terambil->label());
        $this->assertSame('Disposed of', StatusBarang::Dimusnahkan->label());
        $this->assertSame('Submitted', StatusPermintaan::Diajukan->label());
        $this->assertSame('Approved', StatusPermintaan::Disetujui->label());
        $this->assertSame('Collected', StatusPermintaan::Diambil->label());
        $this->assertSame('Rejected', StatusPermintaan::Ditolak->label());
        $this->assertSame('Awaiting approval', StatusUsulanPemusnahan::Diajukan->label());
        $this->assertSame('Approved', StatusUsulanPemusnahan::Disetujui->label());
        $this->assertSame('Rejected', StatusUsulanPemusnahan::Ditolak->label());
        $this->assertSame('Admin', UserRole::Admin->label());
        $this->assertSame('Supervisor', UserRole::Pengawas->label());
    }

    public function test_paginasi_kustom_mengikuti_bahasa_aktif(): void
    {
        Barang::factory()->count(12)->create(['status' => StatusBarang::Tersedia]);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('aria-label="Navigasi halaman"', false)
            ->assertSee('lf-pagination__summary', false)
            ->assertSee('lf-page-btn--active', false)
            ->assertSee('Menampilkan 1–9 dari 12 hasil');

        $this->withSession(['locale' => 'en'])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('aria-label="Pagination navigation"', false)
            ->assertSee('Showing 1–9 of 12 results');
    }

    public function test_badge_status_beralih_bahasa_di_pencarian_publik(): void
    {
        Barang::factory()->terambil()->create(['nama_barang' => 'Kunci Motor']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Sudah terambil');

        auth()->logout();

        $this->withSession(['locale' => 'en']);

        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Collected')
            ->assertDontSee('Sudah terambil');
    }
}
