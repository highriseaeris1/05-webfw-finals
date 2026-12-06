# 04 — Arsitektur Aplikasi

## Stack

| Lapisan | Teknologi |
| :--- | :--- |
| Bahasa/backend | PHP **8.4.1+** (dipaksa oleh Symfony 8.1/8.2 di `composer.lock`), Laravel 13 |
| Database | MariaDB 11.8 (instance produksi saat ini), MySQL 8.4 (Docker), atau SQLite (lokal/test) |
| Tampilan | Blade + Tailwind CSS 4 + Vite 8 |
| Autentikasi | Session guard bawaan Laravel, middleware peran/aktif |
| PDF | `dompdf/dompdf` |
| Excel | `maatwebsite/excel` |
| Testing | PHPUnit 12 + Laravel Feature/Unit tests |
| Deployment | Produksi saat ini: Nginx + PHP-FPM 8.4 + MariaDB di VPS, Cloudflare di depan; alternatif Docker (PHP 8.4 + Apache + MySQL 8.4) |

## Struktur direktori inti

```text
app/
  Enums/                 StatusBarang, StatusPermintaan, StatusUsulanPemusnahan, UserRole
  Exceptions/            TransisiStatusTidakSahException, PemusnahanTidakSahException
  Exports/               LaporanPermintaanExport (Excel + sanitasi formula)
  Http/
    Controllers/         publik, auth, Admin/*, Pengawas/*
    Middleware/          EnsureUserHasRole, EnsureUserIsActive, SecurityHeaders,
                         ContentSecurityPolicy, AuditSensitiveAccess
    Requests/            validasi form publik, auth, admin, pengawas
  Models/                Barang, DetailPermintaan, Kategori, Permintaan,
                         RiwayatPengambilan, UsulanPemusnahan, User, AuditLog
  Services/              PengajuanService, StatusPermintaanService, PemusnahanService,
                         KodePermintaanGenerator, BerkasPengajuanService,
                         DashboardSummaryService, LaporanPermintaanService, AuditLogger
  Providers/             AppServiceProvider (HTTPS URL, trusted hosts, audit auth)
database/
  migrations/            11 migration domain + tabel framework Laravel
  seeders/               User, Kategori, Barang, Permintaan, DemoBerkas
  factories/             factory data uji
resources/
  css/app.css            Tailwind + override dark mode
  js/app.js              konfirmasi aksi terpusat
  views/                 layout publik/panel/auth, halaman per fitur
routes/web.php           seluruh route web
docker/                  Apache vhost, php.ini, entrypoint
deploy/                  contoh Nginx TLS
scripts/local/           helper SQLite/MySQL Linux
docs/                    dokumentasi aktif; docs/archive = snapshot lama
```

## Request lifecycle

1. Request masuk ke `public/index.php` (document root harus `public/`).
2. Middleware grup `web`: session, CSRF, cookie, `AuthenticateSession`,
   `ContentSecurityPolicy`, `SecurityHeaders`, `AuditSensitiveAccess`.
3. Route middleware: `auth`, `active`, `role:admin|pengawas` sesuai grup.
4. Controller memvalidasi input melalui Form Request, memanggil service untuk logika
   transaksi, lalu mengembalikan view/redirect/response.
5. Service membungkus operasi multi-tabel dalam `DB::transaction()` dan memakai
   `lockForUpdate()` pada data kritis.
6. `SecurityHeaders` menambahkan header keamanan; `ContentSecurityPolicy` menambahkan
   nonce ke script inline dan aset Vite.
7. `AuditSensitiveAccess` menulis `audit_logs` untuk aksi/akses sensitif; metadata tidak
   memuat nama/NIK/email/isi berkas (IP/UA tetap dicatat untuk audit).

## Pembagian tanggung jawab

### Controller

Controller dibuat tipis: validasi di Form Request, logika bisnis di service, dan
respons/view. Contoh: `PengajuanController`, `PermintaanStatusController`,
`Pengawas\LaporanController`.

### Service

