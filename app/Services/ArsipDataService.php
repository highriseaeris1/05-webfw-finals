<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\DetailPermintaan;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use ZipArchive;

/**
 * Ekspor dan impor data panel dalam satu berkas ZIP terstruktur.
 *
 * Isi arsip: manifest.json, kategori.json, barang.json, foto/, serta
 * (hanya bila diminta) permintaan.json dan berkas/. Semua jalur berkas
 * di dalam arsip divalidasi terhadap traversal, ukuran, dan jenis MIME
 * sebelum ditulis ke disk privat.
 */
class ArsipDataService
{
    public const VERSI = 1;

    private const DISK_PRIVAT = 'local';

    private const FOLDER_BARANG = 'arsip-barang';

    private const FOLDER_ARSIP = 'arsip-data';

    /** Batas aman: 25 berkas, masing-masing maks 5 MB, total maks 50 MB. */
    private const MAKS_BERKAS = 25;

    private const MAKS_PER_BERKAS = 5120; // KB

    private const MAKS_TOTAL = 51200; // KB

    private const MIME_GAMBAR = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const EKSTENSI_GAMBAR = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Bangun arsip ZIP dari data terkini dan kembalikan nama berkas.
     */
    public function ekspor(bool $sertakanPermintaan, User $pengguna): string
    {
        $namaBerkas = 'lostfound-arsip-'.CarbonImmutable::now()->format('Ymd-His').'.zip';
        $pathTujuan = self::FOLDER_ARSIP.'/'.$namaBerkas;
        $pathAbsolut = Storage::disk(self::DISK_PRIVAT)->path($pathTujuan);

        $direktori = dirname($pathAbsolut);

        if (! is_dir($direktori)) {
            mkdir($direktori, 0775, true);
        }

        $zip = new ZipArchive;

        if ($zip->open($pathAbsolut, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        try {
            $kategori = Kategori::query()->orderBy('id')->get();
            $barang = Barang::query()->with('kategori')->orderBy('id')->get();
            $permintaan = $sertakanPermintaan
                ? Permintaan::query()->with('detailPermintaan')->orderBy('id')->get()
                : collect();

            $kontenKategori = json_encode(
                $kategori->map(fn (Kategori $k): array => [
                    'id' => $k->id,
                    'nama_kategori' => $k->nama_kategori,
                ])->all(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
            );

            $kontenBarang = json_encode(
                $barang->map(fn (Barang $b): array => [
                    'id' => $b->id,
                    'kategori_id' => $b->kategori_id,
                    'nama_barang' => $b->nama_barang,
                    'nama_penemu' => $b->nama_penemu,
                    'lokasi_penemuan' => $b->lokasi_penemuan,
                    'tanggal_ditemukan' => $b->tanggal_ditemukan?->toDateString(),
                    'deskripsi' => $b->deskripsi,
                    'foto' => $b->foto,
                    'status' => $b->status->value,
                    'created_at' => $b->created_at?->toIso8601String(),
                ])->all(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
            );

            $kontenPermintaan = $sertakanPermintaan ? json_encode(
                $permintaan->map(fn (Permintaan $p): array => [
                    'id' => $p->id,
                    'nomor_permintaan' => $p->nomor_permintaan,
                    'kode_resi' => $p->kode_resi,
                    'nama_pemohon' => $p->nama_pemohon,
                    'email' => $p->email,
                    'npm_nik' => $p->npm_nik,
                    'foto_identitas' => $p->foto_identitas,
                    'foto_selfie' => $p->foto_selfie,
                    'status' => $p->status->value,
                    'alasan_admin' => $p->alasan_admin,
                    'tanggal_pengajuan' => $p->tanggal_pengajuan?->toIso8601String(),
                    'consent_at' => $p->consent_at?->toIso8601String(),
                    'diproses_oleh' => $p->diproses_oleh,
                    'tanggal_diproses' => $p->tanggal_diproses?->toIso8601String(),
                    'barang_ids' => $p->detailPermintaan->pluck('barang_id')->values()->all(),
                ])->all(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
            ) : null;

            $sha256 = [
                'kategori.json' => hash('sha256', (string) $kontenKategori),
                'barang.json' => hash('sha256', (string) $kontenBarang),
            ];

            if ($kontenPermintaan !== null) {
                $sha256['permintaan.json'] = hash('sha256', $kontenPermintaan);
            }

            $zip->addFromString('manifest.json', json_encode([
                'format' => 'lost-and-found-fasilkom',
                'versi' => self::VERSI,
                'diekspor_pada' => CarbonImmutable::now()->toIso8601String(),
                'diekspor_oleh' => $pengguna->username,
                'sertakan_permintaan' => $sertakanPermintaan,
                'jumlah' => [
                    'kategori' => $kategori->count(),
                    'barang' => $barang->count(),
                ],
                'sha256' => $sha256,
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            $zip->addFromString('kategori.json', (string) $kontenKategori);
            $zip->addFromString('barang.json', (string) $kontenBarang);

            foreach ($barang as $item) {
                if ($item->foto !== null && $item->foto !== '' && Storage::disk(self::DISK_PRIVAT)->exists($item->foto)) {
                    $zip->addFile(
                        Storage::disk(self::DISK_PRIVAT)->path($item->foto),
                        'foto/'.basename($item->foto),
                    );
                }
            }

            if ($sertakanPermintaan) {
                $zip->addFromString('permintaan.json', (string) $kontenPermintaan);

                foreach ($permintaan as $item) {
                    foreach (['foto_identitas', 'foto_selfie'] as $kolom) {
                        $path = $item->{$kolom};

                        if ($path !== null && $path !== '' && Storage::disk(self::DISK_PRIVAT)->exists($path)) {
                            $zip->addFile(
                                Storage::disk(self::DISK_PRIVAT)->path($path),
                                'berkas/'.basename($path),
                            );
                        }
                    }
                }
            }
        } finally {
            $zip->close();
        }

        return $pathTujuan;
    }

    /**
     * Impor arsip ZIP yang sudah diunggah. Semua berkas divalidasi dulu
     * di memori; penulisan ke basis data hanya terjadi bila seluruh
     * arsip lolos, di dalam satu transaksi.
     *
     * @return array{kategori: int, barang: int, permintaan: int, berkas: int}
     */
    public function impor(string $pathArsip, string $mode, bool $sertakanPermintaan): array
    {
        $pathAbsolut = Storage::disk(self::DISK_PRIVAT)->path($pathArsip);

        if (! is_file($pathAbsolut)) {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        $zip = new ZipArchive;

        if ($zip->open($pathAbsolut) !== true) {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        try {
            $daftar = [];

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $info = $zip->statIndex($i);

                if ($info === false) {
                    throw new RuntimeException(__('messages.arsip.format_invalid'));
                }

                $daftar[] = $info;
            }

            $this->validasiDaftar($daftar);

            $manifest = $this->bacaJson($zip, 'manifest.json');
            $kategoriData = $this->bacaJson($zip, 'kategori.json');
            $barangData = $this->bacaJson($zip, 'barang.json');
            $permintaanData = $sertakanPermintaan ? $this->bacaJson($zip, 'permintaan.json') : [];

            $this->validasiManifest($manifest);
            $this->validasiSidikJari($zip, $manifest);
            $this->validasiKategori($kategoriData);
            $this->validasiBarang($barangData, $kategoriData);
            $this->validasiPermintaan($permintaanData, $barangData);
            $this->validasiBerkasArsip($daftar, $barangData, $permintaanData);

            $hasil = ['kategori' => 0, 'barang' => 0, 'permintaan' => 0, 'berkas' => 0];

            DB::transaction(function () use ($zip, $kategoriData, $barangData, $permintaanData, $mode, $sertakanPermintaan, &$hasil): void {
                $pemetaanKategori = $this->imporKategori($kategoriData, $mode, $hasil);
                $pemetaanBarang = $this->imporBarang($zip, $barangData, $pemetaanKategori, $mode, $hasil);

                if ($sertakanPermintaan) {
                    $this->imporPermintaan($zip, $permintaanData, $pemetaanBarang, $mode, $hasil);
                }
            });

            return $hasil;
        } finally {
            $zip->close();
        }
    }

    /**
     * @param  array<int, array{name: string, size: int}>  $daftar
     */
    private function validasiDaftar(array $daftar): void
    {
        if (count($daftar) > self::MAKS_BERKAS) {
            throw new RuntimeException(__('messages.arsip.too_many_files'));
        }

        $totalKb = 0;

        foreach ($daftar as $info) {
            $nama = (string) $info['name'];

            // Tolak jalur absolut, traversal, dan pemisah Windows.
            if (str_contains($nama, '\\') || str_starts_with($nama, '/') || preg_match('#(^|/)\.\.(/|$)#', $nama) === 1) {
                throw new RuntimeException(__('messages.arsip.unsafe_path'));
            }

            $ukuranKb = (int) ceil(((int) $info['size']) / 1024);
            $totalKb += $ukuranKb;
            $ukuranKompresi = max(1, (int) ($info['comp_size'] ?? 1));

            // Tolak zip bomb: berkas gambar tidak pernah mengembang ratusan kali lipat.
            if (((int) $info['size']) > $ukuranKompresi * 100 && ((int) $info['size']) > 10240) {
                throw new RuntimeException(__('messages.arsip.unsafe_path'));
            }

            if ($ukuranKb > self::MAKS_PER_BERKAS) {
                throw new RuntimeException(__('messages.arsip.file_too_large', ['name' => basename($nama)]));
            }
        }

        if ($totalKb > self::MAKS_TOTAL) {
            throw new RuntimeException(__('messages.arsip.archive_too_large'));
        }
    }

    private function bacaJson(ZipArchive $zip, string $nama): mixed
    {
        $isi = $zip->getFromName($nama);

        if ($isi === false) {
            throw new RuntimeException(__('messages.arsip.missing_file', ['name' => $nama]));
        }

        $data = json_decode($isi, true);

        if (! is_array($data)) {
            throw new RuntimeException(__('messages.arsip.invalid_json', ['name' => $nama]));
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $manifest
     */
    private function validasiManifest(array $manifest): void
    {
        if (($manifest['format'] ?? null) !== 'lost-and-found-fasilkom' || (int) ($manifest['versi'] ?? 0) !== self::VERSI) {
            throw new RuntimeException(__('messages.arsip.unsupported_version'));
        }
    }

    /**
     * Periksa sidik jari SHA-256 di manifest melawan isi berkas asli.
     * Arsip lama tanpa sidik jari tetap diterima hanya bila versi cocok.
     *
     * @param  array<string, mixed>  $manifest
     */
    private function validasiSidikJari(ZipArchive $zip, array $manifest): void
    {
        $sidikJari = $manifest['sha256'] ?? null;

        if (! is_array($sidikJari)) {
            return;
        }

        foreach ($sidikJari as $nama => $nilai) {
            if (! in_array($nama, ['kategori.json', 'barang.json', 'permintaan.json'], true) || ! is_string($nilai)) {
                throw new RuntimeException(__('messages.arsip.format_invalid'));
            }

            $isi = $zip->getFromName((string) $nama);

            if ($isi === false || ! hash_equals(strtolower($nilai), hash('sha256', $isi))) {
                throw new RuntimeException(__('messages.arsip.format_invalid'));
            }
        }
    }

    /**
     * @param  array<int, mixed>  $kategoriData
     */
    private function validasiKategori(array $kategoriData): void
    {
        foreach ($kategoriData as $baris) {
            if (! is_array($baris) || ! isset($baris['nama_kategori']) || ! is_string($baris['nama_kategori']) || trim($baris['nama_kategori']) === '' || mb_strlen($baris['nama_kategori']) > 100) {
                throw new RuntimeException(__('messages.arsip.invalid_category'));
            }
        }
    }

    /**
     * @param  array<int, mixed>  $barangData
     * @param  array<int, mixed>  $kategoriData
     */
    private function validasiBarang(array $barangData, array $kategoriData): void
    {
        $idKategori = [];

        foreach ($kategoriData as $baris) {
            if (is_array($baris) && isset($baris['id'])) {
                $idKategori[(int) $baris['id']] = true;
            }
        }

        foreach ($barangData as $baris) {
            if (! is_array($baris)) {
                throw new RuntimeException(__('messages.arsip.invalid_item'));
            }

            $wajib = ['nama_barang', 'lokasi_penemuan', 'tanggal_ditemukan', 'deskripsi', 'status'];

            foreach ($wajib as $kolom) {
                if (! isset($baris[$kolom]) || ! is_string($baris[$kolom]) || trim($baris[$kolom]) === '') {
                    throw new RuntimeException(__('messages.arsip.invalid_item'));
                }
            }

            foreach (['nama_barang', 'lokasi_penemuan', 'deskripsi', 'nama_penemu'] as $kolomTeks) {
                if (isset($baris[$kolomTeks]) && is_string($baris[$kolomTeks]) && mb_strlen($baris[$kolomTeks]) > 2000) {
                    throw new RuntimeException(__('messages.arsip.invalid_item'));
                }
            }

            if (! isset($idKategori[(int) ($baris['kategori_id'] ?? 0)])) {
                throw new RuntimeException(__('messages.arsip.invalid_item'));
            }

            if (! in_array($baris['status'], ['tersedia', 'terambil', 'dimusnahkan'], true)) {
                throw new RuntimeException(__('messages.arsip.invalid_item'));
            }

            if (strtotime($baris['tanggal_ditemukan']) === false || strtotime($baris['tanggal_ditemukan']) > strtotime('today')) {
                throw new RuntimeException(__('messages.arsip.invalid_item'));
            }
        }
    }

    /**
     * @param  array<int, mixed>  $barangData
     * @param  array<int, mixed>  $permintaanData
     */
    private function validasiPermintaan(array $permintaanData, array $barangData): void
    {
        $idBarang = [];

        foreach ($barangData as $baris) {
            if (is_array($baris) && isset($baris['id'])) {
                $idBarang[(int) $baris['id']] = true;
            }
        }

        foreach ($permintaanData as $baris) {
            if (! is_array($baris)) {
                throw new RuntimeException(__('messages.arsip.invalid_request'));
            }

            foreach (['nomor_permintaan', 'kode_resi', 'nama_pemohon', 'status'] as $kolom) {
                if (! isset($baris[$kolom]) || ! is_string($baris[$kolom]) || trim($baris[$kolom]) === '') {
                    throw new RuntimeException(__('messages.arsip.invalid_request'));
                }
            }

            if (! in_array($baris['status'], ['diajukan', 'disetujui', 'diambil', 'ditolak'], true)) {
                throw new RuntimeException(__('messages.arsip.invalid_request'));
            }

            foreach ((array) ($baris['barang_ids'] ?? []) as $idBarangBaris) {
                if (! isset($idBarang[(int) $idBarangBaris])) {
                    throw new RuntimeException(__('messages.arsip.invalid_request'));
                }
            }
        }
    }

    /**
     * Periksa setiap entri foto/berkas: nama hanya basename, ekstensi
     * gambar yang diizinkan, dan isi yang mulai dengan berkas gambar
     * asli (magic bytes) agar skrip tidak bisa menyamar sebagai foto.
     *
     * @param  array<int, array{name: string}>  $daftar
     * @param  array<int, mixed>  $barangData
     * @param  array<int, mixed>  $permintaanData
     */
    private function validasiBerkasArsip(array $daftar, array $barangData, array $permintaanData): void
    {
        $dibutuhkan = [];

        foreach ($barangData as $baris) {
            if (is_array($baris) && ! empty($baris['foto'])) {
                $dibutuhkan['foto/'.basename((string) $baris['foto'])] = true;
            }
        }

        foreach ($permintaanData as $baris) {
            if (! is_array($baris)) {
                continue;
            }

            foreach (['foto_identitas', 'foto_selfie'] as $kolom) {
                if (! empty($baris[$kolom])) {
                    $dibutuhkan['berkas/'.basename((string) $baris[$kolom])] = true;
                }
            }
        }

        foreach ($daftar as $info) {
            $nama = (string) $info['name'];

            if (str_ends_with($nama, '/')) {
                continue;
            }

            if (in_array($nama, ['manifest.json', 'kategori.json', 'barang.json', 'permintaan.json'], true)) {
                continue;
            }

            if (! str_starts_with($nama, 'foto/') && ! str_starts_with($nama, 'berkas/')) {
                throw new RuntimeException(__('messages.arsip.unexpected_file', ['name' => $nama]));
            }

            if (basename($nama) !== substr($nama, strpos($nama, '/') + 1)) {
                throw new RuntimeException(__('messages.arsip.unsafe_path'));
            }

            $ekstensi = strtolower(pathinfo($nama, PATHINFO_EXTENSION));

            if (! in_array($ekstensi, self::EKSTENSI_GAMBAR, true)) {
                throw new RuntimeException(__('messages.arsip.invalid_image', ['name' => basename($nama)]));
            }

            // Magic bytes diperiksa di salinGambar(); di sini cukup pastikan
            // entri tidak kosong agar berkas nol-byte ditolak sejak awal.
            if ((int) $info['size'] <= 0) {
                throw new RuntimeException(__('messages.arsip.invalid_image', ['name' => basename($nama)]));
            }
        }

        foreach (array_keys($dibutuhkan) as $nama) {
            $ada = false;

            foreach ($daftar as $info) {
                if ((string) $info['name'] === $nama) {
                    $ada = true;
                    break;
                }
            }

            if (! $ada) {
                throw new RuntimeException(__('messages.arsip.missing_file', ['name' => $nama]));
            }
        }
    }

    /**
     * @param  array<int, mixed>  $kategoriData
     * @param  array{kategori: int, barang: int, permintaan: int, berkas: int}  $hasil
     * @return array<int, int>
     */
    private function imporKategori(array $kategoriData, string $mode, array &$hasil): array
    {
        $pemetaan = [];

        foreach ($kategoriData as $baris) {
            $nama = trim((string) $baris['nama_kategori']);
            $idLama = isset($baris['id']) ? (int) $baris['id'] : null;
            $sudahAda = Kategori::query()->where('nama_kategori', $nama)->first();

            if ($sudahAda !== null && $mode === 'abaikan') {
                if ($idLama !== null) {
                    $pemetaan[$idLama] = $sudahAda->id;
                }

                continue;
            }

            $kategori = $sudahAda ?? new Kategori;
            $kategori->nama_kategori = $nama;
            $kategori->save();

            if ($idLama !== null) {
                $pemetaan[$idLama] = $kategori->id;
            }

            $hasil['kategori']++;
        }

        return $pemetaan;
    }

    /**
     * @param  array<int, mixed>  $barangData
     * @param  array<int, int>  $pemetaanKategori
     * @param  array{kategori: int, barang: int, permintaan: int, berkas: int}  $hasil
     * @return array<int, int>
     */
    private function imporBarang(ZipArchive $zip, array $barangData, array $pemetaanKategori, string $mode, array &$hasil): array
    {
        $pemetaan = [];

        foreach ($barangData as $baris) {
            $idLama = isset($baris['id']) ? (int) $baris['id'] : null;
            $kategoriId = $pemetaanKategori[(int) $baris['kategori_id']] ?? (int) $baris['kategori_id'];

            $barang = $idLama !== null && $mode === 'timpa'
                ? Barang::query()->find($idLama)
                : null;

            $barang ??= new Barang;

            // Mode abaikan: barang dengan ID lama yang sudah ada dilewati total,
            // tidak ditimpa sebagian dan fotonya tidak disentuh.
            if ($mode === 'abaikan' && $idLama !== null) {
                $sudahAda = Barang::query()->find($idLama);

                if ($sudahAda !== null) {
                    $pemetaan[$idLama] = $sudahAda->id;

                    continue;
                }
            }

            $pathFoto = null;

            if (! empty($baris['foto'])) {
                $pathFoto = $this->salinGambar($zip, 'foto/'.basename((string) $baris['foto']), self::FOLDER_BARANG);
                $hasil['berkas']++;
            }

            $barang->fill([
                'kategori_id' => $kategoriId,
                'nama_barang' => trim((string) $baris['nama_barang']),
                'nama_penemu' => isset($baris['nama_penemu']) && is_string($baris['nama_penemu']) ? trim($baris['nama_penemu']) : null,
                'lokasi_penemuan' => trim((string) $baris['lokasi_penemuan']),
                'tanggal_ditemukan' => $baris['tanggal_ditemukan'],
                'deskripsi' => trim((string) $baris['deskripsi']),
                'foto' => $pathFoto ?? $barang->foto,
                'status' => $baris['status'],
                'created_at' => $baris['created_at'] ?? now(),
            ]);
            $barang->save();

            if ($idLama !== null) {
                $pemetaan[$idLama] = $barang->id;
            }

            $hasil['barang']++;
        }

        return $pemetaan;
    }

    /**
     * @param  array<int, mixed>  $permintaanData
     * @param  array<int, int>  $pemetaanBarang
     * @param  array{kategori: int, barang: int, permintaan: int, berkas: int}  $hasil
     */
    private function imporPermintaan(ZipArchive $zip, array $permintaanData, array $pemetaanBarang, string $mode, array &$hasil): void
    {
        foreach ($permintaanData as $baris) {
            $idLama = isset($baris['id']) ? (int) $baris['id'] : null;

            $permintaan = $idLama !== null && $mode === 'timpa'
                ? Permintaan::query()->find($idLama)
                : null;

            // Mode abaikan: lewati nomor/kode yang sudah dipakai agar tidak bentrok unik.
            if ($permintaan === null && $mode === 'abaikan') {
                $bentrok = Permintaan::query()
                    ->where('nomor_permintaan', $baris['nomor_permintaan'])
                    ->orWhere('kode_resi', $baris['kode_resi'])
                    ->exists();

                if ($bentrok) {
                    continue;
                }
            }

            $permintaan ??= new Permintaan;

            $pathIdentitas = $permintaan->foto_identitas;
            $pathSelfie = $permintaan->foto_selfie;

            if (! empty($baris['foto_identitas'])) {
                $pathIdentitas = $this->salinGambar($zip, 'berkas/'.basename((string) $baris['foto_identitas']), 'pengajuan/identitas');
                $hasil['berkas']++;
            }

            if (! empty($baris['foto_selfie'])) {
                $pathSelfie = $this->salinGambar($zip, 'berkas/'.basename((string) $baris['foto_selfie']), 'pengajuan/selfie');
                $hasil['berkas']++;
            }

            $permintaan->fill([
                'nomor_permintaan' => $baris['nomor_permintaan'],
                'kode_resi' => $baris['kode_resi'],
                'nama_pemohon' => $baris['nama_pemohon'],
                'email' => $baris['email'] ?? null,
                'npm_nik' => $baris['npm_nik'] ?? null,
                'foto_identitas' => $pathIdentitas,
                'foto_selfie' => $pathSelfie,
                'status' => $baris['status'],
                'alasan_admin' => $baris['alasan_admin'] ?? null,
                'tanggal_pengajuan' => $baris['tanggal_pengajuan'] ?? now(),
                'consent_at' => $baris['consent_at'] ?? null,
                'diproses_oleh' => $baris['diproses_oleh'] ?? null,
                'tanggal_diproses' => $baris['tanggal_diproses'] ?? null,
            ]);
            $permintaan->save();

            $idsBaru = [];

            foreach ((array) ($baris['barang_ids'] ?? []) as $idLamaBarang) {
                $idBaru = $pemetaanBarang[(int) $idLamaBarang] ?? (int) $idLamaBarang;
                $idsBaru[] = $idBaru;
            }

            DetailPermintaan::query()->where('permintaan_id', $permintaan->id)->delete();

            foreach (array_unique($idsBaru) as $idBarang) {
                DetailPermintaan::create([
                    'permintaan_id' => $permintaan->id,
                    'barang_id' => $idBarang,
                ]);
            }

            $hasil['permintaan']++;
        }
    }

    /**
     * Salin satu berkas gambar dari arsip ke disk dengan nama acak.
     * Isi divalidasi dengan magic bytes agar bukan skrip terselubung.
     */
    private function salinGambar(ZipArchive $zip, string $namaDiArsip, string $folderTujuan): string
    {
        $isi = $zip->getFromName($namaDiArsip);

        if ($isi === false || $isi === '') {
            throw new RuntimeException(__('messages.arsip.invalid_image', ['name' => basename($namaDiArsip)]));
        }

        $mime = $this->deteksiMime($isi);

        if ($mime === null) {
            throw new RuntimeException(__('messages.arsip.invalid_image', ['name' => basename($namaDiArsip)]));
        }

        $ekstensi = self::MIME_GAMBAR[$mime] ?? 'jpg';
        $namaBaru = $folderTujuan.'/'.bin2hex(random_bytes(16)).'.'.$ekstensi;

        Storage::disk(self::DISK_PRIVAT)->put($namaBaru, $isi);

        return $namaBaru;
    }

    private function deteksiMime(string $isi): ?string
    {
        if (str_starts_with($isi, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }

        if (str_starts_with($isi, "\x89PNG\r\n\x1A\n")) {
            return 'image/png';
        }

        if (strlen($isi) >= 12 && substr($isi, 0, 4) === 'RIFF' && substr($isi, 8, 4) === 'WEBP') {
            return 'image/webp';
        }

        return null;
    }
}
