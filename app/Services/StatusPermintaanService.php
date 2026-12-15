<?php

namespace App\Services;

use App\Enums\StatusBarang;
use App\Enums\StatusPermintaan;
use App\Exceptions\TransisiStatusTidakSahException;
use App\Models\Barang;
use App\Models\Permintaan;
use App\Models\RiwayatPengambilan;
use App\Models\User;
use Closure;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class StatusPermintaanService
{
    public function setujui(Permintaan $permintaan, User $admin, ?string $alasan = null): Permintaan
    {
        return $this->ubah(
            $permintaan,
            $admin,
            StatusPermintaan::Disetujui,
            ['alasan_admin' => $alasan ?? $permintaan->alasan_admin],
            fn (Permintaan $terkunci): mixed => $this->pastikanBarangDiajukan($terkunci),
        );
    }

    public function tolak(Permintaan $permintaan, User $admin, string $alasan): Permintaan
    {
        return $this->ubah(
            $permintaan,
            $admin,
            StatusPermintaan::Ditolak,
            ['alasan_admin' => $alasan],
            fn (Permintaan $terkunci): mixed => $this->lepasBarang($terkunci),
        );
    }

    public function tandaiDiambil(Permintaan $permintaan, User $admin): Permintaan
    {
        return $this->ubah(
            $permintaan,
            $admin,
            StatusPermintaan::Diambil,
            ['alasan_admin' => $permintaan->alasan_admin],
            fn (Permintaan $terkunci, User $pelaksana): mixed => $this->serahkanBarang($terkunci, $pelaksana),
        );
    }

    /**
     * @param  array<string, mixed>  $tambahan
     * @param  (Closure(Permintaan, User): mixed)|null  $efekSamping
     */
    private function ubah(
        Permintaan $permintaan,
        User $admin,
        StatusPermintaan $tujuan,
        array $tambahan,
        ?Closure $efekSamping = null,
    ): Permintaan {
        return DB::transaction(function () use ($permintaan, $admin, $tujuan, $tambahan, $efekSamping): Permintaan {
            // Kunci baris agar dua permintaan bersamaan tidak sama-sama lolos validasi transisi.
            $terkunci = Permintaan::query()->lockForUpdate()->findOrFail($permintaan->getKey());
            $asal = $terkunci->status;

            if (! $asal->bolehBerubahKe($tujuan)) {
                throw TransisiStatusTidakSahException::untuk($terkunci->kode_resi, $asal, $tujuan);
            }

            $terkunci->update([
                'status' => $tujuan,
                'diproses_oleh' => $admin->getKey(),
                'tanggal_diproses' => now(),
                ...$tambahan,
            ]);

            if ($efekSamping !== null) {
                $efekSamping($terkunci, $admin);
            }

            return $terkunci;
        });
    }

    /**
     * Kembalikan barang ke status tersedia saat permintaan ditolak.
     */
    /**
     * Pastikan barang terkait masih terkunci dalam status Diajukan saat klaim disetujui.
     */
    private function pastikanBarangDiajukan(Permintaan $permintaan): void
    {
        foreach ($this->kunciBarang($permintaan) as $barang) {
            if ($barang->status !== StatusBarang::Diajukan) {
                throw TransisiStatusTidakSahException::untuk($permintaan->kode_resi, $permintaan->status, StatusPermintaan::Disetujui);
            }
        }
    }

    /**
     * Kembalikan barang ke status tersedia saat permintaan ditolak.
     */
    private function lepasBarang(Permintaan $permintaan): void
    {
        foreach ($this->kunciBarang($permintaan) as $barang) {
            if ($barang->status->bolehBerubahKe(StatusBarang::Tersedia)) {
                $barang->update(['status' => StatusBarang::Tersedia]);
            }
        }
    }

    /**
     * Ubah barang menjadi terambil dan catat riwayat penyerahannya.
     */
    private function serahkanBarang(Permintaan $permintaan, User $admin): void
    {
        $waktu = now();

        foreach ($this->kunciBarang($permintaan) as $barang) {
            if (! $barang->status->bolehBerubahKe(StatusBarang::Terambil)) {
                throw TransisiStatusTidakSahException::untuk($permintaan->kode_resi, $permintaan->status, StatusPermintaan::Diambil);
            }

            $barang->update(['status' => StatusBarang::Terambil]);

            RiwayatPengambilan::create([
                'permintaan_id' => $permintaan->getKey(),
                'barang_id' => $barang->getKey(),
                'admin_id' => $admin->getKey(),
                'tanggal_diambil' => $waktu,
            ]);
        }
    }

    /**
     * @return Collection<int, Barang>
     */
    private function kunciBarang(Permintaan $permintaan)
    {
        $barangIds = $permintaan->detailPermintaan()->pluck('barang_id');

        return Barang::query()
            ->whereIn('id', $barangIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get();
    }
}
