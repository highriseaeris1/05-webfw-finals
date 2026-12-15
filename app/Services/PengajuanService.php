<?php

namespace App\Services;

use App\Enums\StatusBarang;
use App\Enums\StatusPermintaan;
use App\Enums\StatusUsulanPemusnahan;
use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Permintaan;
use App\Models\UsulanPemusnahan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

class PengajuanService
{
    public function __construct(
        private readonly KodePermintaanGenerator $kodeGenerator,
        private readonly BerkasPengajuanService $berkasService,
    ) {}

    /**
     * @param  array{nama_pemohon: string, email: string, nomor_whatsapp?: ?string, npm_nik: string}  $data
     */
    public function buat(
        Barang $barang,
        array $data,
        UploadedFile $berkasIdentitas,
        UploadedFile $berkasSelfie,
    ): Permintaan {
        $pathIdentitas = null;
        $pathSelfie = null;

        try {
            return DB::transaction(function () use ($barang, $data, $berkasIdentitas, $berkasSelfie, &$pathIdentitas, &$pathSelfie): Permintaan {
                // Kunci baris barang agar dua pengajuan bersamaan tidak sama-sama lolos pengecekan.
                $barangTerkunci = Barang::query()->lockForUpdate()->findOrFail($barang->getKey());

                if ($barangTerkunci->status !== StatusBarang::Tersedia) {
                    throw ValidationException::withMessages([
                        'barang' => __('messages.error.barang_not_available'),
                    ]);
                }

                $adaPermintaanAktif = DetailPermintaan::query()
                    ->where('barang_id', $barangTerkunci->getKey())
                    ->whereHas('permintaan', function (Builder $query): void {
                        $query->whereIn('status', [
                            StatusPermintaan::Diajukan->value,
                            StatusPermintaan::Disetujui->value,
                        ]);
                    })
                    ->exists();

                if ($adaPermintaanAktif) {
                    throw ValidationException::withMessages([
                        'barang' => __('messages.error.barang_has_active_claim'),
                    ]);
                }

                $adaUsulanPemusnahan = UsulanPemusnahan::query()
                    ->where('barang_id', $barangTerkunci->getKey())
                    ->where('status', StatusUsulanPemusnahan::Diajukan->value)
                    ->exists();

                if ($adaUsulanPemusnahan) {
                    throw ValidationException::withMessages([
                        'barang' => __('messages.error.barang_has_active_disposal'),
                    ]);
                }

                // Tulis berkas ke disk lebih dulu agar lock baris urutan kode resi sesingkat mungkin.
                $pathIdentitas = $this->berkasService->simpanIdentitas($berkasIdentitas);
                $pathSelfie = $this->berkasService->simpanSelfie($berkasSelfie);

                $kodeResi = $this->kodeGenerator->kodeResiBerikutnya();
                $nomorPermintaan = $this->kodeGenerator->nomorPermintaanBerikutnya();

                $permintaan = Permintaan::create([
                    'nomor_permintaan' => $nomorPermintaan,
                    'kode_resi' => $kodeResi,
                    'nama_pemohon' => $data['nama_pemohon'],
                    'email' => $data['email'],
                    'nomor_whatsapp' => $data['nomor_whatsapp'] ?? null,
                    'npm_nik' => $data['npm_nik'],
                    'foto_identitas' => $pathIdentitas,
                    'foto_selfie' => $pathSelfie,
                    'status' => StatusPermintaan::Diajukan,
                    'alasan_admin' => null,
                    'tanggal_pengajuan' => now(),
                    'consent_at' => now(),
                    'diproses_oleh' => null,
                    'tanggal_diproses' => null,
                ]);

                DetailPermintaan::create([
                    'permintaan_id' => $permintaan->getKey(),
                    'barang_id' => $barangTerkunci->getKey(),
                ]);

                $barangTerkunci->update([
                    'status' => StatusBarang::Diajukan,
                ]);

                return $permintaan;
            });
        } catch (Throwable $exception) {
            // Bersihkan berkas bila transaksi gagal agar tidak ada data atau berkas setengah jadi.
            $this->berkasService->hapus($pathIdentitas);
            $this->berkasService->hapus($pathSelfie);

            throw $exception;
        }
    }
}
