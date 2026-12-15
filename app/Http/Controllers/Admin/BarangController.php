<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusBarang;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IndexBarangRequest;
use App\Http\Requests\Admin\StoreBarangRequest;
use App\Http\Requests\Admin\UpdateBarangRequest;
use App\Models\Barang;
use App\Models\Kategori;
use App\Support\SqlLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang temuan dengan pencarian serta filter kategori, status, dan lokasi.
     */
    public function index(IndexBarangRequest $request): View
    {
        $filters = $request->validated();

        $search = mb_substr((string) ($filters['q'] ?? ''), 0, 100);
        $kategoriId = isset($filters['kategori_id']) ? (int) $filters['kategori_id'] : null;
        $status = $filters['status'] ?? '';
        $lokasi = $filters['lokasi'] ?? '';

        $barang = Barang::query()
            ->with('kategori')
            ->when($search !== '', function ($query) use ($search): void {
                // Kelompokkan pencarian teks agar tidak mengganggu filter kategori, status, atau lokasi.
                $query->where(function ($query) use ($search): void {
                    SqlLike::whereContains($query, 'nama_barang', $search);
                    SqlLike::whereContains($query, 'nama_penemu', $search, 'or');
                    SqlLike::whereContains($query, 'deskripsi', $search, 'or');
                });
            })
            ->when($kategoriId !== null, function ($query) use ($kategoriId): void {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($lokasi !== '', function ($query) use ($lokasi): void {
                SqlLike::whereContains($query, 'lokasi_penemuan', $lokasi);
            })
            ->latest('tanggal_ditemukan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $daftarLokasi = Barang::query()
            ->whereNotNull('lokasi_penemuan')
            ->where('lokasi_penemuan', '<>', '')
            ->distinct()
            ->orderBy('lokasi_penemuan')
            ->pluck('lokasi_penemuan');

        return view('admin.barang.index', [
            'barang' => $barang,
            'daftarKategori' => Kategori::query()->orderBy('nama_kategori')->get(),
            'daftarStatus' => StatusBarang::cases(),
            'filters' => [
                'q' => $search,
                'kategori_id' => $kategoriId,
                'status' => $status,
                'lokasi' => $lokasi,
            ],
            'daftarLokasi' => $daftarLokasi,
            'totalBarang' => Barang::count(),
        ]);
    }

    /**
     * Tampilkan formulir pencatatan barang temuan baru.
     */
    public function create(): View
    {
        return view('admin.barang.create', [
            'daftarKategori' => Kategori::query()->orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Simpan barang temuan baru dengan status awal tersedia.
     */
    public function store(StoreBarangRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto']);

        $data['status'] = StatusBarang::Tersedia->value;
        $foto = null;

        try {
            if ($request->hasFile('foto')) {
                $foto = $request->file('foto')->store('barang', 'public');
                $data['foto'] = $foto;
            }

            Barang::create($data);
        } catch (Throwable $exception) {
            if ($foto !== null) {
                Storage::disk('public')->delete($foto);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('status', __('messages.flash.barang_created'));
    }

    /**
     * Tampilkan formulir edit data barang temuan.
     */
    public function edit(Barang $barang): View
    {
        return view('admin.barang.edit', [
            'barang' => $barang,
            'daftarKategori' => Kategori::query()->orderBy('nama_kategori')->get(),
        ]);
    }

    /**
     * Perbarui data master barang tanpa mengubah status transaksi.
     */
    public function update(UpdateBarangRequest $request, Barang $barang): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto']);

        $fotoLama = null;
        $fotoBaru = null;

        try {
            if ($request->hasFile('foto')) {
                $fotoBaru = $request->file('foto')->store('barang', 'public');
                $data['foto'] = $fotoBaru;
            }

            $fotoLama = DB::transaction(function () use ($barang, $data): ?string {
                $terkunci = Barang::query()
                    ->whereKey($barang->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                $pathLama = $terkunci->foto;
                $terkunci->update($data);

                return $pathLama;
            });
        } catch (Throwable $exception) {
            if ($fotoBaru !== null) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $exception;
        }

        if ($fotoBaru !== null && $fotoLama !== null) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('status', __('messages.flash.barang_updated'));
    }

    /**
     * Hapus barang hanya jika masih berstatus tersedia dan belum masuk proses klaim/riwayat.
     */
    public function destroy(Barang $barang): RedirectResponse
    {
        $hasil = DB::transaction(function () use ($barang): array {
            // Kunci baris barang agar tidak bentrok dengan pengajuan klaim yang masuk bersamaan.
            $terkunci = Barang::query()
                ->whereKey($barang->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($terkunci->status !== StatusBarang::Tersedia) {
                return ['status' => 'status-terkunci', 'foto' => null];
            }

            // Barang yang pernah masuk transaksi, riwayat, atau usulan pemusnahan tidak boleh dihapus agar arsip tetap utuh.
            if (
                $terkunci->detailPermintaan()->exists()
                || $terkunci->riwayatPengambilan()->exists()
                || $terkunci->usulanPemusnahan()->exists()
            ) {
                return ['status' => 'punya-riwayat', 'foto' => null];
            }

            $foto = $terkunci->foto;
            $terkunci->delete();

            return ['status' => 'berhasil', 'foto' => $foto];
        });

        if ($hasil['status'] === 'status-terkunci') {
            return redirect()
                ->route('admin.barang.index')
                ->with('error', __('messages.flash.barang_delete_active_error'));
        }

        if ($hasil['status'] === 'punya-riwayat') {
            return redirect()
                ->route('admin.barang.index')
                ->with('error', __('messages.flash.barang_delete_history_error'));
        }

        if ($hasil['foto'] !== null) {
            Storage::disk('public')->delete($hasil['foto']);
        }

        return redirect()
            ->route('admin.barang.index')
            ->with('status', __('messages.flash.barang_deleted'));
    }
}
