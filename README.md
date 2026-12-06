# Lost and Found Fasilkom UNSIKA

Sistem informasi barang temuan untuk Tata Usaha Fasilkom UNSIKA. Pengunjung dapat
mencari barang temuan dan mengajukan pengambilan tanpa akun; Admin mengelola data dan
memverifikasi identitas; Pengawas memantau, menyetujui pemusnahan, dan membuat laporan.

> Status: **Final Release — revisi 6 Desember 2026**, **live** di
> <https://fasilkom-lostfound.my.id>. PR #22 (`devs/hideokojima → dev`) dan
> PR #23 (`dev → main`) sudah merged; code freeze aktif. Dokumentasi lengkap ada di
> [`docs/README.md`](docs/README.md), status deployment di
> [`docs/12-release-notes.md`](docs/12-release-notes.md).
>
> **Catatan riwayat repositori:** repositori ini diinisialisasi ulang satu kali pada
> 5 Desember 2026 setelah insiden privasi pada riwayat lama. Repositori lama
> (`05-webfw-finals-old`) diarsipkan private dan penomoran PR dimulai ulang. Detail:
> [`docs/MIGRATION.md`](docs/MIGRATION.md).

## Fitur

### Publik (tanpa akun)

- Katalog barang tersedia, pencarian, filter kategori, pagination.
- Detail barang dan status “sudah terambil”.
- Pengajuan pengambilan dengan nama, email, NPM/NIK, foto KTP/KTM, selfie, dan
  persetujuan pemrosesan data.
- Kode resi `LF-YYYYMMDD-NNNN` dan cek status dengan nama pemohon tersamar.
- Footer identitas kelompok (`Lost & Found` + 4 anggota/NPM) di halaman publik dan auth,
  tampil tepat satu kali; panel admin/pengawas tidak memuat footer.
- Tema terang/gelap otomatis + toggle manual.

### Admin / Tata Usaha

- Login email/username, logout, ubah kata sandi, proteksi sesi.
- Dashboard ringkasan nyata.
- CRUD kategori dan barang dengan pencarian, filter kategori/status/lokasi, dan
  pagination; foto wajib saat tambah dan wajib saat edit bila belum ada; nama penemu
  opsional; lokasi penemuan khusus panel admin.
- Kelola permintaan: cari/filter/pagination, viewer identitas privat, setujui/tolak,
  tandai diambil.
- Pemantauan umur barang, usulan pemusnahan, riwayat pengambilan.
- Kelola pengguna dan proteksi minimal satu Admin aktif.

### Pengawas

- Dashboard pemantauan dan kandidat pemusnahan.
- Persetujuan/penolakan usulan pemusnahan.
- Riwayat pengambilan.
- Laporan rekap periode + PDF + Excel (nama barang, sanitasi formula).

## Stack

- PHP **8.4.1+**, Laravel 13
- MySQL 8.4 (produksi/Docker) atau SQLite (lokal/test)
- Blade, Tailwind CSS 4, Vite 8
- DomPDF dan Maatwebsite Excel
- PHPUnit 12
- Docker (PHP 8.4 + Apache) dan MySQL 8.4
- GitHub Actions + Dependabot

## Quick start — SQLite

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

## Quick start — MySQL

Selesaikan dulu `composer install`, `cp .env.example .env`, `php artisan key:generate`,
`php artisan storage:link`, `npm install`, dan `npm run build` seperti pada SQLite.
Setelah itu:

```bash
./scripts/local/mysql.sh use
./scripts/local/mysql.sh seed
php artisan serve
```

Helper menerima parameter: `mysql.sh use [database] [username] [password] [host] [port]`.
`.env` lama dibackup ke `storage/app/private/env-backups/`.

## Docker

```bash
cp .env.docker.example .env.docker

# Isi APP_KEY
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"

# Wajib isi DB_PASSWORD dan DB_ROOT_PASSWORD di .env.docker
# Demo lokal: RUN_SEEDER=false; RUN_MIGRATIONS=true
# Produksi: RUN_SEEDER=false; RUN_MIGRATIONS=false (migrasi lewat langkah rilis)
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
```

