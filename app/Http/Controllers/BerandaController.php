<?php

namespace App\Http\Controllers;

use App\Enums\StatusBarang;
use App\Http\Requests\BerandaRequest;
use App\Models\Barang;
use App\Models\Kategori;
use App\Support\SqlLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(BerandaRequest $request): View
    {
        $filters = $request->validated();

        $barangTersedia = Barang::query()
            ->with('kategori')
            ->where('status', StatusBarang::Tersedia->value)
            ->when($filters['q'] ?? null, function (Builder $query, string $q): void {
                $query->where(function (Builder $query) use ($q): void {
                    SqlLike::whereContains($query, 'nama_barang', $q);
                    SqlLike::whereContains($query, 'deskripsi', $q, 'or');
                    $query->orWhereHas('kategori', function (Builder $query) use ($q): void {
                        SqlLike::whereContains($query, 'nama_kategori', $q);
                    });
                });
            })
            ->when($filters['kategori_id'] ?? null, function (Builder $query, int $kategoriId): void {
                $query->where('kategori_id', $kategoriId);
            })
            ->latest('tanggal_ditemukan')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $barangTerambil = Barang::query()
            ->with('kategori')
            ->where('status', StatusBarang::Terambil->value)
            ->latest('created_at')
            ->latest('id')
            ->limit(5)
            ->get();

        $kategori = Kategori::query()->orderBy('nama_kategori')->get();

        $totalBarangTersedia = Barang::query()->where('status', StatusBarang::Tersedia->value)->count();
        $totalBarangTerambil = Barang::query()->where('status', StatusBarang::Terambil->value)->count();

        return view('beranda.index', compact(
            'barangTersedia',
            'barangTerambil',
            'kategori',
            'totalBarangTersedia',
            'totalBarangTerambil',
        ));
    }

    public function show(Barang $barang): View
    {
        abort_unless(in_array($barang->status, [StatusBarang::Tersedia, StatusBarang::Terambil], true), 404);

        $barang->load('kategori');

        return view('beranda.show', compact('barang'));
    }
}
