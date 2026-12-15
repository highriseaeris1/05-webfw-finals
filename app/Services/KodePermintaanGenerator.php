<?php

namespace App\Services;

use App\Models\Permintaan;
use Illuminate\Support\Facades\DB;

class KodePermintaanGenerator
{
    private const TABLE = 'kode_permintaan_sequences';

    public function kodeResiBerikutnya(): string
    {
        $tanggal = now(config('app.timezone'))->format('Ymd');
        $prefix = 'LF-'.$tanggal.'-';
        $urutan = $this->urutanBerikutnya('resi:'.$tanggal, 'kode_resi', $prefix);

        return $prefix.$this->format($urutan);
    }

    public function nomorPermintaanBerikutnya(): string
    {
        $prefix = 'REQ-';
        $urutan = $this->urutanBerikutnya('nomor', 'nomor_permintaan', $prefix);

        return $prefix.$this->format($urutan);
    }

    /**
     * Ambil urutan berikutnya dari baris sequence yang dikunci.
     *
     * Baris sequence selalu ada dan dikunci dengan lockForUpdate(), sehingga dua
     * pengajuan pertama pada tanggal yang sama tidak lagi berebut kode yang sama.
     */
    private function urutanBerikutnya(string $scope, string $kolom, string $prefix): int
    {
        return DB::transaction(function () use ($scope, $kolom, $prefix): int {
            DB::table(self::TABLE)->insertOrIgnore([
                'scope' => $scope,
                'urutan' => 0,
            ]);

            $baris = DB::table(self::TABLE)
                ->where('scope', $scope)
                ->lockForUpdate()
                ->first();

            // Urutkan berdasarkan panjang string dulu baru leksikal agar angka 5+ digit (mis. REQ-10000) mengalahkan REQ-9999.
            $terakhir = Permintaan::query()
                ->where($kolom, 'like', $prefix.'%')
                ->orderByRaw("LENGTH({$kolom}) DESC")
                ->orderByDesc($kolom)
                ->value($kolom);

            $urutanTerakhir = $terakhir === null
                ? 0
                : (int) substr(strrchr($terakhir, '-'), 1);

            $urutan = max((int) ($baris?->urutan ?? 0), $urutanTerakhir) + 1;

            DB::table(self::TABLE)
                ->where('scope', $scope)
                ->update(['urutan' => $urutan]);

            return $urutan;
        });
    }

    private function format(int $urutan): string
    {
        return str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }
}
