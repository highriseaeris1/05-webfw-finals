<?php

namespace App\Http\Controllers\Pengawas;

use App\Enums\StatusUsulanPemusnahan;
use App\Exceptions\PemusnahanTidakSahException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pengawas\SetujuiPemusnahanRequest;
use App\Http\Requests\Pengawas\TolakPemusnahanRequest;
use App\Models\UsulanPemusnahan;
use App\Services\PemusnahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PemusnahanController extends Controller
{
    /**
     * Tampilkan usulan pemusnahan yang menunggu keputusan beserta riwayat keputusannya.
     */
    public function index(): View
    {
        $usulan = UsulanPemusnahan::query()
            ->with(['barang.kategori', 'pengusul'])
            ->where('status', StatusUsulanPemusnahan::Diajukan->value)
            ->orderBy('tanggal_pengajuan')
            ->orderBy('id')
            ->paginate(10);

        $riwayat = UsulanPemusnahan::query()
            ->with(['barang', 'pengusul', 'penyetuju'])
            ->where('status', '!=', StatusUsulanPemusnahan::Diajukan->value)
            ->orderByDesc('tanggal_keputusan')
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        return view('pengawas.pemusnahan.index', compact('usulan', 'riwayat'));
    }

    public function setujui(SetujuiPemusnahanRequest $request, UsulanPemusnahan $usulan, PemusnahanService $service): RedirectResponse
    {
        try {
            $service->setujui($usulan, $request->user());
        } catch (PemusnahanTidakSahException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('status', __('messages.flash.pemusnahan_approved', ['nama' => $usulan->barang?->nama_barang ?? '-']));
    }

    public function tolak(TolakPemusnahanRequest $request, UsulanPemusnahan $usulan, PemusnahanService $service): RedirectResponse
    {
        try {
            $service->tolak($usulan, $request->user(), $request->validated('alasan_pengawas'));
        } catch (PemusnahanTidakSahException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('status', __('messages.flash.pemusnahan_rejected', ['nama' => $usulan->barang?->nama_barang ?? '-']));
    }
}
