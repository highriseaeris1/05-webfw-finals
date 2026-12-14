<?php

namespace App\Http\Controllers;

use App\Enums\StatusBarang;
use App\Http\Requests\StorePengajuanRequest;
use App\Models\Barang;
use App\Services\PengajuanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function __construct(private readonly PengajuanService $pengajuanService) {}

    public function create(Barang $barang): View
    {
        // Barang yang sudah diajukan/diambil tidak boleh membuka form pengajuan baru.
        abort_unless($barang->status === StatusBarang::Tersedia, 404);

        // Kategori ditampilkan pada ringkasan form, jadi muat di muka agar tidak ada kueri tambahan per baris.
        $barang->loadMissing('kategori');

        return view('pengajuan.create', compact('barang'));
    }

    public function store(StorePengajuanRequest $request, Barang $barang): RedirectResponse
    {
        /** @var UploadedFile $fotoIdentitas */
        $fotoIdentitas = $request->file('foto_identitas');

        /** @var UploadedFile $fotoSelfie */
        $fotoSelfie = $request->file('foto_selfie');

        $permintaan = $this->pengajuanService->buat(
            $barang,
            $request->validated(),
            $fotoIdentitas,
            $fotoSelfie,
        );

        return redirect()
            ->route('pengajuan.berhasil')
            ->with('kode_resi', $permintaan->kode_resi);
    }

    public function berhasil(): View
    {
        return view('pengajuan.berhasil');
    }
}
