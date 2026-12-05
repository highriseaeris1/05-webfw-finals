<?php

namespace Tests\Feature;

use App\Enums\StatusBarang;
use App\Models\Barang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FooterIdentitasTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_pengajuan_dan_halaman_login_menampilkan_identitas_kelompok(): void
    {
        $barang = Barang::factory()->create([
            'status' => StatusBarang::Tersedia,
        ]);

        $this->get(route('pengajuan.create', $barang))
            ->assertOk()
            ->assertSee('Lost & Found')
            ->assertSee('2410631170013');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lost & Found')
            ->assertSee('2410631170013');
    }
}
