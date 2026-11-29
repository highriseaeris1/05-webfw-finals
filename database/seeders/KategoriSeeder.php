<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Sediakan lima kategori barang sesuai rancangan sistem.
     */
    public function run(): void
    {
        $daftar = ['Elektronik', 'Dokumen', 'Kunci', 'Alat tulis', 'Lainnya'];

        foreach ($daftar as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}
