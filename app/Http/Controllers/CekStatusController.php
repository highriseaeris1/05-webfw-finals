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
                ->with('detailPermintaan.barang')
                ->where('kode_resi', $kodeResi)
                ->first();

            $tidakDitemukan = $permintaan === null;
        }

        return view('pengajuan.cek-status', compact('kodeResi', 'permintaan', 'tidakDitemukan'));
    }
}
