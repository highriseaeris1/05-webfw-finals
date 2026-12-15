<?php

namespace App\Http\Controllers;

use App\Models\RiwayatPengambilan;
use App\Support\SqlLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatPengambilanController extends Controller
{
    /**
     * Tampilkan riwayat penyerahan barang untuk Admin dan Pengawas.
     */
    public function index(Request $request): View
    {
        $searchInput = $request->query('q');
        $search = is_string($searchInput) ? mb_substr(trim($searchInput), 0, 100) : '';

        $riwayat = RiwayatPengambilan::query()
            ->with(['permintaan', 'barang', 'admin'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('permintaan', function (Builder $query) use ($search): void {
                        SqlLike::whereContains($query, 'kode_resi', $search);
                        SqlLike::whereContains($query, 'nama_pemohon', $search, 'or');
                    })->orWhereHas('barang', function (Builder $query) use ($search): void {
                        SqlLike::whereContains($query, 'nama_barang', $search);
                    });
                });
            })
            ->orderByDesc('tanggal_diambil')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('riwayat.index', [
            'riwayat' => $riwayat,
            'search' => $search,
        ]);
    }
}
