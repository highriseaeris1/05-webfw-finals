<?php

namespace Database\Seeders;

use App\Enums\StatusBarang;
use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Isi 40 barang contoh dengan variasi umur untuk menguji penanda 1/2/3 tahun.
     */
    public function run(): void
    {
        // Seeder demo tidak boleh dijalankan langsung di produksi.
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo dilewati di lingkungan production.');

            return;
        }

        $template = [
            'Elektronik' => ['Charger laptop', 'Earphone', 'Flashdisk', 'Power bank', 'Mouse', 'Keyboard', 'Kabel data', 'Headset'],
            'Dokumen' => ['KTM', 'KTP', 'Buku catatan', 'Fotokopi KHS', 'Map plastik', 'Surat keterangan', 'Struk pembayaran', 'Kartu ujian'],
            'Kunci' => ['Kunci motor', 'Kunci mobil', 'Kunci lemari', 'Gantungan kunci', 'Kunci kos', 'Kunci sepeda', 'Kunci gudang', 'Kunci laci'],
            'Alat tulis' => ['Pulpen', 'Pensil', 'Penggaris', 'Spidol', 'Penghapus', 'Rautan', 'Stabilo', 'Lem kertas'],
            'Lainnya' => ['Botol minum', 'Tempat makan', 'Payung', 'Jaket', 'Tas kain', 'Topi', 'Dompet', 'Kotak pensil'],
        ];

        // Umur barang dalam hari; disusun agar ada data di rentang 1, 2, dan 3 tahun.
        $umurHari = [
            14, 45, 90, 140, 200, 260, 320, 380,
            400, 420, 500, 560, 620, 680, 730, 750,
            800, 900, 1000, 1090, 1100, 1150, 1200, 1300,
            20, 60, 100, 150, 210, 280, 350, 410,
            480, 540, 600, 660, 720, 780, 840, 900,
        ];

        $kategori = Kategori::query()->get()->keyBy('nama_kategori');
        $index = 0;

        foreach ($template as $namaKategori => $daftarBarang) {
            $kategoriId = $kategori[$namaKategori]?->getKey();

            if ($kategoriId === null) {
                continue;
            }

            foreach ($daftarBarang as $namaBarang) {
                $tanggal = now()->subDays($umurHari[$index])->startOfDay();

                // firstOrCreate menjaga seeder aman dijalankan berulang.
                Barang::firstOrCreate(
                    [
                        'nama_barang' => $namaBarang,
                        'kategori_id' => $kategoriId,
                    ],
                    [
                        'nama_penemu' => 'Petugas TU',
                        'tanggal_ditemukan' => $tanggal->toDateString(),
                        'deskripsi' => 'Barang contoh untuk demonstrasi sistem.',
                        'foto' => null,
                        'status' => StatusBarang::Tersedia,
                        'created_at' => $tanggal->copy()->setTime(10, 0),
                    ],
                );

                $index++;
            }
        }
    }
}
