# Lost and Found Fasilkom UNSIKA

Sistem informasi barang hilang dan temuan untuk Fakultas Ilmu Komputer Universitas Singaperbangsa Karawang (Fasilkom UNSIKA). Pengunjung dapat mencari barang temuan, mengajukan klaim tanpa akun, dan memantau status lewat kode resi. Admin Tata Usaha memverifikasi identitas pengaju dan mengelola data master serta arsip ZIP terenkripsi, sedangkan Pengawas memantau proses, menyetujui pemusnahan, dan menyusun laporan.

> Rilis Final Hotfix (14 Desember 2026). Lihat panduan terstruktur di [`docs/README.md`](docs/README.md) dan catatan perubahan di [`CHANGELOG.md`](CHANGELOG.md).

## Fitur Utama

### Pengunjung (Publik)

- Katalog barang berstatus `tersedia` dengan pencarian teks, filter kategori, paginasi, dan arsip 5 barang terbaru yang sudah terambil.
- Dialog Panduan 4 langkah (`Panduan`), halaman Tanya Jawab (`/faq`), detail barang, serta formulir klaim dengan unggahan KTP/KTM, swafoto, dan nomor WhatsApp aktif opsional.
- Kode resi `LF-YYYYMMDD-NNNN` dan halaman Cek Status (`/cek-status`) yang menampilkan status terkini beserta nama pemohon tersamar.
- Riwayat resi disimpan secara lokal hanya pada `localStorage` browser perangkat (`lf_riwayat`, maksimal 10 kode unik).
- Dua bahasa (Bahasa Indonesia dan Bahasa Inggris) serta tiga pilihan tema (`Sistem`, **Ink Navy** terang, dan **Midnight Ink** gelap).

### Admin (Tata Usaha)

- Autentikasi email atau username, satu sesi aktif per pengguna (`EnsureSingleSession`), opsi "Ingat saya" (masa berlaku 7 hari), dan dialog pemberitahuan bila sesi diambil alih perangkat lain.
- Manajemen akun staf, kontrol aktif/nonaktif dengan proteksi minimal satu Admin aktif, serta reset kata sandi untuk akun lain (masa berlaku sandi sementara 30 menit).
- Pengelolaan kategori dan barang temuan dengan pencarian, filter kategori/status/lokasi penemuan, serta foto publik.
- Pemeriksaan data lengkap pengaju (nama, email, nomor WhatsApp, NPM/NIP, foto KTP/KTM privat, swafoto, dan foto barang) sebelum menentukan **Setujui**, **Tolak**, atau **Tandai diambil**.
- Pemantauan umur simpan barang (>1, >2, >3 tahun) dan pengajuan usulan pemusnahan ke Pengawas.
- Ekspor dan impor data dalam arsip ZIP dengan deteksi otomatis enkripsi kata sandi (`arsip.lock` berbasis `Argon2id` + `XChaCha20-Poly1305`).
- Indikator foto profil di sidebar dan daftar pengguna (resolusi otomatis melalui proxy server ke Google lalu Gravatar dengan placeholder inisial).

### Pengawas

- Dashboard pemantauan status klaim dan usulan pemusnahan.
- Persetujuan atau penolakan usulan pemusnahan barang berumur di atas 3 tahun.
- Riwayat pengambilan barang dan ekspor laporan rekap periode ke PDF dan Excel (dilengkapi sanitasi formula injection).

## Stack Teknologi

- PHP 8.4+ dan Laravel 13
- MySQL 8.4 (produksi / Docker) dan SQLite (lokal / pengujian)
- Blade, Tailwind CSS 4, Vite 8, font self-hosted IBM Plex Sans & IBM Plex Mono
- DomPDF, Maatwebsite Excel, ZipArchive, libsodium (`Argon2id` + `XChaCha20-Poly1305`)
- PHPUnit 12, Laravel Pint, GitHub Actions CI

## Memulai Secara Lokal

### SQLite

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
php artisan serve
```

### MySQL (Linux)

```bash
./scripts/local/mysql.sh use lost_and_found root '' 127.0.0.1 3306
./scripts/local/mysql.sh seed
php artisan serve
```

### Docker Compose

```bash
cp .env.docker.example .env.docker
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
# Isi APP_KEY, DB_PASSWORD, dan DB_ROOT_PASSWORD di .env.docker
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
```

Untuk lingkungan produksi, gunakan template `.env.docker.production.example` (Docker) atau `.env.production.example` (server VPS), lalu ikuti panduan di [`docs/06-deployment-and-operations.md`](docs/06-deployment-and-operations.md).

## Akun Demo Lokal

Seeder mengisi akun demo berikut hanya ketika `APP_ENV=local` (kata sandi bawaan: `password`):

| Email | Username | Peran | Status |
| :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif |

Di lingkungan `APP_ENV=production`, buat akun Admin perdana dengan `php artisan admin:create`.

## Perintah Pengujian dan Kualitas

```bash
composer check        # Config clear, Laravel Pint, dan suite tes PHPUnit
composer lint         # Pemeriksaan format kode PHP
npm run build         # Build aset frontend Vite produksi
```

## Dokumentasi

- [Indeks Dokumentasi](docs/README.md)
- [01: Gambaran Umum](docs/01-overview.md)
- [02: Fitur dan Alur Penggunaan](docs/02-features-and-flows.md)
- [03: Arsitektur dan Database](docs/03-architecture-and-database.md)
- [04: Keamanan dan Privasi](docs/04-security-and-privacy.md)
- [05: Pengembangan dan Pengujian](docs/05-development-and-testing.md)
- [06: Deployment dan Operasional](docs/06-deployment-and-operations.md)

## Tim Pengembang dan Pemeliharaan

Aplikasi ini dirancang dan dibangun oleh mahasiswa Program Studi Informatika Fasilkom UNSIKA Angkatan 2024 bersama pengelola repositori:

- **Hideo Kojima** (`highriseaeris1`, Repository Maintainer)
- **Atika** (`2410631170013`)
- **Ratu** (`2410631170044`)
- **Ibnu** (`2410631170075`, [Noot002](https://github.com/Noot002))
- **Deandra** (`2410631170133`, [Redwinter666](https://github.com/Redwinter666))

Operasional dan kode sumber aplikasi dikelola oleh Fasilkom UNSIKA.
