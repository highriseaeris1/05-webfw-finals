<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EksporArsipRequest;
use App\Http\Requests\Admin\ImportArsipRequest;
use App\Services\ArsipDataService;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ArsipDataController extends Controller
{
    public function __construct(
        private readonly ArsipDataService $arsip,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Tampilkan halaman ekspor dan impor arsip data.
     */
    public function index(): View
    {
        return view('admin.arsip.index');
    }

    /**
     * Unduh arsip ZIP berisi data master dan foto barang.
     */
    public function ekspor(EksporArsipRequest $request): BinaryFileResponse
    {
        $validated = $request->validated();
        $sertakanPermintaan = (bool) ($validated['sertakan_permintaan'] ?? false);
        $kataSandi = $validated['kata_sandi'] ?? null;

        // Audit dicatat sebelum berkas dikirim agar ekspor sensitif
        // selalu punya jejak meskipun unduhan terputus di tengah jalan.
        // Kata sandi TIDAK pernah dicatat; hanya status terenkripsi.
        $this->audit->catat('arsip.ekspor', metadata: [
            'sertakan_permintaan' => $sertakanPermintaan,
            'terenkripsi' => $kataSandi !== null,
        ]);

        $path = $this->arsip->ekspor($sertakanPermintaan, $request->user(), $kataSandi);

        return response()->download(
            Storage::disk('local')->path($path),
            basename($path),
        )->deleteFileAfterSend(true);
    }

    /**
     * Impor arsip ZIP yang diunggah admin.
     */
    public function impor(ImportArsipRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $berkas = $request->file('arsip');
        $pathSementara = 'arsip-data/unggah-'.bin2hex(random_bytes(16)).'.zip';

        try {
            Storage::disk('local')->putFileAs(dirname($pathSementara), $berkas, basename($pathSementara));

            $hasil = $this->arsip->impor(
                $pathSementara,
                (string) $validated['mode'],
                (bool) ($validated['sertakan_permintaan'] ?? false),
                isset($validated['kata_sandi']) && trim((string) $validated['kata_sandi']) !== ''
                    ? trim((string) $validated['kata_sandi'])
                    : null,
            );

            $this->audit->catat('arsip.impor', metadata: [
                'mode' => $validated['mode'],
                'sertakan_permintaan' => (bool) ($validated['sertakan_permintaan'] ?? false),
                'hasil' => $hasil,
            ]);

            return redirect()
                ->route('admin.arsip.index')
                ->with('status', __('messages.arsip.import_success', [
                    'kategori' => $hasil['kategori'],
                    'barang' => $hasil['barang'],
                    'permintaan' => $hasil['permintaan'],
                ]));
        } catch (RuntimeException $exception) {
            $this->audit->catat('arsip.impor_gagal', metadata: [
                'mode' => $validated['mode'] ?? null,
                'alasan' => $exception->getMessage(),
            ]);

            return redirect()
                ->route('admin.arsip.index')
                ->withErrors(['arsip' => $exception->getMessage()])
                ->withInput();
        } finally {
            Storage::disk('local')->delete($pathSementara);
        }
    }
}
