<?php

namespace App\Enums;

enum StatusUsulanPemusnahan: string
{
    case Diajukan = 'diajukan';
    case Disetujui = 'disetujui';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => __('enums.status_usulan_pemusnahan.diajukan'),
            self::Disetujui => __('enums.status_usulan_pemusnahan.disetujui'),
            self::Ditolak => __('enums.status_usulan_pemusnahan.ditolak'),
        };
    }

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Diajukan => 'warning',
            self::Disetujui => 'info',
            self::Ditolak => 'danger',
        };
    }

    public function bolehBerubahKe(self $tujuan): bool
    {
        return in_array($tujuan, $this->transisiSah(), true);
    }

    /**
     * Usulan hanya boleh berpindah sekali dari Diajukan ke Disetujui atau Ditolak.
     *
     * @return array<int, self>
     */
    public function transisiSah(): array
    {
        return match ($this) {
            self::Diajukan => [self::Disetujui, self::Ditolak],
            self::Disetujui, self::Ditolak => [],
        };
    }
}
