<?php

namespace Tests\Feature;

use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DetailPermintaanTest extends TestCase
{
    use RefreshDatabase;

    public function test_permintaan_memiliki_banyak_detail(): void
    {
        $permintaan = Permintaan::factory()->create();
        $barangPertama = Barang::factory()->create();
        $barangKedua = Barang::factory()->create();

        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barangPertama->id,
        ]);
        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barangKedua->id,
        ]);

        $permintaan->load('detailPermintaan');

        $this->assertCount(2, $permintaan->detailPermintaan);
        $this->assertEqualsCanonicalizing(
            [$barangPertama->id, $barangKedua->id],
            $permintaan->detailPermintaan->pluck('barang_id')->all()
        );
    }

    public function test_detail_menunjuk_ke_barang_yang_benar(): void
    {
        $permintaan = Permintaan::factory()->create();
        $barang = Barang::factory()->create();

        $detail = DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barang->id,
        ]);

        $this->assertTrue($detail->permintaan->is($permintaan));
        $this->assertTrue($detail->barang->is($barang));
        $this->assertSame($barang->id, $detail->barang->id);
    }

    public function test_barang_bisa_menelusuri_detail_permintaannya(): void
    {
        $barang = Barang::factory()->create();
        $permintaanPertama = Permintaan::factory()->create();
        $permintaanKedua = Permintaan::factory()->create();

        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaanPertama->id,
            'barang_id' => $barang->id,
        ]);
        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaanKedua->id,
            'barang_id' => $barang->id,
        ]);

        $barang->load('detailPermintaan');

        $this->assertCount(2, $barang->detailPermintaan);
        $this->assertEqualsCanonicalizing(
            [$permintaanPertama->id, $permintaanKedua->id],
            $barang->detailPermintaan->pluck('permintaan_id')->all()
        );
    }

    public function test_barang_yang_sama_tidak_bisa_masuk_dua_kali_dalam_satu_permintaan(): void
    {
        $permintaan = Permintaan::factory()->create();
        $barang = Barang::factory()->create();

        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barang->id,
        ]);

        $this->expectException(UniqueConstraintViolationException::class);

        DetailPermintaan::factory()->create([
            'permintaan_id' => $permintaan->id,
            'barang_id' => $barang->id,
        ]);
    }
}
