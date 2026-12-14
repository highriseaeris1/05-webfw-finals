<?php

namespace App\Enums;

enum StatusBarang: string
{
    case Tersedia = 'tersedia';
    case Diajukan = 'diajukan';
    case Terambil = 'terambil';
    case Dimusnahkan = 'dimusnahkan';

    /**
     * Label status barang sesuai locale aktif.
     */
    public function label(): string
    {
        return match ($this) {
            self::Tersedia => __('enums.status_barang.tersedia'),
            self::Diajukan => __('enums.status_barang.diajukan'),
            self::Terambil => __('enums.status_barang.terambil'),
            self::Dimusnahkan => __('enums.status_barang.dimusnahkan'),
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Tersedia => 'success',
            self::Diajukan => 'warning',
            self::Terambil => 'neutral',
            self::Dimusnahkan => 'neutral',
        };
    }

    public function bolehBerubahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiSah(), true);
    }

    /**
     * Aturan transisi mengikuti dokumen Use Case dan Struktur Data halaman 7.
     *
     * @return array<int, self>
     */
    public function transisiSah(): array
    {
        return match ($this) {
            self::Tersedia => [self::Diajukan, self::Dimusnahkan],
            self::Diajukan => [self::Terambil, self::Tersedia],
            self::Terambil, self::Dimusnahkan => [],
        };
    }

    public function bisaDiklam(): bool
    {
        return $this === self::Tersedia;
    }
}
