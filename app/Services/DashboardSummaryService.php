<?php

namespace App\Services;

use App\Enums\StatusPermintaan;
use App\Enums\StatusUsulanPemusnahan;
use App\Enums\UserRole;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\RiwayatPengambilan;
use App\Models\User;
use App\Models\UsulanPemusnahan;

class DashboardSummaryService
{
    /**
     * Susun ringkasan metrik nyata untuk dashboard Admin.
     *
     * @return array<string, mixed>
     */
    public function ringkasanAdmin(): array
    {
        $sekarang = now();
        $awalBulan = $sekarang->copy()->startOfMonth();
        $akhirBulan = $sekarang->copy()->endOfMonth();
        $perStatus = $this->hitungPermintaanPerStatus();

        return [
            'barangTersedia' => Barang::query()->tersedia()->count(),
            'barangLebihSatuTahun' => Barang::query()->tersediaLebihDariTahun(1)->count(),
            'totalBarang' => Barang::query()->count(),
            'totalKategori' => Kategori::query()->count(),
            'permintaanDiajukan' => $perStatus[StatusPermintaan::Diajukan->value],
            'permintaanHariIni' => Permintaan::query()
                ->whereDate('tanggal_pengajuan', $sekarang->toDateString())
                ->count(),
            'terambilBulanIni' => Permintaan::query()
                ->where('status', StatusPermintaan::Diambil->value)
                ->whereBetween('tanggal_diproses', [$awalBulan, $akhirBulan])
                ->count(),
            'permintaanPerStatus' => $perStatus,
            'totalPermintaan' => array_sum($perStatus),
            'totalPengguna' => User::query()->count(),
            'adminAktif' => User::active()->where('role', UserRole::Admin->value)->count(),
            'pengawasAktif' => User::active()->where('role', UserRole::Pengawas->value)->count(),
            'permintaanMenungguTerbaru' => Permintaan::query()
                ->with('detailPermintaan.barang')
                ->where('status', StatusPermintaan::Diajukan->value)
                ->orderBy('tanggal_pengajuan')
                ->orderBy('id')
                ->limit(5)
                ->get(),
            'barangTuaTerbaru' => Barang::query()
                ->with('kategori')
                ->tersediaLebihDariTahun(1)
                ->orderBy('tanggal_ditemukan')
                ->orderBy('id')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Susun ringkasan pemantauan nyata untuk dashboard Pengawas.
     *
     * @return array<string, mixed>
     */
    public function ringkasanPengawas(): array
    {
        $sekarang = now();
        $awalBulan = $sekarang->copy()->startOfMonth();
        $akhirBulan = $sekarang->copy()->endOfMonth();
        $perStatus = $this->hitungPermintaanPerStatus();

        return [
            'usulanPemusnahan' => UsulanPemusnahan::query()
                ->where('status', StatusUsulanPemusnahan::Diajukan->value)
                ->count(),
            'diambilBulanIni' => Permintaan::query()
                ->where('status', StatusPermintaan::Diambil->value)
                ->whereBetween('tanggal_diproses', [$awalBulan, $akhirBulan])
                ->count(),
            'barangMasukBulanIni' => Barang::query()
                ->whereBetween('tanggal_ditemukan', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
                ->count(),
            'dimusnahkanTahunIni' => UsulanPemusnahan::query()
                ->where('status', StatusUsulanPemusnahan::Disetujui->value)
                ->whereYear('tanggal_keputusan', $sekarang->year)
                ->count(),
            'permintaanHariIni' => Permintaan::query()
                ->whereDate('tanggal_pengajuan', $sekarang->toDateString())
                ->count(),
            'permintaanPerStatus' => $perStatus,
            'totalPermintaan' => array_sum($perStatus),
            'kandidatPemusnahan' => Barang::query()
                ->with('kategori')
                ->tersediaLebihDariTahun(3)
                ->orderBy('tanggal_ditemukan')
                ->orderBy('id')
                ->limit(5)
                ->get(),
            'riwayatDiambilTerbaru' => RiwayatPengambilan::query()
                ->with(['permintaan', 'barang', 'admin'])
                ->orderByDesc('tanggal_diambil')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ];
    }

    /**
     * Agregasi jumlah permintaan untuk keempat status agar nilai nol tetap lengkap.
     *
     * @return array{diajukan: int, disetujui: int, diambil: int, ditolak: int}
     */
    private function hitungPermintaanPerStatus(): array
    {
        $jumlah = Permintaan::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hasil = [
            StatusPermintaan::Diajukan->value => 0,
            StatusPermintaan::Disetujui->value => 0,
            StatusPermintaan::Diambil->value => 0,
            StatusPermintaan::Ditolak->value => 0,
        ];

        foreach ($jumlah as $status => $total) {
            if (array_key_exists($status, $hasil)) {
                $hasil[$status] = (int) $total;
            }
        }

        return $hasil;
    }
}
