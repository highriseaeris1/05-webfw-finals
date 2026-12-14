<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusUsulanPemusnahan;
use App\Exceptions\PemusnahanTidakSahException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AjukanPemusnahanRequest;
use App\Models\Barang;
use App\Models\UsulanPemusnahan;
use App\Services\PemusnahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UmurBarangController extends Controller
{
    /**
     * Tampilkan barang tersedia yang telah melewati batas 1, 2, atau 3 tahun.
     */
    public function index(Request $request): View
    {
        $rentang = in_array($request->query('rentang'), ['1', '2', '3'], true)
            ? (string) $request->query('rentang')
            : '1';

        $barang = Barang::query()
            ->with('kategori')
            ->tersedia()
            ->whereDate('tanggal_ditemukan', '<=', now()->subYears((int) $rentang)->toDateString())
            ->orderBy('tanggal_ditemukan')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.umur-barang.index', [
            'barang' => $barang,
            'rentang' => $rentang,
            'jumlahPerRentang' => [
                '1' => Barang::query()->tersediaLebihDariTahun(1)->count(),
                '2' => Barang::query()->tersediaLebihDariTahun(2)->count(),
                '3' => Barang::query()->tersediaLebihDariTahun(3)->count(),
            ],
            'usulanAktif' => UsulanPemusnahan::query()
                ->whereIn('barang_id', $barang->pluck('id'))
                ->where('status', StatusUsulanPemusnahan::Diajukan->value)
                ->pluck('barang_id')
                ->all(),
        ]);
    }

    /**
     * Ajukan pemusnahan barang tua untuk disetujui Pengawas.
     */
    public function ajukan(AjukanPemusnahanRequest $request, Barang $barang, PemusnahanService $service): RedirectResponse
    {
        try {
            $service->ajukan($barang, $request->user(), $request->validated('alasan'));
        } catch (PemusnahanTidakSahException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('status', __('messages.flash.pemusnahan_proposed', ['nama' => $barang->nama_barang]));
    }
}
