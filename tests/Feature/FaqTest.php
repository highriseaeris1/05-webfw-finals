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
            ->assertSee('Menemukan Barang')
            ->assertSee('Mengajukan Pengambilan')
            ->assertSee('Status &amp; Kode Resi', false)
            ->assertSee('Pengambilan &amp; Privasi', false)
            ->assertSee('Apa itu Lost and Found Fasilkom?')
            ->assertSee('Di mana barang temuan disimpan?')
            ->assertSee('Mengapa foto KTP atau KTM dan swafoto diminta?')
            ->assertSee('Pengajuan saya ditolak. Apa penyebabnya dan apa yang bisa dilakukan?')
            ->assertSee('Data pribadi apa saja yang disimpan situs ini?')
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
            ->assertSee('href="'.route('faq').'"', false);
        // FAQ bukan tombol header: URL-nya hanya muncul sebagai tautan teks
        // di footer dan di dalam dialog panduan, bukan tombol di header.
        $this->assertSame(2, substr_count((string) $response->getContent(), 'href="'.route('faq').'"'));
        $this->assertStringContainsString('footer-identitas', (string) $response->getContent());
    }
}
