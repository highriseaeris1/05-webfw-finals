# Lost and Found Fasilkom UNSIKA

Sistem informasi barang temuan untuk Tata Usaha Fasilkom UNSIKA. Pengunjung dapat
mencari barang temuan dan mengajukan pengambilan tanpa akun. Admin mengelola data
dan memverifikasi identitas pemohon. Pengawas memantau proses, menyetujui pemusnahan,
dan menyusun laporan.

> Status: **Rilis Final (pembaruan 14 Desember 2026)**. Dokumentasi lengkap tersedia di
> [`docs/README.md`](docs/README.md) dan ringkasan perubahan di
> [`docs/12-release-notes.md`](docs/12-release-notes.md).
>
> **Catatan migrasi repositori:** Repositori ini diinisialisasi ulang pada 5 Desember 2026
> setelah insiden privasi pada riwayat lama. Detail lengkap ada di
> [`docs/MIGRATION.md`](docs/MIGRATION.md).

## Fitur

### Publik (tanpa akun atau login)

- Katalog barang berstatus `tersedia` dengan pencarian, filter kategori, dan paginasi.
- Detail barang dan daftar barang berstatus sudah terambil.
- Pengajuan pengambilan tanpa akun: isi nama, email, NPM/NIK, unggah foto KTP/KTM dan
  selfie, lalu centang persetujuan pemrosesan data.
- Kode resi `LF-YYYYMMDD-NNNN` untuk cek status dengan nama pemohon tersamar.
- Riwayat resi disimpan hanya di `localStorage` browser (`lf_riwayat`, maksimal 10 kode).
  Petunjuk tanpa login, anjuran perangkat pribadi non-incognito, dan anjuran screenshot
  kode resi tampil di beranda, formulir klaim, halaman berhasil, serta dialog Panduan
  Pengunjung (`#visitor-guide-dialog`, 4 langkah, dipicu dari tombol Panduan/Guide di
  header).
- Dukungan dua bahasa: Bahasa Indonesia (default) dan Bahasa Inggris melalui tombol
  bahasa (`POST /locale`, cookie `lf_locale`), mencakup antarmuka, enum, pesan validasi,
  ekspor laporan, dan halaman galat.
- Tema terang **Warm Architectural Paper** dan tema gelap **Deep Warm Charcoal** mengikuti
  preferensi sistem dengan tombol ikon 34px tanpa bingkai (`sistem -> terang -> gelap`),
  tombol primer tema gelap seragam charcoal, serta paginasi kustom terlokalisasi
  (`Menampilkan`/`Showing`) di seluruh halaman daftar.
- Tipografi **IBM Plex Sans** dan **IBM Plex Mono** di-self-host lewat Vite `@fonts`.
- Footer di halaman publik dan autentikasi (tidak tampil di panel Admin/Pengawas): memuat
  lambang UNSIKA dan lambang Fasilkom adaptif terang/gelap bersama teks bertumpuk
  `Fasilkom UNSIKA` / `Universitas Singaperbangsa Karawang`, empat tautan ikon sosial
  resmi UNSIKA dan Fasilkom, serta popover `Tim Pengembang` / `Development Team` dengan baris kohort
  `Angkatan 2024` / `Class of 2024`.

### Admin / Tata Usaha

- Login email atau username, logout, ubah kata sandi, dan proteksi sesi aktif.
- Dashboard ringkasan data nyata.
- CRUD kategori dan barang dengan pencarian, filter kategori/status/lokasi penemuan, serta
  paginasi. Foto wajib saat tambah barang dan saat edit bila belum ada; nama penemu
  opsional; lokasi penemuan hanya tampil di panel Admin.
- Kelola permintaan: pencarian, filter status/tanggal, paginasi, viewer berkas identitas
  privat, persetujuan/penolakan, dan penandaan sudah diambil.
- Pemantauan umur barang (>1, >2, >3 tahun), pengajuan pemusnahan, dan riwayat pengambilan.
- Kelola pengguna dengan proteksi minimal satu Admin aktif.

### Pengawas

- Dashboard pemantauan dan kandidat pemusnahan.
- Persetujuan dan penolakan usulan pemusnahan.
- Riwayat pengambilan barang.
- Laporan rekap periode dengan ekspor PDF dan Excel (memuat nama barang dan sanitasi formula).

## Stack

- PHP **8.4.1+**, Laravel 13
- MySQL 8.4 (produksi/Docker) atau SQLite (lokal/pengujian)
- Blade, Tailwind CSS 4, Vite 8 dengan self-hosted `@fonts` (IBM Plex Sans, IBM Plex Mono)
- DomPDF dan Maatwebsite Excel
- PHPUnit 12
- Docker (PHP 8.4 + Apache) dan MySQL 8.4
- GitHub Actions dan Dependabot

## Quick start: SQLite

