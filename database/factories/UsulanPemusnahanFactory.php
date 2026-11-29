<?php

namespace Database\Factories;

use App\Enums\StatusUsulanPemusnahan;
use App\Models\Barang;
use App\Models\User;
use App\Models\UsulanPemusnahan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UsulanPemusnahan>
 */
class UsulanPemusnahanFactory extends Factory
{
    protected $model = UsulanPemusnahan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barang_id' => Barang::factory(),
            'diajukan_oleh' => User::factory()->admin(),
            'disetujui_oleh' => null,
            'status' => StatusUsulanPemusnahan::Diajukan,
            'alasan' => null,
            'alasan_pengawas' => null,
            'tanggal_pengajuan' => now(),
            'tanggal_keputusan' => null,
        ];
    }
}
