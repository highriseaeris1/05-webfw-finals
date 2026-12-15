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
            __('messages.excel.heading.no'),
            __('messages.excel.heading.receipt'),
            __('messages.excel.heading.request_number'),
            __('messages.excel.heading.applicant'),
            __('messages.excel.heading.item'),
            __('messages.excel.heading.email'),
            __('messages.excel.heading.id_number'),
            __('messages.excel.heading.status'),
            __('messages.excel.heading.submitted_at'),
            __('messages.excel.heading.processed_by'),
            __('messages.excel.heading.processed_at'),
            __('messages.excel.heading.admin_reason'),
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
            $permintaan->status?->label() ?? __('messages.export.empty_value'),
            $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? __('messages.export.empty_value'),
            $this->amanUntukExcel($permintaan->pemroses?->name),
            $permintaan->tanggal_diproses?->format('d/m/Y H:i') ?? __('messages.export.empty_value'),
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
            return __('messages.export.empty_value');
        }

        // Sertakan spasi atau baris baru di awal teks agar Excel tetap menganggapnya teks biasa.
        return preg_match('/^\s*[=+\-@\t\r\n]/u', $teks) === 1 ? "'".$teks : $teks;
    }
}
