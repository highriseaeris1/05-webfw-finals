<?php

namespace App\Exports;

use App\Models\Permintaan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LaporanPermintaanExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    private int $nomor = 0;

    /**
     * @param  Collection<int, Permintaan>  $permintaan
     */
    public function __construct(private readonly Collection $permintaan) {}

    /**
     * @return Collection<int, Permintaan>
     */
    public function collection(): Collection
    {
        return $this->permintaan;
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'No',
            'Kode Resi',
            'Nomor Permintaan',
            'Nama Pemohon',
            'Barang',
            'Email',
            'NPM/NIK',
            'Status',
            'Tanggal Pengajuan',
            'Diproses Oleh',
            'Tanggal Diproses',
            'Alasan Admin',
        ];
    }

    /**
     * @param  Permintaan  $permintaan
     * @return array<int, mixed>
     */
    public function map($permintaan): array
    {
        $this->nomor++;

        return [
            $this->nomor,
            $this->amanUntukExcel($permintaan->kode_resi),
            $this->amanUntukExcel($permintaan->nomor_permintaan),
            $this->amanUntukExcel($permintaan->nama_pemohon),
            $this->amanUntukExcel($permintaan->daftarNamaBarang()),
            $this->amanUntukExcel($permintaan->email),
            $this->amanUntukExcel($permintaan->npm_nik),
            $permintaan->status->label(),
            $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-',
            $this->amanUntukExcel($permintaan->pemroses?->name),
            $permintaan->tanggal_diproses?->format('d/m/Y H:i') ?? '-',
            $this->amanUntukExcel($permintaan->alasan_admin),
        ];
    }

    /**
     * Cegah formula injection saat nilai buatan pengguna dibuka di Excel.
     */
    private function amanUntukExcel(?string $nilai): string
    {
        $teks = (string) ($nilai ?? '');

        if ($teks === '') {
            return '-';
        }

        return preg_match('/^[=+\-@\t\r]/', $teks) === 1 ? "'".$teks : $teks;
    }
}
