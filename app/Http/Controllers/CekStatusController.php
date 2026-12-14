<?php

namespace App\Http\Controllers;

use App\Http\Requests\CekStatusRequest;
use App\Models\Permintaan;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CekStatusController extends Controller
{
    public function index(CekStatusRequest $request): View
    {
        $kodeResi = Str::upper(trim((string) ($request->validated()['kode_resi'] ?? '')));
        $permintaan = null;
        $tidakDitemukan = false;

        if ($kodeResi !== '') {
            $permintaan = Permintaan::query()
                // Kategori barang ikut dimuat karena ditampilkan pada halaman cek status publik.
                ->with('detailPermintaan.barang.kategori')
                ->where('kode_resi', $kodeResi)
                ->first();

            if ($permintaan !== null) {
                // Halaman publik hanya menampilkan nama tersamar untuk mengurangi kebocoran PII.
                $permintaan->setAttribute('nama_pemohon', Str::mask($permintaan->nama_pemohon, '*', 1));
            }

            $tidakDitemukan = $permintaan === null;
        }

        return view('pengajuan.cek-status', compact('kodeResi', 'permintaan', 'tidakDitemukan'));
    }
}
