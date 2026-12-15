# 05: Pengembangan dan Pengujian

## 1. Setup Lingkungan Lokal

### Prasyarat
- PHP **8.4.1+** (ekstensi `pdo_sqlite`, `pdo_mysql`, `mbstring`, `gd`, `zip`, `sodium`, `intl`, `bcmath`, `dom`, `xml`, `fileinfo`, `openssl`)
- Composer 2.2+
- Node.js **22.12+** (atau 20.19+) dan npm

### Menjalankan Secara Lokal (SQLite)

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Untuk pengguna Linux, helper otomatis juga tersedia:

```bash
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed
```

### Menjalankan dengan MySQL Lokal (Linux)

```bash
./scripts/local/mysql.sh use lost_and_found root '' 127.0.0.1 3306
./scripts/local/mysql.sh seed
```

Helper `sqlite.sh` dan `mysql.sh` mendukung subperintah `use`, `seed`, serta `clear` (untuk mereset database lokal dan menghapus berkas contoh `contoh-*.jpg`).

## 2. Konvensi Pengembangan

- **Validasi dan Query**: Letakkan aturan masukan di Form Request (`app/Http/Requests/`). Gunakan `DB::transaction()` dan `lockForUpdate()` saat mengubah status data kritis, dan pakai `App\Support\SqlLike::whereContains()` untuk pencarian `LIKE` yang aman.
- **Pencabutan Sesi/Token**: Kolom `remember_token` tidak berada di `$fillable`; gunakan `forceFill([...])->save()` atau Query Builder saat mereset token autentikasi.
- **Lokalisasi dan Antarmuka**: Seluruh teks antarmuka wajib ditambahkan berpasangan di `lang/id/ui.php` dan `lang/en/ui.php`, serta pesan validasi di `lang/{id,en}/validation.php`. Hindari `<style>` dan `script` inline pada template Blade agar selaras dengan CSP nonce.
- **Kolaborasi Lintas OS**: Gunakan PSR-4 `PascalCase` untuk class PHP, huruf kecil/kebab-case untuk view Blade, akhiran baris LF (kecuali `.bat`/`.cmd` mengikuti `.gitattributes`), dan jangan mengubah migrasi yang sudah masuk ke `dev`.

## 3. Alur Branch Git

| Branch | Peran |
| :--- | :--- |
| `main` | Branch rilis dan produksi stabil |
| `dev` | Branch integrasi bersama sebelum masuk ke `main` |
| `devs/<nama>` | Branch pengerjaan pribadi masing-masing kontributor |

Alur standar:

```bash
git switch devs/<nama>
git fetch origin
git merge origin/dev
```

Pakai format Conventional Commits Bahasa Indonesia tanpa kurung scope (contoh: `feat: ...`, `fix: ...`, `docs: ...`, `chore: ...`), lalu ajukan pull request menuju `dev`.

## 4. Pemeriksaan Kualitas dan Pengujian

Composer menyediakan skrip pintas DX untuk pengembang maupun agen otomatis:

```bash
composer check        # Bersihkan cache config, cek Laravel Pint, dan jalankan seluruh tes PHPUnit
composer lint         # Cek gaya kode PHP menggunakan Laravel Pint
composer lint:fix     # Perbaiki format kode PHP otomatis dengan Laravel Pint
composer test         # Jalankan php artisan test
npm run build         # Bangun aset Vite dan font self-hosted untuk produksi
```

Cakupan suite pengujian otomatis (`tests/Unit/` dan `tests/Feature/`) meliputi:
- Transisi status permintaan, barang, dan usulan pemusnahan (termasuk pengujian konkurensi klaim dan urutan kode resi).
- Autentikasi, rate limiting per IP dan lintas-IP, single active session, ingat saya, reset kata sandi 30 menit, dan perlindungan Admin terakhir.
- Pengajuan publik, nomor WhatsApp opsional, viewer berkas identitas privat, verifikasi pengaju sebelum persetujuan/penolakan, cek status publik, dan dialog panduan pengunjung.
- Ekspor/impor arsip ZIP biasa dan terenkripsi `arsip.lock`, pemulihan foto ke disk publik, penolakan traversal/symlink/sha256 hilang.
- Ekspor laporan PDF dan Excel dengan sanitasi formula injection.
- Avatar pengguna (Google/Gravatar/fallback placeholder dan proteksi SSRF/MIME).
- Header keamanan CSP/no-store (termasuk pada halaman 404), audit log tanpa kebocoran PII, serta konsistensi lokalisasi ID/EN.

Pipeline GitHub Actions (`.github/workflows/ci.yml`) memverifikasi `composer validate`, seluruh suite tes pada SQLite dan MySQL 8.4, Laravel Pint, cache config/route/view, audit dependensi (`composer audit`, `npm audit --audit-level=high`), dan build smoke test Docker image.
