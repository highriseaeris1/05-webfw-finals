<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\RiwayatPengambilan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatPengambilan>
 */
class RiwayatPengambilanFactory extends Factory
{
    protected $model = RiwayatPengambilan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'permintaan_id' => Permintaan::factory(),
            'barang_id' => Barang::factory(),
            'admin_id' => User::factory()->admin(),
            'tanggal_diambil' => now(),
        ];
    }
}
