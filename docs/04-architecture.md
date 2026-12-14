# 04: Arsitektur Aplikasi

## Stack

| Lapisan | Teknologi |
| :--- | :--- |
| Bahasa dan framework | PHP **8.4.1+** (disyaratkan dependensi Symfony 8.x di `composer.lock`), Laravel 13 |
| Database | MySQL 8.4 / MariaDB (produksi dan Docker), SQLite (lokal dan pengujian) |
| Frontend | Blade, Tailwind CSS 4, Vite 8 dengan self-hosted `@fonts` (IBM Plex Sans, IBM Plex Mono) |
| Lokalisasi | Kamus Laravel `lang/id/` dan `lang/en/`, middleware `SetLocale`, `POST /locale` |
| Autentikasi | Session guard Laravel, middleware `active` dan `role` |
| PDF dan Excel | `dompdf/dompdf` dan `maatwebsite/excel` |
| Pengujian | PHPUnit 12 (Feature dan Unit tests) |
| Deployment | Nginx/PHP-FPM atau Docker (PHP 8.4 + Apache + MySQL 8.4) |

## Struktur direktori inti

```text
app/
  Console/Commands/      CreateAdminCommand (php artisan admin:create)
  Enums/                 StatusBarang, StatusPermintaan, StatusUsulanPemusnahan, UserRole
  Exceptions/            TransisiStatusTidakSahException, PemusnahanTidakSahException
  Exports/               LaporanPermintaanExport (Excel + sanitasi formula)
  Http/
    Controllers/         Beranda, Pengajuan, CekStatus, Dashboard, Locale, Riwayat,
                         Auth/*, Admin/*, Pengawas/*
    Middleware/          SetLocale, EnsureUserHasRole, EnsureUserIsActive,
                         ContentSecurityPolicy, SecurityHeaders, AuditSensitiveAccess
    Requests/            Form Request publik, auth, admin, pengawas
  Models/                Barang, DetailPermintaan, Kategori, Permintaan,
                         RiwayatPengambilan, UsulanPemusnahan, User, AuditLog
  Services/              PengajuanService, StatusPermintaanService, PemusnahanService,
                         KodePermintaanGenerator, BerkasPengajuanService,
                         DashboardSummaryService, LaporanPermintaanService, AuditLogger
  Providers/             AppServiceProvider (HTTPS URL, trusted hosts, audit auth, paginasi kustom)
database/
  migrations/            11 migration domain + 3 migration framework Laravel
  seeders/               User, Kategori, Barang, Permintaan, DemoBerkas
  factories/             Factory data uji
lang/
  id/                    ui.php, enums.php, messages.php, validation.php (default)
  en/                    ui.php, enums.php, messages.php, validation.php
public/
  images/                unsika-badge-dark.png, unsika-badge-light.png, fasilkom-badge-dark.png, fasilkom-badge-light.png
resources/
  css/app.css            Token tema Warm Architectural Paper & Deep Warm Charcoal + komponen .lf-*
  js/app.js              Konfirmasi aksi, dialog, popover fallback, salin resi, localStorage lf_riwayat
  views/                 Layout publik/panel/app, partials, beranda, pengajuan, auth, admin, pengawas, errors
routes/web.php           Seluruh route web
docker/                  Apache vhost, php.ini, entrypoint
deploy/                  Contoh Nginx TLS dan unit systemd backup
scripts/                 Helper SQLite/MySQL lokal dan skrip backup
docs/                    Dokumentasi aktif (docs/archive berisi arsip historis)
```

## Request lifecycle

1. Request masuk ke `public/index.php` (document root wajib mengarah ke `public/`).
2. Middleware grup `web` menjalankan session, cookie, CSRF, lalu urutan tambahan pada
   `bootstrap/app.php`: `SetLocale`, `AuthenticateSession`, `ContentSecurityPolicy`,
   `SecurityHeaders`, dan `AuditSensitiveAccess`.
3. Route middleware menerapkan `throttle`, `guest`, `auth`, `active`, serta
   `role:admin` atau `role:pengawas` sesuai grup.
4. Controller memvalidasi masukan lewat Form Request, memanggil Service untuk logika
   bisnis, lalu mengembalikan view atau redirect.
5. Service membungkus operasi tulis multi-tabel dalam `DB::transaction()` dan memakai
   `lockForUpdate()` pada data kritis.
6. `ContentSecurityPolicy` menerbitkan nonce per request untuk skrip inline dan aset Vite;
   `SecurityHeaders` menambahkan header pertahanan dan aturan `no-store`/`noindex` pada
   halaman sensitif.
7. `AuditSensitiveAccess` mencatat aksi sensitif ke `audit_logs` tanpa menyertakan nama,
   NIK, email, atau isi berkas di `metadata`.

## Pembagian tanggung jawab

### Controller

Controller dipertahankan tipis: menerima request tervalidasi dari Form Request, memanggil
service terkait, dan mengembalikan respons. `LocaleController` menangani pergantian
bahasa `POST /locale` dengan validasi host referer agar aman dari open redirect.

### Service

| Service | Tanggung jawab |
| :--- | :--- |
| `PengajuanService` | Atomisitas klaim, cek permintaan aktif, simpan berkas, rollback bila gagal |
| `StatusPermintaanService` | Transisi status permintaan dan sinkronisasi status barang + riwayat |
| `PemusnahanService` | Pengajuan, persetujuan, dan penolakan pemusnahan + validasi umur >3 tahun |
| `KodePermintaanGenerator` | Penerbitan `LF-YYYYMMDD-NNNN` dan `REQ-NNNN` lewat tabel sequence + row lock |
| `BerkasPengajuanService` | Penyimpanan dan penghapusan berkas privat KTP/KTM serta selfie |
| `DashboardSummaryService` | Agregasi metrik dashboard Admin dan Pengawas |
| `LaporanPermintaanService` | Query laporan periode dengan eager loading relasi barang dan pemroses |
| `AuditLogger` | Pencatatan jejak akses dan aksi sensitif ke `audit_logs` |

