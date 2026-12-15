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
use SodiumException;
use Throwable;
use ValueError;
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

    private const DISK_PUBLIK = 'public';

    private const FOLDER_BARANG = 'barang';

    private const FOLDER_ARSIP = 'arsip-data';

    /** Batas aman: 250 berkas, masing-masing maks 5 MB, total maks 150 MB. */
    private const MAKS_BERKAS = 250;

    private const MAKS_PER_BERKAS = 5120; // KB

    private const MAKS_TOTAL = 153600; // KB

    private const MIME_GAMBAR = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const EKSTENSI_GAMBAR = ['jpg', 'jpeg', 'png', 'webp'];

    /** Nama berkas wadah terenkripsi di dalam ZIP luar. */
    private const BERKAS_TERENKRIPSI = 'arsip.lock';

    private const ALGORITMA = 'xchacha20-poly1305-arg2id';

    /**
     * Bangun arsip ZIP dari data terkini dan kembalikan nama berkas.
     */
    public function ekspor(bool $sertakanPermintaan, User $pengguna, ?string $kataSandi = null): string
    {
        $namaBerkas = 'lostfound-arsip-'.CarbonImmutable::now()->format('Ymd-His').'-'.bin2hex(random_bytes(3)).'.zip';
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
                    'nomor_whatsapp' => $p->nomor_whatsapp,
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
                $pathFotoAbsolut = $this->cariPathFotoBarang($item->foto);

                if ($pathFotoAbsolut !== null) {
                    $zip->addFile(
                        $pathFotoAbsolut,
                        'foto/'.basename((string) $item->foto),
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

        if ($kataSandi !== null && $kataSandi !== '') {
            $this->enkripsiArsip($pathAbsolut, $kataSandi);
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
    public function impor(string $pathArsip, string $mode, bool $sertakanPermintaan, ?string $kataSandi = null): array
    {
        $pathAbsolut = Storage::disk(self::DISK_PRIVAT)->path($pathArsip);

        if (! is_file($pathAbsolut)) {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        $zip = new ZipArchive;

        if ($zip->open($pathAbsolut) !== true) {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        $pathKerja = $pathAbsolut;
        $pathSementaraDekripsi = null;

        try {
            // Deteksi otomatis: ZIP luar hanya berisi arsip.lock berarti
            // isinya terenkripsi dan wajib kata sandi yang benar.
            $namaDalam = $this->namaDalamArsip($zip);

            if ($namaDalam !== null) {
                if ($kataSandi === null || $kataSandi === '') {
                    throw new RuntimeException(__('messages.arsip.password_required'));
                }

                $infoKunci = $zip->statName($namaDalam);

                if ($infoKunci === false) {
                    throw new RuntimeException(__('messages.arsip.format_invalid'));
                }

                $this->validasiEntriZip($infoKunci, self::MAKS_TOTAL + 10240);

                $isiTerenkripsi = $zip->getFromName($namaDalam);

                if ($isiTerenkripsi === false) {
                    throw new RuntimeException(__('messages.arsip.format_invalid'));
                }

                $isiZipDalam = $this->dekripsiPayload($isiTerenkripsi, $kataSandi);
                $pathSementaraDekripsi = Storage::disk(self::DISK_PRIVAT)->path(
                    self::FOLDER_ARSIP.'/dekripsi-'.bin2hex(random_bytes(8)).'.zip'
                );

                // Folder arsip-data mungkin belum ada di disk segar.
                $direktoriDekripsi = dirname($pathSementaraDekripsi);

                if (! is_dir($direktoriDekripsi)) {
                    mkdir($direktoriDekripsi, 0775, true);
                }

                file_put_contents($pathSementaraDekripsi, $isiZipDalam);
                $pathKerja = $pathSementaraDekripsi;
                $zip->close();
                $zip = new ZipArchive;

                if ($zip->open($pathKerja) !== true) {
                    throw new RuntimeException(__('messages.arsip.format_invalid'));
                }
            } elseif ($kataSandi !== null && $kataSandi !== '') {
                // Kata sandi diberikan untuk arsip biasa: abaikan diam-diam
                // agar alur impor lama tetap berjalan tanpa kejutan.
            }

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
            $this->validasiSidikJari($zip, $manifest, $sertakanPermintaan);
            $this->validasiKategori($kategoriData);
            $this->validasiPermintaan($permintaanData, $barangData);
            $this->validasiBarang($barangData, $kategoriData, $sertakanPermintaan, $permintaanData);
            $this->validasiBerkasArsip($daftar, $barangData, $permintaanData);

            $hasil = ['kategori' => 0, 'barang' => 0, 'permintaan' => 0, 'berkas' => 0];
            $berkasBaru = [];
            $berkasLamaUntukHapus = [];

            try {
                DB::transaction(function () use (
                    $zip,
                    $kategoriData,
                    $barangData,
                    $permintaanData,
                    $mode,
                    $sertakanPermintaan,
                    &$hasil,
                    &$berkasBaru,
                    &$berkasLamaUntukHapus
                ): void {
                    $pemetaanKategori = $this->imporKategori($kategoriData, $mode, $hasil);
                    $pemetaanBarang = $this->imporBarang(
                        $zip,
                        $barangData,
                        $pemetaanKategori,
                        $mode,
                        $hasil,
                        $berkasBaru,
                        $berkasLamaUntukHapus,
                    );

                    if ($sertakanPermintaan) {
                        $this->imporPermintaan(
                            $zip,
                            $permintaanData,
                            $pemetaanBarang,
                            $mode,
                            $hasil,
                            $berkasBaru,
                            $berkasLamaUntukHapus,
                        );
                    }
                });
            } catch (Throwable $exception) {
                // Bersihkan berkas yang baru disalin apabila transaksi basis data rollback.
                foreach ($berkasBaru as $berkas) {
                    Storage::disk($berkas['disk'])->delete($berkas['path']);
                }

                throw $exception;
            }

            foreach ($berkasLamaUntukHapus as $berkas) {
                Storage::disk($berkas['disk'])->delete($berkas['path']);
            }

            return $hasil;
        } finally {
            $zip->close();

            if ($pathSementaraDekripsi !== null && is_file($pathSementaraDekripsi)) {
                unlink($pathSementaraDekripsi);
            }
        }
    }

    /**
     * Bungkus ZIP yang baru dibangun ke wadah terenkripsi arsip.lock.
     * Kunci diturunkan dengan Argon2id (sodium crypto_pwhash) dari kata
     * sandi + salt acak 16 byte; isi dibaca penuh lalu ditimpa wadah baru
     * berisi hanya arsip.lock agar tidak ada sisa plaintext.
     */
    private function enkripsiArsip(string $pathAbsolut, string $kataSandi): void
    {
        $isiZip = file_get_contents($pathAbsolut);

        if ($isiZip === false || $isiZip === '') {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        $salt = random_bytes(16);
        $kunci = sodium_crypto_pwhash(
            SODIUM_CRYPTO_SECRETBOX_KEYBYTES,
            $kataSandi,
            $salt,
            SODIUM_CRYPTO_PWHASH_OPSLIMIT_INTERACTIVE,
            SODIUM_CRYPTO_PWHASH_MEMLIMIT_INTERACTIVE,
        );

        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $cipher = sodium_crypto_secretbox($isiZip, $nonce, $kunci);
        sodium_memzero($kunci);

        $wadah = json_encode([
            'format' => 'lost-and-found-fasilkom-encrypted',
            'algoritma' => self::ALGORITMA,
            'salt' => base64_encode($salt),
            'nonce' => base64_encode($nonce),
            'payload' => base64_encode($cipher),
        ]);

        $pathBaru = $pathAbsolut.'.sementara';
        $zip = new ZipArchive;

        if ($zip->open($pathBaru, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException(__('messages.error.file_store_failed'));
        }

        try {
            $zip->addFromString(self::BERKAS_TERENKRIPSI, (string) $wadah);
        } finally {
            $zip->close();
        }

        if (! @rename($pathBaru, $pathAbsolut)) {
            if (is_file($pathBaru)) {
                @unlink($pathBaru);
            }

            throw new RuntimeException(__('messages.error.file_store_failed'));
        }
    }

    /**
     * Dekripsi wadah arsip.lock menjadi isi ZIP dalam.
     */
    private function dekripsiPayload(string $wadahJson, string $kataSandi): string
    {
        $data = json_decode($wadahJson, true);

        if (! is_array($data) || ($data['format'] ?? null) !== 'lost-and-found-fasilkom-encrypted' || ($data['algoritma'] ?? null) !== self::ALGORITMA) {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        $salt = base64_decode((string) ($data['salt'] ?? ''), true);
        $nonce = base64_decode((string) ($data['nonce'] ?? ''), true);
        $cipher = base64_decode((string) ($data['payload'] ?? ''), true);

        if ($salt === false || strlen($salt) !== 16 || $nonce === false || strlen($nonce) !== SODIUM_CRYPTO_SECRETBOX_NONCEBYTES || $cipher === false || $cipher === '') {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        try {
            $kunci = sodium_crypto_pwhash(
                SODIUM_CRYPTO_SECRETBOX_KEYBYTES,
                $kataSandi,
                $salt,
                SODIUM_CRYPTO_PWHASH_OPSLIMIT_INTERACTIVE,
                SODIUM_CRYPTO_PWHASH_MEMLIMIT_INTERACTIVE,
            );

            $isi = sodium_crypto_secretbox_open($cipher, $nonce, $kunci);
            sodium_memzero($kunci);
        } catch (SodiumException|ValueError) {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        if ($isi === false) {
            throw new RuntimeException(__('messages.arsip.password_invalid'));
        }

        return $isi;
    }

    /**
     * Kembalikan nama wadah bila ZIP luar hanya berisi arsip.lock,
     * null bila arsip biasa. Deteksi ini yang membuat impor otomatis.
     */
    private function namaDalamArsip(ZipArchive $zip): ?string
    {
        $daftar = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $info = $zip->statIndex($i);

            if ($info !== false && ! str_ends_with((string) $info['name'], '/')) {
                $daftar[] = (string) $info['name'];
            }
        }

        if (count($daftar) === 1 && $daftar[0] === self::BERKAS_TERENKRIPSI) {
            return $daftar[0];
        }

        return null;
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
            $ukuranKb = $this->validasiEntriZip($info, self::MAKS_PER_BERKAS);
            $totalKb += $ukuranKb;
        }

        if ($totalKb > self::MAKS_TOTAL) {
            throw new RuntimeException(__('messages.arsip.archive_too_large'));
        }
    }

    /**
     * Periksa keamanan jalur, symlink POSIX, rasio zip bomb, dan batas ukuran satu entri ZIP.
     *
     * @param  array<string, mixed>  $info
     */
    private function validasiEntriZip(array $info, int $maksPerBerkasKb): int
    {
        $nama = (string) ($info['name'] ?? '');

        if ($nama === '' || str_contains($nama, "\0") || str_contains($nama, '\\') || str_starts_with($nama, '/') || preg_match('#(^|/)\.\.(/|$)#', $nama) === 1) {
            throw new RuntimeException(__('messages.arsip.unsafe_path'));
        }

        $modePosix = (((int) ($info['external_attributes'] ?? 0)) >> 16) & 0170000;

        if ($modePosix === 0120000) {
            throw new RuntimeException(__('messages.arsip.unsafe_path'));
        }

        $ukuranAsli = (int) ($info['size'] ?? 0);
        $ukuranKompresi = max(1, (int) ($info['comp_size'] ?? 1));

        // Tolak zip bomb: berkas tidak boleh mengembang ratusan kali lipat secara tidak wajar.
        if ($ukuranAsli > $ukuranKompresi * 100 && $ukuranAsli > 10240) {
            throw new RuntimeException(__('messages.arsip.unsafe_path'));
        }

        $ukuranKb = (int) ceil($ukuranAsli / 1024);

        if ($ukuranKb > $maksPerBerkasKb) {
            throw new RuntimeException(__('messages.arsip.file_too_large', ['name' => basename($nama)]));
        }

        return $ukuranKb;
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
     * Pastikan sidik jari SHA-256 di manifest lengkap dan cocok dengan berkas JSON asli.
     *
     * @param  array<string, mixed>  $manifest
     */
    private function validasiSidikJari(ZipArchive $zip, array $manifest, bool $sertakanPermintaan): void
    {
        $sidikJari = $manifest['sha256'] ?? null;

        if (! is_array($sidikJari)) {
            throw new RuntimeException(__('messages.arsip.format_invalid'));
        }

        $wajib = ['kategori.json', 'barang.json'];

        if ($sertakanPermintaan) {
            $wajib[] = 'permintaan.json';
        }

        foreach ($wajib as $nama) {
            if (! isset($sidikJari[$nama]) || ! is_string($sidikJari[$nama])) {
                throw new RuntimeException(__('messages.arsip.format_invalid'));
            }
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
     * @param  array<int, mixed>  $permintaanData
     */
    private function validasiBarang(array $barangData, array $kategoriData, bool $sertakanPermintaan, array $permintaanData): void
    {
        $idKategori = [];

        foreach ($kategoriData as $baris) {
            if (is_array($baris) && isset($baris['id'])) {
                $idKategori[(int) $baris['id']] = true;
            }
        }

        $barangPunyaKlaimAktif = [];

        if ($sertakanPermintaan) {
            foreach ($permintaanData as $baris) {
                if (is_array($baris) && in_array($baris['status'] ?? null, ['diajukan', 'disetujui'], true)) {
                    foreach ((array) ($baris['barang_ids'] ?? []) as $idBarangKlaim) {
                        $barangPunyaKlaimAktif[(int) $idBarangKlaim] = true;
                    }
                }
            }
        }

        $statusSah = ['tersedia', 'terambil', 'dimusnahkan'];

        if ($sertakanPermintaan) {
            $statusSah[] = 'diajukan';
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

            if (! in_array($baris['status'], $statusSah, true)) {
                throw new RuntimeException(__('messages.arsip.invalid_item'));
            }

            // Barang berstatus diajukan hanya sah jika memang dipasangkan dengan permintaan aktif di arsip.
            if ($baris['status'] === 'diajukan' && ! isset($barangPunyaKlaimAktif[(int) ($baris['id'] ?? 0)])) {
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

            foreach (['nomor_permintaan', 'kode_resi', 'nama_pemohon', 'email', 'npm_nik', 'status'] as $kolom) {
                if (! isset($baris[$kolom]) || ! is_string($baris[$kolom]) || trim($baris[$kolom]) === '') {
                    throw new RuntimeException(__('messages.arsip.invalid_request'));
                }
            }

            if (isset($baris['nomor_whatsapp']) && (! is_string($baris['nomor_whatsapp']) || mb_strlen($baris['nomor_whatsapp']) > 20)) {
                throw new RuntimeException(__('messages.arsip.invalid_request'));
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
     * @param  array<int, array{disk: string, path: string}>  $berkasBaru
     * @param  array<int, array{disk: string, path: string}>  $berkasLamaUntukHapus
     * @return array<int, int>
     */
    private function imporBarang(
        ZipArchive $zip,
        array $barangData,
        array $pemetaanKategori,
        string $mode,
        array &$hasil,
        array &$berkasBaru,
        array &$berkasLamaUntukHapus,
    ): array {
        $pemetaan = [];

        foreach ($barangData as $baris) {
            $idLama = isset($baris['id']) ? (int) $baris['id'] : null;
            $kategoriId = $pemetaanKategori[(int) $baris['kategori_id']] ?? (int) $baris['kategori_id'];

            $barang = $idLama !== null && $mode === 'timpa'
                ? Barang::query()->find($idLama)
                : null;

            // Mode abaikan: barang dengan ID lama yang sudah ada dilewati total,
            // tidak ditimpa sebagian dan fotonya tidak disentuh.
            if ($mode === 'abaikan' && $idLama !== null) {
                $sudahAda = Barang::query()->find($idLama);

                if ($sudahAda !== null) {
                    $pemetaan[$idLama] = $sudahAda->id;

                    continue;
                }
            }

            $barang ??= new Barang;
            $fotoSebelumnya = $barang->foto;
            $pathFoto = null;

            if (! empty($baris['foto'])) {
                // Foto barang disajikan lewat katalog publik sehingga wajib berada di disk publik.
                $pathFoto = $this->salinGambar(
                    $zip,
                    'foto/'.basename((string) $baris['foto']),
                    self::FOLDER_BARANG,
                    self::DISK_PUBLIK,
                );
                $berkasBaru[] = ['disk' => self::DISK_PUBLIK, 'path' => $pathFoto];
                $hasil['berkas']++;

                if ($fotoSebelumnya !== null && $fotoSebelumnya !== '') {
                    $berkasLamaUntukHapus[] = ['disk' => self::DISK_PUBLIK, 'path' => $fotoSebelumnya];
                }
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
     * @param  array<int, array{disk: string, path: string}>  $berkasBaru
     * @param  array<int, array{disk: string, path: string}>  $berkasLamaUntukHapus
     */
    private function imporPermintaan(
        ZipArchive $zip,
        array $permintaanData,
        array $pemetaanBarang,
        string $mode,
        array &$hasil,
        array &$berkasBaru,
        array &$berkasLamaUntukHapus,
    ): void {
        $idUserValid = User::query()->pluck('id')->all();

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
                $pathBaruIdentitas = $this->salinGambar(
                    $zip,
                    'berkas/'.basename((string) $baris['foto_identitas']),
                    'pengajuan/identitas',
                    self::DISK_PRIVAT,
                );
                $berkasBaru[] = ['disk' => self::DISK_PRIVAT, 'path' => $pathBaruIdentitas];

                if ($pathIdentitas !== null && $pathIdentitas !== '') {
                    $berkasLamaUntukHapus[] = ['disk' => self::DISK_PRIVAT, 'path' => $pathIdentitas];
                }

                $pathIdentitas = $pathBaruIdentitas;
                $hasil['berkas']++;
            }

            if (! empty($baris['foto_selfie'])) {
                $pathBaruSelfie = $this->salinGambar(
                    $zip,
                    'berkas/'.basename((string) $baris['foto_selfie']),
                    'pengajuan/selfie',
                    self::DISK_PRIVAT,
                );
                $berkasBaru[] = ['disk' => self::DISK_PRIVAT, 'path' => $pathBaruSelfie];

                if ($pathSelfie !== null && $pathSelfie !== '') {
                    $berkasLamaUntukHapus[] = ['disk' => self::DISK_PRIVAT, 'path' => $pathSelfie];
                }

                $pathSelfie = $pathBaruSelfie;
                $hasil['berkas']++;
            }

            $diprosesOleh = isset($baris['diproses_oleh']) && in_array((int) $baris['diproses_oleh'], $idUserValid, true)
                ? (int) $baris['diproses_oleh']
                : null;

            $permintaan->fill([
                'nomor_permintaan' => $baris['nomor_permintaan'],
                'kode_resi' => $baris['kode_resi'],
                'nama_pemohon' => $baris['nama_pemohon'],
                'email' => $baris['email'],
                'nomor_whatsapp' => $baris['nomor_whatsapp'] ?? null,
                'npm_nik' => $baris['npm_nik'],
                'foto_identitas' => $pathIdentitas,
                'foto_selfie' => $pathSelfie,
                'status' => $baris['status'],
                'alasan_admin' => $baris['alasan_admin'] ?? null,
                'tanggal_pengajuan' => $baris['tanggal_pengajuan'] ?? now(),
                'consent_at' => $baris['consent_at'] ?? null,
                'diproses_oleh' => $diprosesOleh,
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
     * Cari berkas foto barang di disk publik lalu jatuhkan ke disk privat untuk data arsip lama.
     */
    private function cariPathFotoBarang(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        foreach ([self::DISK_PUBLIK, self::DISK_PRIVAT] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->path($path);
            }
        }

        return null;
    }

    /**
     * Salin satu berkas gambar dari arsip ke disk tujuan dengan nama acak.
     * Isi divalidasi dengan magic bytes agar bukan skrip terselubung.
     */
    private function salinGambar(ZipArchive $zip, string $namaDiArsip, string $folderTujuan, string $diskTujuan): string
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

        Storage::disk($diskTujuan)->put($namaBaru, $isi);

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
