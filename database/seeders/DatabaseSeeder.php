<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder berisi akun dan data demo; jangan pernah dijalankan di produksi.
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo dilewati di lingkungan production.');

            return;
        }

        $this->call([
            UserSeeder::class,
            KategoriSeeder::class,
            BarangSeeder::class,
            PermintaanSeeder::class,
            DemoBerkasSeeder::class,
        ]);
    }
}
