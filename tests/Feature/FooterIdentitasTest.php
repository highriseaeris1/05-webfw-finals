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

    public function test_footer_identitas_tampil_sekali_di_panel_dan_halaman_403(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertFooterTampilSekali(
            $this->actingAs($admin)->get(route('admin.barang.index')),
        );

        $pengawas = User::factory()->pengawas()->create();

        $this->assertFooterTampilSekali(
            $this->actingAs($pengawas)->get(route('admin.barang.index')),
            403,
        );
    }

    public function test_footer_identitas_memuat_nama_kelompok_dan_empat_anggota(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Lost & Found')
            ->assertSee('Atika Sari Ramadhani')
            ->assertSee('2410631170013')
            ->assertSee('Ratu Bilqis Febriyani')
            ->assertSee('2410631170044')
            ->assertSee('Ibnu Rahman Mulmuflihun')
            ->assertSee('2410631170075')
            ->assertSee('Deandra Putra Yuriansyah')
            ->assertSee('2410631170133');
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