```bash
composer install
cp .env.example .env
php artisan key:generate

# Linux: helper database
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed

# Alternatif manual
# touch database/database.sqlite
# php artisan migrate --seed

php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Quick start: MySQL

Jalankan `composer install`, `cp .env.example .env`, `php artisan key:generate`,
`php artisan storage:link`, `npm install`, dan `npm run build` terlebih dahulu, lalu:

```bash
./scripts/local/mysql.sh use
./scripts/local/mysql.sh seed
php artisan serve
```

Helper menerima argumen: `mysql.sh use [database] [username] [password] [host] [port]`.
Salinan `.env` sebelumnya disimpan ke `storage/app/private/env-backups/`.

## Docker

```bash
cp .env.docker.example .env.docker

# Buat APP_KEY
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"

# Wajib isi DB_PASSWORD dan DB_ROOT_PASSWORD di .env.docker
# Demo lokal: RUN_SEEDER=false; RUN_MIGRATIONS=true
# Produksi: RUN_SEEDER=false; RUN_MIGRATIONS=false (migrasi dijalankan terpisah)
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
```

Buka `http://localhost:8000`. Container berjalan sebagai `www-data` pada port internal
8080. Untuk profil produksi, salin `.env.docker.production.example` menjadi `.env.docker`,
isi kredensial, pasang reverse proxy TLS, dan biarkan `RUN_SEEDER=false`.

Reset total (menghapus volume database dan berkas KTP/selfie):
`docker compose --env-file .env.docker down -v`.

## Akun demo

| Email | Username | Peran | Status | Password |
| :--- | :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif | `password` |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif | `password` |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif | `password` |

Seeder demo otomatis dilewati saat `APP_ENV=production`. Buat akun Admin produksi melalui
`php artisan admin:create`.

## Helper database Linux

```bash
./scripts/local/sqlite.sh use|seed|clear
./scripts/local/mysql.sh use|seed|clear
```

- `use`: atur `.env`, backup `.env` lama, buat database, jalankan migrasi.
- `seed`: jalankan migrasi dan isi data demo secara idempotent.
- `clear`: reset database lokal dan hapus berkas contoh (`contoh-*.jpg`); meminta
  konfirmasi atau `--force`. Jangan jalankan di produksi.

## Pengujian dan kualitas

```bash
php artisan test
vendor/bin/pint --test
composer audit
npm audit
npm run build
```

Hasil verifikasi terakhir: **276 passed (1527 assertions)**, Laravel Pint bersih,
`npm run build` sukses, dan `npm audit` 0 vulnerability. Detail ada di
[`docs/07-testing-qa.md`](docs/07-testing-qa.md).

## Dokumentasi

- [Indeks dokumentasi](docs/README.md)
- [Overview](docs/01-overview.md)
- [Fitur dan pemetaan UC](docs/02-features.md)
- [Alur bisnis](docs/03-business-flows.md)
- [Arsitektur](docs/04-architecture.md)
- [Database](docs/05-database.md)
- [Keamanan dan privasi](docs/06-security-privacy.md)
- [Testing dan QA](docs/07-testing-qa.md)
- [Deployment](docs/08-deployment.md)
- [Operasional](docs/09-operations.md)
- [Pemetaan tim](docs/10-team-and-task-mapping.md)
- [Gap dan residual risk](docs/11-known-gaps.md)
- [Release notes](docs/12-release-notes.md)

Dokumen historis tersimpan di [`docs/archive/`](docs/archive/README.md).

## Keamanan dan privasi

- KTP/KTM dan selfie tersimpan di disk privat dan hanya dapat dibuka oleh Admin.
- Halaman sensitif memakai `Cache-Control: no-store`, `X-Robots-Tag: noindex`, CSP nonce,
  header keamanan, dan rate limit.
- Cek resi publik menyamarkan nama pemohon; persetujuan pemrosesan data tersimpan di basis data.
- Akses berkas privat, ekspor laporan, dan aksi sensitif dicatat ke `audit_logs`.
- Enkripsi at-rest KTP, retensi otomatis, MFA, captcha, dan pengujian penetrasi independen
  belum tersedia. Baca [`docs/06-security-privacy.md`](docs/06-security-privacy.md).

## Tim pengembang

| Anggota | Identitas | Branch | Peran | Lingkup fitur |
| :--- | :--- | :--- | :--- | :--- |
| **Hideo Kojima** | [github.com/highriseaeris1](https://github.com/highriseaeris1) | `devs/hideokojima` | Repository Maintainer | W4, W8, W12, rilis |
| **Atika Sari Ramadhani** | `2410631170013` | `devs/atika` | Kontributor | W5, W7 |
| **Ratu Bilqis Febriyani** | `2410631170044` | `devs/ratu` | Kontributor | W1, W2, W3 |
| **Ibnu Rahman Mulmuflihun** | `2410631170075` | `devs/ibnu` | Kontributor | W9, W10 |
| **Deandra Putra Yuriansyah** | `2410631170133` | `devs/dean` | Kontributor | W6, W11 |

## Catatan desain peran

Modul W1 sampai W12 telah diimplementasikan. Untuk W2 dan W11, aplikasi menggunakan dua
peran berakun (Admin dan Pengawas; 3 akun contoh: 2 Admin dan 1 Pengawas), sementara
Pengunjung berinteraksi tanpa akun atau login sesuai desain akhir proyek.
