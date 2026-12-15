<?php

namespace Tests\Feature;

use App\Enums\StatusPermintaan;
use App\Models\AuditLog;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_akses_viewer_identitas_dicatat(): void
    {
        $admin = User::factory()->admin()->create();
        $permintaan = Permintaan::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.permintaan.berkas.show', $permintaan))
            ->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'identitas.view',
            'subject_id' => $permintaan->id,
        ]);
    }

    public function test_transisi_ilegal_tidak_dicatat_sebagai_aksi_sukses(): void
    {
        $admin = User::factory()->admin()->create();
        $permintaan = Permintaan::factory()->create([
            'status' => StatusPermintaan::Diambil,
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.permintaan.tolak', $permintaan), [
                'alasan_admin' => 'Tidak boleh ditolak setelah diambil.',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('audit_logs', [
            'action' => 'permintaan.tolak',
        ]);
    }

    public function test_ekspor_laporan_dicatat_tanpa_menyimpan_pii(): void
    {
        $pengawas = User::factory()->pengawas()->create();

        $this->actingAs($pengawas)
            ->get(route('pengawas.laporan.pdf', [
                'tanggal_awal' => '2026-11-01',
                'tanggal_akhir' => '2026-11-30',
            ]))
            ->assertOk();

        $catatan = AuditLog::query()->where('action', 'laporan.pdf')->firstOrFail();

        $this->assertSame($pengawas->id, $catatan->user_id);
        $this->assertSame('2026-11-01', $catatan->metadata['tanggal_awal'] ?? null);
        $this->assertArrayNotHasKey('nama_pemohon', $catatan->metadata ?? []);
        $this->assertArrayNotHasKey('npm_nik', $catatan->metadata ?? []);
    }

    public function test_mulai_reset_sandi_pengguna_dicatat_di_audit_log(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->pengawas()->create();

        $this->actingAs($admin)
            ->patch(route('admin.users.reset-password', $target))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'user.reset_password',
            'subject_id' => $target->id,
        ]);
    }
}
