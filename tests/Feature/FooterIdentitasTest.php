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
            $response->assertDontSee('aria-label="Identitas kelompok"', false);
            $response->assertDontSee('team-members-popover', false);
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

    public function test_popover_berisi_grup_dan_team_watcher_dengan_tautan_github(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('footer-identitas', false)
            ->assertSee('aria-label="Identitas kelompok"', false)
            ->assertSee('UNSIKA')
            ->assertSee('Fasilkom')
            ->assertSee('Tim Pengembang')
            ->assertSee('Angkatan 2024')
            ->assertSee('id="team-members-popover"', false)
            ->assertSee('popovertarget="team-members-popover"', false)
            ->assertSee('Team Watcher')
            ->assertSee('https://avatars.githubusercontent.com/u/289398232?s=96&amp;v=4', false)
            ->assertSee('https://github.com/highriseaeris1', false)
            ->assertSee('Profil GitHub')
            ->assertDontSee('Hideo Kojima')
            ->assertDontSee('@highriseaeris1')
            ->assertSee('Atika Sari Ramadhani')
            ->assertSee('2410631170013')
            ->assertSee('Ratu Bilqis Febriyani')
            ->assertSee('2410631170044')
            ->assertSee('Ibnu Rahman Mulmuflihun')
            ->assertSee('2410631170075')
            ->assertSee('Deandra Putra Yuriansyah')
            ->assertSee('2410631170133')
            ->assertDontSee('Leader')
            ->assertDontSee('Ketua')
            ->assertDontSee('Koordinator');
    }

    public function test_popover_hanya_memuat_lima_anggota_resmi(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk();

        // Entri Team Watcher tampil sebagai baris unggulan pertama di dalam popover.
        $this->assertStringContainsString(
            'id="team-members-popover"',
            (string) $response->getContent(),
        );

        $posisiPopover = strpos((string) $response->getContent(), 'team-members-popover');
        $posisiWatcher = strpos((string) $response->getContent(), 'Team Watcher');

        $this->assertNotFalse($posisiPopover);
        $this->assertNotFalse($posisiWatcher);
        $this->assertGreaterThan($posisiPopover, $posisiWatcher);
    }

    public function test_footer_identitas_berbahasa_inggris_setelah_ganti_locale(): void
    {
        $this->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect(route('beranda'));

        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('aria-label="Team identity"', false)
            ->assertSee('Development Team')
            ->assertSee('Team Watcher')
            ->assertSee('GitHub profile')
            ->assertSee('https://github.com/highriseaeris1', false)
            ->assertDontSee('Hideo Kojima')
            ->assertDontSee('@highriseaeris1')
            ->assertDontSee('aria-label="Identitas kelompok"', false)
            ->assertDontSee('Leader')
            ->assertDontSee('Ketua');

        // Nama dan handle tidak boleh muncul di HTML mana pun (href hanya memuat username tanpa @).
        $this->assertStringNotContainsString('Hideo Kojima', (string) $response->getContent());
        $this->assertStringNotContainsString('@highriseaeris1', (string) $response->getContent());

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'aria-label="Team identity"'),
            'Label footer berbahasa Inggris harus tampil tepat satu kali.',
        );
    }

    public function test_footer_memuat_dua_lambang_adaptif_dan_tautan_sosmed(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('images/unsika-badge-dark.png', false)
            ->assertSee('images/unsika-badge-light.png', false)
            ->assertSee('lf-unsika-badge', false)
            ->assertSee('images/fasilkom-badge-dark.png', false)
            ->assertSee('images/fasilkom-badge-light.png', false)
            ->assertSee('lf-fasilkom-badge', false)
            ->assertSee('Fasilkom UNSIKA')
            ->assertSee('Universitas Singaperbangsa Karawang')
            ->assertSee('footer-identitas__wordstack', false)
            // Kedua lambang dibungkus satu wadah berlabel agar pembaca layar membacanya sekali.
            ->assertSee('footer-identitas__crestset', false)
            ->assertSee('role="img"', false)
            ->assertSee('aria-label="Lambang Universitas Singaperbangsa Karawang dan Fakultas Ilmu Komputer"', false)
            ->assertSee('footer-identitas__group-label', false)
            ->assertDontSee('unsika-wordmark', false)
            ->assertDontSee('Fasilkom · Lost &amp; Found', false)
            ->assertSee('https://www.instagram.com/official.unsika/', false)
            ->assertSee('https://www.youtube.com/@unsikaofficial6229', false)
            ->assertSee('https://www.instagram.com/fasilkomunsika/', false)
            ->assertSee('https://www.youtube.com/@fasilkomunsikaofficial8915', false);
    }

    public function test_popover_memuat_baris_kohort_id_dan_en(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee('Angkatan 2024')
            ->assertDontSee('Class of 2024');

        $this->withSession(['locale' => 'en'])
            ->get(route('beranda'))
            ->assertOk()
            ->assertSee('Class of 2024')
            ->assertDontSee('Angkatan 2024');
    }

    public function test_footer_identitas_punya_aturan_mode_gelap(): void
    {
        $css = file_get_contents(resource_path('css/app.css'));

        $this->assertStringContainsString('.footer-identitas', $css);
        $this->assertStringContainsString('html.dark .footer-identitas', $css);
    }

    private function assertFooterTampilSekali(TestResponse $response, int $status = 200): void
    {
        $response->assertStatus($status);

        $this->assertSame(
            1,
            substr_count($response->getContent(), 'aria-label="Identitas kelompok"'),
            'Footer identitas kelompok harus tampil tepat satu kali.',
        );
    }
}