Buka `http://localhost:8000`. Container berjalan sebagai `www-data` dengan port internal
8080. Untuk profil produksi:
`cp .env.docker.production.example .env.docker` (bukan hanya `--env-file`), isi
rahasia, gunakan reverse proxy TLS, dan jangan memakai `RUN_SEEDER=true`.

Reset total **menghapus volume database dan storage/KTP**:
`docker compose --env-file .env.docker down -v`.

## Akun demo

| Email | Username | Peran | Status | Password |
| :--- | :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif | `password` |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif | `password` |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif | `password` |

Seeder demo dilewati (warning, exit 0) saat `APP_ENV=production`. Ganti/hapus akun demo sebelum produksi.

## Helper database Linux

```bash
./scripts/local/sqlite.sh use|seed|clear
./scripts/local/mysql.sh use|seed|clear
```

- `use` — set `.env`, backup, buat database, migrasi.
- `seed` — migrasi + data demo idempotent.
- `clear` — reset database lokal + hapus `contoh-*.jpg`; butuh konfirmasi atau
  `--force`. **Destruktif; jangan dijalankan di produksi.**

## Test dan kualitas

```bash
php artisan test
vendor/bin/pint --test
composer audit
npm audit
npm run build
```

Hasil verifikasi terakhir: **244 passed (1182 assertions)**; Pint 148 file, build, dan
audit dependensi bersih. Lihat [`docs/07-testing-qa.md`](docs/07-testing-qa.md).

## Dokumentasi

- [Indeks dokumentasi](docs/README.md)
- [Overview](docs/01-overview.md)
- [Fitur & UC](docs/02-features.md)
- [Alur bisnis](docs/03-business-flows.md)
- [Arsitektur](docs/04-architecture.md)
- [Database](docs/05-database.md)
- [Keamanan & privasi](docs/06-security-privacy.md)
- [Testing & QA](docs/07-testing-qa.md)
- [Deployment](docs/08-deployment.md)
- [Operasional](docs/09-operations.md)
- [Pemetaan tim](docs/10-team-and-task-mapping.md)
- [Gap & residual risk](docs/11-known-gaps.md)
- [Release notes](docs/12-release-notes.md)
- [Rekomendasi pesan commit dan PR](reqs.txt)

Dokumen historis (Workflow, Pemetaan lama, referensi PDF/XLSX, mockup, prompt log lama)
ada di [`docs/archive/`](docs/archive/README.md).

## Keamanan dan privasi

- KTP/KTM dan selfie disimpan privat, hanya Admin dapat membuka.
- Halaman sensitif `no-store` + `noindex`; CSP nonce; security headers; rate limit.
- Cek resi publik menyamarkan nama pemohon; persetujuan pemrosesan data disimpan.
- Audit trail akses berkas/ekspor/aksi sensitif tersedia.
- **Belum** ada enkripsi at-rest KTP, retensi otomatis, MFA, captcha, atau pentest
  independen. Baca [docs/06-security-privacy.md](docs/06-security-privacy.md).

## Tim

| Anggota | Branch | Peran | Fitur |
| :--- | :--- | :--- | :--- |
| Atika | `devs/atika` | Kontributor | W5, W7 |
| Ratu | `devs/ratu` | Kontributor | W1, W2, W3 |
| Ibnu | `devs/ibnu` | Kontributor | W9, W10 |
| Dean | `devs/dean` | Kontributor | W6, W11 |
| Hideo Kojima | `devs/hideokojima` | Maintainer | W4, W8, W12, rilis |

## Catatan status

- W1–W11 memenuhi syarat minimum dengan catatan **W2/W11 memakai 2 peran berakun**
  (Admin + Pengawas; 3 akun = 2 Admin + 1 Pengawas). Dasar: arahan dosen yang tercatat
  di prompt log, sementara checklist resmi masih menulis 3 peran.
- W12 selesai melalui README dan dokumentasi final ini.
- Integrasi rilis selesai lewat PR #22 (`devs/hideokojima → dev`) dan PR #23
  (`dev → main`); instance produksi live di <https://fasilkom-lostfound.my.id>.
  Data demo/uji di instance produksi sudah dibersihkan, akun Admin/Pengawas tetap.
  Code freeze aktif; perubahan berikutnya harus lewat PR.
