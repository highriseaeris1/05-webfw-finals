<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PermintaanIdentitasController extends Controller
{
    public function show(Permintaan $permintaan): View
    {
        $permintaan->load('detailPermintaan.barang.kategori');

        return view('admin.permintaan.identitas', compact('permintaan'));
    }

    public function berkas(Permintaan $permintaan, string $jenis): StreamedResponse
    {
        $path = match ($jenis) {
            'identitas' => $permintaan->foto_identitas,
            'selfie' => $permintaan->foto_selfie,
            default => abort(404),
        };

        abort_if($path === null || $path === '', 404);
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, basename($path), [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }
}
