<?php

namespace Database\Factories;

use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DetailPermintaan>
 */
class DetailPermintaanFactory extends Factory
{
    protected $model = DetailPermintaan::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Foreign key diisi model tiruan dari factory terkait.
            'permintaan_id' => Permintaan::factory(),
            'barang_id' => Barang::factory(),
        ];
    }
}