- `PengajuanService` — atomisitas pengajuan, cek barang aktif, simpan berkas, rollback.
- `StatusPermintaanService` — transisi status permintaan/barang + riwayat.
- `PemusnahanService` — usulan/approval/rejection pemusnahan + validasi umur.
- `KodePermintaanGenerator` — kode resi/nomor dengan sequence + lock.
- `BerkasPengajuanService` — simpan/hapus berkas privat.
- `DashboardSummaryService` — agregasi dashboard.
- `LaporanPermintaanService` — query laporan + eager loading.
- `AuditLogger` — jejak aksi sensitif; metadata tanpa nama/NIK/email/isi berkas
  (IP/UA disimpan untuk audit).

### Model dan relasi

```text
User 1───* Permintaan (diproses_oleh)
Kategori 1───* Barang
Barang 1───* DetailPermintaan
Permintaan 1───* DetailPermintaan
Permintaan 1───* RiwayatPengambilan
Barang 1───* RiwayatPengambilan
Barang 1───* UsulanPemusnahan
User 1───* UsulanPemusnahan (diajukan_oleh / disetujui_oleh)
User 1───* AuditLog
```

## Otorisasi

- Tiga lapis: `auth` + `active` + `role:<peran>`.
- `EnsureUserHasRole` membandingkan nilai mentah role sehingga role tak dikenal tetap 403.
- `EnsureUserIsActive` memutus sesi akun yang dinonaktifkan.
- Semua route admin/pengawas berada dalam grup middleware; route publik tidak memakai auth.
- Berkas identitas hanya bisa dibuka Admin melalui controller terautentikasi.

## Frontend dan tema

- Layout bersama: `layouts/public`, `layouts/panel`, `layouts/app`.
- Footer identitas kelompok: `partials/footer.blade.php` (`Lost & Found` + 4 anggota/NPM),
  hanya di-include oleh `layouts/public` dan `layouts/app`; `layouts/panel`
  (admin/pengawas) sengaja tanpa footer. Jangan include ulang di view halaman.
- `public-header`, `sidebar`, dan komponen badge dipakai ulang.
- Dark mode otomatis mengikuti `prefers-color-scheme`; toggle manual tiga status
  (`sistem → terang → gelap`) disimpan di `localStorage` (`lf-theme`).
- Skrip tema diletakkan di `<head>` dengan nonce CSP agar tidak ada flash tema.
- `resources/js/app.js` menangani konfirmasi `data-confirm` tanpa inline `onsubmit`.

## Penyimpanan berkas

- `storage/app/private/pengajuan/identitas|selfie` — KTP/selfie, hanya Admin.
- `storage/app/public/barang` — foto barang yang tampil di katalog.
- `php artisan storage:link` membuat `public/storage`.
- Berkas privat disajikan melalui controller dengan `Cache-Control: no-store`.

## Keputusan arsitektur penting

1. **Satu barang per pengajuan** mengikuti mockup final. Struktur detail tetap one-to-many.
2. **Kode resi sequence** memakai tabel khusus + `lockForUpdate`, bukan `max()` saja.
3. **Hapus data transaksi diganti status** (`dimusnahkan`) agar arsip utuh.
4. **Dua peran berakun** (Admin/Pengawas), Pengunjung tanpa akun.
5. **CSP nonce** untuk script; `style-src 'unsafe-inline'` masih dipertahankan karena
   banyak style inline lama. Ini utang teknis yang dicatat.
6. **Audit log** disimpan di database, bukan hanya file log, untuk akses PII/ekspor.

## Utang teknis yang diketahui

Status integrasi: **selesai** lewat PR #22 (`devs/hideokojima → dev`) dan PR #23
(`dev → main`); instance produksi live di https://fasilkom-lostfound.my.id; code freeze
aktif.

- `style-src 'unsafe-inline'` pada CSP.
- Pengajuan multi-barang belum ada di UI.
- Beberapa view publik masih memakai blok `<style>` inline.
- Detail deployment dan status rilis ada di `docs/12-release-notes.md`.
- Retensi/enkripsi at-rest KTP/selfie belum diotomatiskan.
