<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permintaan;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BerkasPermintaanController extends Controller
{
    private const DISK = 'local';

    /**
     * Tampilkan halaman verifikasi identitas pemohon.
     */
    public function show(Permintaan $permintaan): View
    {
        $permintaan->load(['detailPermintaan.barang.kategori', 'pemroses']);

        return view('admin.permintaan.berkas', [
            'permintaan' => $permintaan,
            'adaIdentitas' => $this->berkasAda($permintaan->foto_identitas),
            'adaSelfie' => $this->berkasAda($permintaan->foto_selfie),
        ]);
    }

    /**
     * Tampilkan berkas KTP/KTM dari disk privat.
     */
    public function identitas(Permintaan $permintaan): StreamedResponse
    {
        return $this->tampilkanBerkas($permintaan->foto_identitas, 'KTP/KTM');
    }

    /**
     * Tampilkan berkas selfie dari disk privat.
     */
    public function selfie(Permintaan $permintaan): StreamedResponse
    {
        return $this->tampilkanBerkas($permintaan->foto_selfie, 'selfie');
    }

    private function berkasAda(?string $path): bool
    {
        if ($path === null || $path === '' || str_contains($path, '..') || str_contains($path, '\\')) {
            return false;
        }

        // Pastikan hanya folder berkas pengajuan privat yang boleh diakses controller ini.
        if (! str_starts_with($path, 'pengajuan/identitas/') && ! str_starts_with($path, 'pengajuan/selfie/')) {
            return false;
        }

        return Storage::disk(self::DISK)->exists($path);
    }

    private function tampilkanBerkas(?string $path, string $label): StreamedResponse
    {
        abort_unless($this->berkasAda($path), 404, __('messages.error.file_not_found', ['label' => $label]));

        // Berkas identitas tidak boleh tersimpan di cache browser atau proxy.
        return Storage::disk(self::DISK)->response($path, basename($path), [
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
            'Pragma' => 'no-cache',
        ]);
    }
}
