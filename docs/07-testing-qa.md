# 07: Testing dan QA

## Perintah verifikasi utama

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build

php artisan test
vendor/bin/pint --test
composer audit
npm audit
```

Suite pengujian memakai SQLite in-memory sesuai `phpunit.xml` (`DB_CONNECTION=sqlite`,
`DB_DATABASE=:memory:`, `APP_LOCALE=id`) sehingga tidak menyentuh database lokal.

## Hasil verifikasi terakhir

- `php artisan test`: **279 passed (1531 assertions)**.
- `vendor/bin/pint --test`: **PASS**.
- `npm run build`: **PASS**, menghasilkan aset Vite dan manifest font self-hosted
  (`public/build/fonts-manifest.json` untuk IBM Plex Sans dan IBM Plex Mono).
- Cache framework (`config:cache`, `route:cache`, `view:cache`, `optimize:clear`): **PASS**.
- `npm audit`: 0 vulnerability.
- `composer audit`: melaporkan advisory tingkat rendah/menengah pada beberapa paket
  lockfile (`guzzlehttp/guzzle`, `laravel/framework`, `league/commonmark`, `nesbot/carbon`)
  yang dipantau melalui Dependabot.

## Cakupan test per area

| Area | Suite test |
| :--- | :--- |
| Autentikasi dan akses | `LoginTest`, `PasswordUpdateTest`, `AccessControlTest`, `EnsureUserIsActiveTest`, `CreateAdminCommandTest` |
| Master data Admin | `KategoriManagementTest`, `BarangManagementTest`, `BarangDeleteGuardTest` |
| Kelola pengguna | `UserManagementTest` |
| Pengajuan publik | `PengajuanTest`, `DetailPermintaanTest`, `KodePermintaanGeneratorTest` |
| Daftar permintaan Admin | `PermintaanIndexTest` |
| Status dan pemusnahan | `StatusPermintaanTest`, `StatusTransitionTest`, `PemusnahanTest`, `UmurBarangTest` |
| Riwayat dan dashboard | `RiwayatPengambilanTest`, `DashboardSummaryTest` |
| Laporan | `LaporanTest` (PDF, Excel, nama barang, sanitasi formula) |
| Data contoh | `DataContohSeederTest` (60 berkas demo privat, viewer, dashboard, pemusnahan, riwayat) |
| Keamanan dan konfigurasi | `SecurityHeadersTest`, `BerkasPermintaanTest`, `AuditLogTest`, `RateLimitIsolationTest`, `TrustedHostPatternTest` |
| UI, tema, lokalisasi, panduan | `BerandaTest`, `CekStatusTest`, `ThemeTest`, `BrandingTest`, `FooterIdentitasTest`, `LocalizationTest`, `VisitorGuideTest`, `FaqTest` |
| Arsip data Admin | `ArsipDataTest` (ekspor ZIP, impor valid, penolakan ZIP rusak/traversal/bukan gambar, akses tamu dan Pengawas) |

## Verifikasi browser

Pemeriksaan lintas halaman pada tampilan desktop (1440 px) dan mobile (390 px) di server
lokal memastikan hal berikut berjalan tanpa galat console atau pelanggaran CSP:

- Ikon aplikasi (`icon.png`, `favicon.ico`, `apple-touch-icon.png`) merespons HTTP 200.
- Font terkomputasi memuat **IBM Plex Sans** (teks utama) dan **IBM Plex Mono** (kode resi,
  tanggal, NPM, nomor langkah) dari aset self-hosted.
- Tema **Warm Architectural Paper** (terang) dan **Deep Warm Charcoal** (gelap) mengikuti
  `prefers-color-scheme` dengan tombol primer gelap seragam charcoal, dan tombol ikon 34px
  mengganti mode `sistem -> terang -> gelap` dengan penyimpanan `localStorage` (`lf-theme`).
- Toggle bahasa `ID`/`EN` (`POST /locale`) memperbarui `<html lang>`, cookie `lf_locale`,
  paginasi kustom (`Menampilkan`/`Showing`), serta teks halaman publik, autentikasi, panel
  Admin, dan panel Pengawas.
- Dialog Panduan Pengunjung (`#visitor-guide-dialog`) terbuka dari tombol `Panduan` / `Guide`
  di header dan formulir klaim, menampilkan 4 langkah beserta catatan perangkat pribadi
  non-incognito dan screenshot kode resi.
- Formulir pengajuan sejajar penuh dengan container halaman, menampilkan catatan
  pra-pengajuan kode resi, dan daftar "Sudah terambil" sejajar dalam
  grid tetap (4 kolom di desktop, 2 kolom bertingkat di mobile) tanpa horizontal overflow.
