<?php

namespace Database\Seeders;

use App\Enums\StatusBarang;
use App\Enums\StatusPermintaan;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\RiwayatPengambilan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    /**
     * Isi 30 transaksi contoh lengkap dengan detail barang dan riwayat pengambilan.
     */
    public function run(): void
    {
        // Seeder demo tidak boleh dijalankan langsung di produksi.
        if (app()->environment('production')) {
            $this->command?->warn('Seeder demo dilewati di lingkungan production.');

            return;
        }

        // Data demo deterministik agar seeding tetap berjalan di image tanpa dependency dev (Faker).
        $namaPemohon = [
            'Rina Amelia',
            'Dimas Pratama',
            'Nadia Putri',
            'Fajar Ramadhan',
            'Sinta Maharani',
            'Bagas Saputra',
            'Ayu Lestari',
            'Rizky Pratama',
            'Maya Sari',
            'Hendra Wijaya',
        ];

        $admin = User::query()->where('role', 'admin')->orderBy('id')->first();
        $barang = Barang::query()->orderBy('id')->limit(30)->get();

        if ($admin === null || $barang->count() < 30) {
            return;
        }

        $sebaran = [
            ...array_fill(0, 8, StatusPermintaan::Diajukan),
            ...array_fill(0, 5, StatusPermintaan::Disetujui),
            ...array_fill(0, 12, StatusPermintaan::Diambil),
            ...array_fill(0, 5, StatusPermintaan::Ditolak),
        ];

        foreach ($sebaran as $index => $status) {
            $nomor = $index + 1;
            // Selisih 72 jam per transaksi agar tanggal tetap masuk akal dan tidak pernah melewati waktu sekarang.
            $tanggalPengajuan = now()->subHours((29 - $index) * 72)->startOfHour();
            $tanggalDiproses = $tanggalPengajuan->copy()->addDay();

            if ($tanggalDiproses->isFuture()) {
                $tanggalDiproses = now();
            }

            $sudahDiproses = $status !== StatusPermintaan::Diajukan;
            $barangItem = $barang[$index];

            // Nomor permintaan dipakai sebagai kunci agar seeder tidak menduplikasi data.
            $permintaan = Permintaan::firstOrCreate(
                ['nomor_permintaan' => sprintf('REQ-%04d', $nomor)],
                [
                    'kode_resi' => sprintf('LF-%s-%04d', $tanggalPengajuan->format('Ymd'), $nomor),
                    'nama_pemohon' => $namaPemohon[($nomor - 1) % count($namaPemohon)],
                    'email' => sprintf('pemohon%02d@contoh.id', $nomor),
                    'npm_nik' => sprintf('3273010100%06d', $nomor),
                    'foto_identitas' => sprintf('pengajuan/identitas/contoh-%02d.jpg', $nomor),
                    'foto_selfie' => sprintf('pengajuan/selfie/contoh-%02d.jpg', $nomor),
                    'status' => $status,
                    'alasan_admin' => $status === StatusPermintaan::Ditolak
                        ? 'Ciri barang tidak sesuai dengan data pemohon.'
                        : null,
                    'tanggal_pengajuan' => $tanggalPengajuan,
                    'consent_at' => $tanggalPengajuan,
                    'diproses_oleh' => $sudahDiproses ? $admin->getKey() : null,
                    'tanggal_diproses' => $sudahDiproses ? $tanggalDiproses : null,
                ],
            );

            if (! $permintaan->wasRecentlyCreated) {
                continue;
            }

            DetailPermintaan::create([
                'permintaan_id' => $permintaan->getKey(),
                'barang_id' => $barangItem->getKey(),
            ]);

            $barangItem->update([
                'status' => match ($status) {
                    StatusPermintaan::Diambil => StatusBarang::Terambil,
                    StatusPermintaan::Ditolak => StatusBarang::Tersedia,
                    default => StatusBarang::Diajukan,
                },
            ]);

            if ($status === StatusPermintaan::Diambil) {
                RiwayatPengambilan::create([
                    'permintaan_id' => $permintaan->getKey(),
                    'barang_id' => $barangItem->getKey(),
                    'admin_id' => $admin->getKey(),
                    'tanggal_diambil' => $tanggalDiproses,
                ]);
            }
        }
    }
}
