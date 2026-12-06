# Changelog

## [Unreleased] — 2026-12-06

### Changed

- Footer identitas kelompok didesain ulang (dua kolom + kartu anggota) dan hanya dimuat
  di halaman publik/auth; panel admin/pengawas tidak lagi menampilkan footer.

### Fixed

- Footer identitas kini mengikuti tema terang/gelap. Warna dipindah dari inline style ke
  `resources/css/app.css` dengan aturan `html.dark .footer-identitas`.

## [Final Release] — 2026-12-05

### Added

- Katalog publik, pengajuan pengambilan, cek resi, dark mode otomatis + toggle.
- Dashboard Admin/Pengawas, laporan PDF/Excel, riwayat, pemusnahan, umur barang.
- Viewer identitas privat dan upload foto barang.
- Footer identitas kelompok (`Lost & Found` + 4 anggota/NPM) di semua layout
  publik/panel/auth, tampil tepat satu kali per halaman.
- Kolom `barang.lokasi_penemuan` + filter lokasi (datalist) khusus admin.
- Halaman error 404/419/429/500/503 dengan layout aplikasi.
- Script backup database + storage (`scripts/backup/backup.sh`), contoh systemd timer,
  dan CI MySQL 8.4 + smoke test image Docker.
- `DemoBerkasSeeder` 60 file contoh; data seed deterministik.
- Audit log akses/aksi sensitif; consent pemrosesan data; nama cek resi disamarkan.
- CSP nonce, security headers, rate limit, sanitasi formula Excel.
- Docker PHP 8.4 + Apache + MySQL 8.4, CI GitHub Actions, Dependabot, contoh Nginx TLS.
- Helper database SQLite/MySQL untuk Linux.
- Dokumentasi lengkap di `docs/`; dokumentasi lama diarsipkan di `docs/archive/`.

### Changed

- PHP minimum menjadi 8.4.1 (selaras Symfony 8).
- `barang.nama_penemu` menjadi **opsional** (nullable); foto barang **wajib** saat tambah
  dan wajib saat edit hanya bila barang belum punya foto.
- `lokasi_penemuan` wajib saat tambah, opsional saat edit, dan tidak tampil ke pengunjung.
- `laravel/tinker` pindah ke `require-dev`.
- Seeder demo dilewati di production pada setiap seeder demo, bukan hanya `DatabaseSeeder`.
- Docker berjalan sebagai `www-data`, port internal 8080, healthcheck image, cap-drop,
  log rotation, dan `RUN_MIGRATIONS` terpisah dari start produksi.
- Template produksi memakai `TRUSTED_PROXIES` default, cookie secure default, dan
  `LOG_STACK=daily`; `QUEUE_CONNECTION=sync` sampai ada worker.
- Tema, favicon/icon, dan brand mark diseragamkan.
- Timezone default `Asia/Jakarta`.

### Fixed

- Race condition kode resi/nomor permintaan.
- Guard hapus barang atas usulan pemusnahan.
- Validasi status/umur pengajuan pemusnahan.
- Format kode resi, cache berkas privat, formula injection Excel.
- Duplikasi viewer identitas lama dan view default Laravel dihapus.
- Footer ganda di beranda dihapus dan dikunci `FooterIdentitasTest`.
- Rollback migration barang aman (backfill NULL → NOT NULL → drop kolom terakhir).
- Constraint CHECK `barang.status` dipertahankan pada rebuild tabel SQLite.
- Filter admin yang tidak valid kembali ke daftar bersih dan menampilkan pesan.
- Foto yang hilang di disk mewajibkan unggah ulang saat edit.
- Seed Docker tanpa Faker.

### Verification

- 242 test lulus (1173 assertions), Pint 148 file, build, composer/npm audit bersih.
- CI menjalankan suite SQLite dan MySQL 8.4, plus build image Docker.
- Docker MySQL: 3 user, 40 barang, 30 permintaan; publik/login HTTP 200.
- Lihat [docs/12-release-notes.md](docs/12-release-notes.md).

## [Production Deployment] — 2026-11-30

### Added

- Instance produksi live di https://fasilkom-lostfound.my.id: Cloudflare SSL strict,
  HSTS, Bot Fight Mode, managed WAF, blokir crawler AI, dan backup harian terenkripsi.

### Changed

- PR #22 (`devs/hideokojima → dev`) dan PR #23 (`dev → main`) merged; code freeze.
- Data demo/uji di instance produksi dibersihkan; akun Admin/Pengawas tetap.
- Let's Encrypt auto-renew aktif; UFW hanya Cloudflare untuk 80/443.

### Verification

- `php artisan test` 232 passed (1109 assertions), CI hijau, health `/up` 200,
  login Admin/Pengawas, laporan PDF/Excel, viewer identitas, submit publik, renewal
  dry-run, dan backup decrypt.
