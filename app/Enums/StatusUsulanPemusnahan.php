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
}