- Footer publik/auth tampil satu kali dengan kata lambang `UNSIKA` yang mengikuti warna tema,
  teks bertumpuk `Fasilkom` / `Universitas Singaperbangsa Karawang`,
  empat tautan ikon sosial resmi UNSIKA/Fasilkom, serta popover `Tim Pengembang` / `Development Team`
  (baris kohort `Angkatan 2024` / `Class of 2024`) tanpa
  terpotong di desktop maupun mobile; panel Admin dan Pengawas tidak memuat footer.
- Dialog konfirmasi `data-confirm` dan fitur salin kode resi berjalan dari `resources/js/app.js`
  dengan CSP nonce aktif.

## Verifikasi Docker dan konfigurasi produksi

- `docker compose --env-file .env.docker build` dan `up -d` berjalan dengan image PHP 8.4
  + Apache (user `www-data`, port internal 8080) dan MySQL 8.4.
- Entrypoint memvalidasi `APP_KEY`, menjalankan package discovery, `storage:link`, cache
  Laravel, serta migrasi hanya bila `RUN_MIGRATIONS=true`.
- Healthcheck memeriksa endpoint `/up` dengan header `HEALTHCHECK_HOST`.
- Dengan `APP_ENV=production`, `TRUSTED_HOSTS` aktif, dan `config:cache`, request dengan
  header `Host` tidak sah ditolak (HTTP 400), sedangkan host sah merespons HTTP 200.
- Route `pengajuan.store` memakai dua bucket throttle terpisah (`5/menit` dan `20/hari`).
- CI menjalankan suite PHPUnit pada SQLite in-memory serta MySQL 8.4, ditambah build dan
  smoke test image Docker.

## Checklist verifikasi manual

### Publik

- [ ] Beranda menampilkan katalog barang `tersedia`, pencarian, filter kategori, dan paginasi.
- [ ] Daftar "Sudah terambil" dan riwayat browser (`localStorage` `lf_riwayat`) tampil rapi
      beserta petunjuk perangkat pribadi non-incognito dan screenshot kode resi.
- [ ] Dialog Panduan Pengunjung terbuka dari header dan formulir klaim, lalu dapat ditutup
      lewat tombol tutup, tombol Escape, atau klik backdrop.
- [ ] Detail barang `terambil` menampilkan status sudah diambil tanpa tombol ajukan.
- [ ] Form pengajuan memvalidasi berkas KTP/selfie (tipe, ukuran, dimensi) dan checkbox persetujuan.
- [ ] Halaman berhasil menampilkan kode resi, tombol salin, dan petunjuk simpan resi.
- [ ] Cek status menerima kode resi huruf kecil/spasi dan menyamarkan nama pemohon.
- [ ] Toggle bahasa `ID`/`EN` dan tombol tema 34px berfungsi di semua halaman publik dan auth.
- [ ] Footer UNSIKA dan popover Tim Pengembang tampil satu kali di halaman publik/auth dan
      tidak muncul di panel Admin/Pengawas.
- [ ] Halaman galat `403`, `404`, `419`, `429`, `500`, dan `503` memakai layout aplikasi.

### Admin

- [ ] Login email/username berfungsi; akun nonaktif ditolak.
- [ ] Dashboard menampilkan angka nyata.
- [ ] CRUD kategori dan barang berfungsi (foto wajib saat tambah, nama penemu opsional,
      filter lokasi penemuan, penolakan hapus barang terkait).
- [ ] Daftar permintaan mendukung pencarian, filter status/tanggal, dan paginasi.
- [ ] Viewer KTP/selfie hanya dapat dibuka Admin; tamu diarahkan ke login dan Pengawas 403.
- [ ] Aksi setujui, tolak (wajib alasan), dan tandai diambil memperbarui status serta riwayat.
- [ ] Pemantauan umur barang >3 tahun dapat mengajukan pemusnahan.
- [ ] Aksi sensitif tercatat di `audit_logs`.

### Pengawas

- [ ] Dashboard dan daftar kandidat pemusnahan tampil akurat.
- [ ] Persetujuan dan penolakan usulan pemusnahan (dengan alasan) memperbarui status barang.
- [ ] Riwayat pengambilan dapat ditelusuri.
- [ ] Laporan periode dan ekspor PDF/Excel memuat nama barang sesuai bahasa aktif dan
      tercatat di `audit_logs`.

## Yang belum diuji otomatis

- Race condition dengan dua proses konkuren nyata di MySQL.
- Pengujian eksplisit penolakan CSRF (HTTP 419).
- Audit aksesibilitas formal (screen reader, navigasi keyboard menyeluruh).
- Uji lintas browser penuh (Firefox, Safari, perangkat seluler fisik).
- Pemindaian malware, pembersihan EXIF, dan re-encode gambar unggahan.
- Retensi dan penghapusan otomatis PII.
- Uji beban (load test) dan uji penetrasi (DAST/pentest).
