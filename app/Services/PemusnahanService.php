<?php

namespace App\Services;

use App\Enums\StatusBarang;
use App\Enums\StatusUsulanPemusnahan;
use App\Exceptions\PemusnahanTidakSahException;
use App\Models\Barang;
use App\Models\UsulanPemusnahan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PemusnahanService
{
    public function ajukan(Barang $barang, User $admin, ?string $alasan = null): UsulanPemusnahan
    {
        return DB::transaction(function () use ($barang, $admin, $alasan): UsulanPemusnahan {
            $barangTerkunci = Barang::query()->lockForUpdate()->findOrFail($barang->getKey());

            $masihAktif = UsulanPemusnahan::query()
                ->where('barang_id', $barangTerkunci->getKey())
                ->where('status', StatusUsulanPemusnahan::Diajukan->value)
                ->exists();

            if ($masihAktif) {
                throw PemusnahanTidakSahException::usulanMasihAktif();
            }

            return UsulanPemusnahan::create([
                'barang_id' => $barangTerkunci->getKey(),
                'diajukan_oleh' => $admin->getKey(),
                'status' => StatusUsulanPemusnahan::Diajukan,
                'alasan' => $alasan,
                'tanggal_pengajuan' => now(),
            ]);
        });
    }

    public function setujui(UsulanPemusnahan $usulan, User $pengawas): UsulanPemusnahan
    {
        return DB::transaction(function () use ($usulan, $pengawas): UsulanPemusnahan {
            $usulanTerkunci = UsulanPemusnahan::query()->lockForUpdate()->findOrFail($usulan->getKey());

            if ($usulanTerkunci->status !== StatusUsulanPemusnahan::Diajukan) {
                throw PemusnahanTidakSahException::usulanSudahDiproses();
            }

            $barang = Barang::query()->lockForUpdate()->findOrFail($usulanTerkunci->barang_id);

            if (! $barang->status->bolehBerubahKe(StatusBarang::Dimusnahkan)) {
                throw PemusnahanTidakSahException::barangTidakTersedia();
            }

            $usulanTerkunci->update([
                'status' => StatusUsulanPemusnahan::Disetujui,
                'disetujui_oleh' => $pengawas->getKey(),
                'tanggal_keputusan' => now(),
            ]);

            $barang->update([
                'status' => StatusBarang::Dimusnahkan,
            ]);

            return $usulanTerkunci;
        });
    }

    public function tolak(UsulanPemusnahan $usulan, User $pengawas, string $alasan): UsulanPemusnahan
    {
        return DB::transaction(function () use ($usulan, $pengawas, $alasan): UsulanPemusnahan {
            $usulanTerkunci = UsulanPemusnahan::query()->lockForUpdate()->findOrFail($usulan->getKey());

            if ($usulanTerkunci->status !== StatusUsulanPemusnahan::Diajukan) {
                throw PemusnahanTidakSahException::usulanSudahDiproses();
            }

            $usulanTerkunci->update([
                'status' => StatusUsulanPemusnahan::Ditolak,
                'alasan_pengawas' => $alasan,
                'disetujui_oleh' => $pengawas->getKey(),
                'tanggal_keputusan' => now(),
            ]);

            return $usulanTerkunci;
        });
    }
}
