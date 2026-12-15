<?php

namespace Tests\Feature;

use App\Enums\StatusBarang;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class FooterIdentitasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_footer_identitas_tampil_sekali_di_halaman_publik_dan_login(): void
    {
        $barang = Barang::factory()->create([
            'status' => StatusBarang::Tersedia,
        ]);

        foreach ([
            route('beranda'),
            route('beranda.show', $barang),
            route('pengajuan.create', $barang),
            route('pengajuan.cek-status'),
            route('login'),
            route('tim-pengembang'),
        ] as $url) {
            $this->assertFooterTampilSekali($this->get($url));
        }
    }

    public function test_footer_identitas_tidak_tampil_di_panel_admin_dan_pengawas(): void
    {
        $admin = User::factory()->admin()->create();
        $pengawas = User::factory()->pengawas()->create();

        $halaman = [
            $this->actingAs($admin)->get(route('admin.dashboard')),
            $this->actingAs($admin)->get(route('admin.barang.index')),
            $this->actingAs($pengawas)->get(route('pengawas.dashboard')),
            $this->actingAs($pengawas)->get(route('pengawas.laporan.index')),
        ];

        foreach ($halaman as $response) {
            $response->assertOk();
            $response->assertDontSee('footer-identitas', false);
        }
    }

    public function test_footer_identitas_tampil_di_halaman_403(): void
    {
        $pengawas = User::factory()->pengawas()->create();

        $this->assertFooterTampilSekali(
            $this->actingAs($pengawas)->get(route('admin.barang.index')),
            403,
        );
    }

    public function test_footer_memuat_lambang_unsika_dan_tautan_pengelola(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('footer-identitas', false)
            ->assertSee('images/unsika-emblem.png', false)
            ->assertSee('Universitas Singaperbangsa Karawang')
            ->assertSee('Fakultas Ilmu Komputer, Universitas Singaperbangsa Karawang')
            ->assertSee('Jl. H.S. Ronggowaluyo, Puseurjaya, Telukjambe Timur, Karawang, Jawa Barat 41363')
            ->assertSee('Tata Usaha Fakultas Ilmu Komputer')
            ->assertSee('Fasilkom UNSIKA')
            ->assertSee('fasilkom@unsika.ac.id')
            ->assertSee('+62 878-9631-4494')
            ->assertSee(route('tim-pengembang'), false)
            ->assertSee('https://www.instagram.com/fasilkomunsika/', false)
            ->assertDontSee('https://www.instagram.com/official.unsika/', false)
            ->assertDontSee('info@unsika.ac.id')
            ->assertDontSee('Hideo Kojima')
            ->assertDontSee('@highriseaeris1')
            ->assertDontSee('team-members-popover', false)
            ->assertDontSee('Ketua')
            ->assertDontSee('Koordinator');
    }

    public function test_footer_hanya_memakai_satu_lambang(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('footer-identitas__emblem', false)
            ->assertSee('footer-identitas__brand-name', false)
            ->assertDontSee('Sistem temuan barang Fakultas Ilmu Komputer UNSIKA', false)
            ->assertSee('footer-identitas__heading', false)
            ->assertDontSee('unsika-crest', false)
            ->assertDontSee('unsika-wordmark', false)
            ->assertDontSee('badge-dark', false);
    }

    public function test_halaman_tim_memuat_lima_anggota_resmi(): void
    {
        // Nama pemelihara diambil dinamis dari GitHub; jangan kunci ke username login.
        $response = $this->get(route('tim-pengembang'));

        $response->assertOk()
            ->assertSee('https://github.com/highriseaeris1', false)
            ->assertSee('Angkatan 2024')
            ->assertSee('Prodi Informatika')
            ->assertSee('Dibuat untuk Fasilkom oleh Fasilkom')
            ->assertSee('Fasilkom UNSIKA')
            ->assertSee('Atika')
            ->assertSee('2410631170013')
            ->assertSee('Ratu')
            ->assertSee('2410631170044')
            ->assertSee('Ibnu')
            ->assertSee('2410631170075')
            ->assertSee('Deandra')
            ->assertSee('2410631170133')
            ->assertDontSee('Atika Sari Ramadhani')
            ->assertDontSee('Ratu Bilqis Febriyani')
            ->assertDontSee('Ibnu Rahman Mulmuflihun')
            ->assertDontSee('Deandra Putra Yuriansyah')
            ->assertDontSee('@highriseaeris1')
            ->assertDontSee('github.com/atikasarii', false)
            ->assertDontSee('github.com/who-ratuu', false)
            ->assertDontSee('lf-team-steward', false)
            ->assertDontSee('lf-team-watcher', false)
            ->assertDontSee('Leader')
            ->assertDontSee('Ketua')
            ->assertDontSee('Koordinator');

        $html = (string) $response->getContent();
        $this->assertStringContainsString('lf-team-member__avatar--initials', $html);
        $this->assertStringContainsString('lf-team-ambience', $html);
        $this->assertStringContainsString('data-credit-easter', $html);
        $this->assertLessThan(
            strpos($html, 'Atika'),
            strpos($html, 'https://github.com/highriseaeris1'),
            'Profil pemelihara harus tampil pada urutan teratas daftar tim.',
        );
    }

    public function test_footer_identitas_berbahasa_inggris_setelah_ganti_locale(): void
    {
        $this->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('beranda'));

        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('aria-label="University and site information"', false)
            ->assertSee('Managed by')
            ->assertDontSee('Hideo Kojima')
            ->assertDontSee('@highriseaeris1')
            ->assertDontSee('aria-label="Informasi Universitas dan situs"', false)
            ->assertDontSee('Ketua');

        $this->assertStringNotContainsString('Hideo Kojima', (string) $response->getContent());
        $this->assertStringNotContainsString('@highriseaeris1', (string) $response->getContent());

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'aria-label="University and site information"'),
            'Label footer berbahasa Inggris harus tampil tepat satu kali.',
        );
    }

    public function test_footer_memuat_tautan_sosmed_resmi(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('https://www.instagram.com/fasilkomunsika/', false)
            ->assertSee('tel:+6287896314494', false)
            ->assertSee('mailto:fasilkom@unsika.ac.id', false)
            ->assertSee('https://cs.unsika.ac.id', false)
            ->assertSee('https://unsika.ac.id', false)
            ->assertSee('cs.unsika.ac.id')
            ->assertSee('unsika.ac.id')
            ->assertDontSee('lf-team-ambience', false)
            ->assertDontSee('https://www.instagram.com/official.unsika/', false)
            ->assertDontSee('https://www.youtube.com/@unsikaofficial6229', false);
    }

    public function test_footer_identitas_punya_aturan_mode_gelap(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.footer-identitas', $css);
        $this->assertStringContainsString('--footer-surface', $css);
    }

    private function assertFooterTampilSekali(TestResponse $response, int $status = 200): void
    {
        $response->assertStatus($status);

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'aria-label="Informasi Universitas dan situs"'),
            'Footer identitas harus tampil tepat satu kali.',
        );
    }
}
