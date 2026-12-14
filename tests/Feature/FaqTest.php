<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_faq_memuat_pertanyaan_umum(): void
    {
        $response = $this->get(route('faq'));

        $response->assertOk()
            ->assertSee('Pertanyaan Umum')
            ->assertSee('Bagaimana cara menemukan barang yang tertinggal?')
            ->assertSee('Apakah saya harus membuat akun untuk mengajukan pengambilan?')
            ->assertSee('Apakah KTP atau KTM saya akan ditampilkan ke publik?')
            ->assertSee('Masih butuh bantuan?')
            ->assertSee('data-dialog-open="visitor-guide-dialog"', false);
    }

    public function test_halaman_faq_berbahasa_inggris(): void
    {
        $response = $this->withSession(['locale' => 'en'])->get(route('faq'));

        $response->assertOk()
            ->assertSee('Frequently Asked Questions')
            ->assertSee('How do I track my request status?')
            ->assertSee('Still need help?');
    }

    public function test_tautan_faq_hanya_ada_di_footer_bukan_tombol_header(): void
    {
        $response = $this->get(route('beranda'));

        $response->assertOk()
            ->assertSee('href="' . route('faq') . '"', false);
        // FAQ bukan tombol header: URL-nya hanya muncul sebagai tautan teks
        // di footer dan di dalam dialog panduan, bukan tombol di header.
        $this->assertSame(2, substr_count((string) $response->getContent(), 'href="' . route('faq') . '"'));
        $this->assertStringContainsString('footer-identitas', (string) $response->getContent());
    }
}