### Model dan relasi

```text
User 1---* Permintaan (diproses_oleh)
Kategori 1---* Barang
Barang 1---* DetailPermintaan
Permintaan 1---* DetailPermintaan
Permintaan 1---* RiwayatPengambilan
Barang 1---* RiwayatPengambilan
Barang 1---* UsulanPemusnahan
User 1---* UsulanPemusnahan (diajukan_oleh, disetujui_oleh)
User 1---* AuditLog
```

## Otorisasi

- Proteksi tiga lapis untuk panel staf: `auth`, `active`, dan `role:<peran>`.
- `EnsureUserHasRole` membandingkan nilai mentah role sehingga nilai yang tidak dikenal
  tetap mendapat respons 403.
- `EnsureUserIsActive` segera memutus sesi akun yang dinonaktifkan.
- Route publik tidak memerlukan autentikasi; berkas identitas hanya dapat dibuka oleh Admin
  melalui `Admin\BerkasPermintaanController`.

## Frontend, tema, tipografi, dan lokalisasi

- **Layout:** `layouts/public` (halaman publik + dialog `#visitor-guide-dialog` + footer),
  `layouts/app` (halaman autentikasi dan galat + kontrol bahasa/tema + footer), dan
  `layouts/panel` (panel Admin/Pengawas dengan sidebar, tanpa footer).
- **Tema:** `resources/css/app.css` mendefinisikan token CSS semantik (`--surface-*`,
  `--border-*`, `--text-*`, `--accent*`, `--status-*`) untuk tema terang
  **Warm Architectural Paper** dan tema gelap **Deep Warm Charcoal**, dengan tombol primer
  tema gelap seragam charcoal. Preferensi tema mengikuti `prefers-color-scheme` dengan
  tombol ikon 34px tanpa bingkai (`partials/theme-toggle.blade.php`) bersiklus
  `sistem -> terang -> gelap` yang disimpan di `localStorage` (`lf-theme`). Skrip tema
  (`partials/theme-script.blade.php`) berjalan di `<head>` memakai nonce CSP untuk
  mencegah kedipan tema.
- **Tipografi dan paginasi:** `vite.config.js` memuat **IBM Plex Sans** (bobot 400, 500,
  600) dan **IBM Plex Mono** (bobot 400, 500) sebagai font self-hosted melalui directive
  `@fonts`. Seluruh halaman daftar memakai templat paginasi kustom terlokalisasi
  (`partials/pagination.blade.php`, ringkasan `Menampilkan`/`Showing`) yang didaftarkan
  melalui `Paginator::defaultView()` di `AppServiceProvider`.
- **Interaksi CSP-safe:** `resources/js/app.js` mengelola dialog konfirmasi `data-confirm`,
  modal `#visitor-guide-dialog` (`[data-dialog-open]`, `[data-dialog-close]`), fallback
  popover `#team-members-popover`, tombol salin `[data-copy-text]`, serta penyimpanan dan
  rendering riwayat resi `localStorage` (`lf_riwayat`, maksimal 10 kode).
- **Footer:** `partials/footer.blade.php` menampilkan lambang UNSIKA dan lambang Fasilkom
  adaptif terang/gelap (`public/images/unsika-badge-dark.png`,
  `public/images/unsika-badge-light.png`, `public/images/fasilkom-badge-dark.png`,
  `public/images/fasilkom-badge-light.png`) bersama teks bertumpuk
  `Fasilkom UNSIKA` / `Universitas Singaperbangsa Karawang`, empat tautan ikon sosial
  resmi UNSIKA dan Fasilkom, serta popover `Tim Pengembang` / `Development Team` dengan baris kohort
  `Angkatan 2024` / `Class of 2024`.
- **Lokalisasi:** `partials/locale-toggle.blade.php` mengirim `POST /locale` dengan token
  CSRF. `config/app.php` mengatur default `locale` dan `fallback_locale` ke `id` (dapat
  diubah via environment). Seluruh enum membaca terjemahan dari `lang/{id,en}/enums.php`.

## Penyimpanan berkas

- `storage/app/private/pengajuan/identitas` dan `selfie`: berkas KTP/KTM dan selfie, hanya
  dapat diakses oleh Admin lewat controller dengan header `Cache-Control: no-store`.
- `storage/app/public/barang`: foto barang untuk katalog publik, disajikan melalui symlink
  `public/storage` (`php artisan storage:link`).

## Keputusan arsitektur dan utang teknis

Keputusan inti:

1. Satu barang per formulir pengajuan, dengan tabel `detail_permintaan` tetap mendukung
   relasi satu-ke-banyak.
2. Generator kode resi memakai tabel sequence + `lockForUpdate()`.
3. Penghapusan barang bertransaksi diganti transisi status (`dimusnahkan`) untuk menjaga arsip.
4. Dua peran berakun (Admin dan Pengawas); Pengunjung tanpa akun.
5. Audit log disimpan di database untuk memantau akses PII dan ekspor laporan.

Utang teknis yang masih terbuka:

- Header CSP masih memakai `style-src 'self' 'unsafe-inline'` meskipun seluruh tampilan
  layar sudah bebas blok `<style>` dan atribut `style=` inline (hanya template cetak PDF
  DomPDF `pengawas/laporan/pdf.blade.php` yang memakai `<style>`).
- Pengajuan multi-barang belum tersedia di antarmuka.
- Enkripsi at-rest dan retensi otomatis berkas KTP/selfie belum diimplementasikan.
