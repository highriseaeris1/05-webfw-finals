# Changelog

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

## [Final Release] — 2026-11-29

### Added

- Katalog publik, pengajuan pengambilan, cek resi, dark mode otomatis + toggle.
- Dashboard Admin/Pengawas, laporan PDF/Excel, riwayat, pemusnahan, umur barang.
- Viewer identitas privat dan upload foto barang.
- `DemoBerkasSeeder` 60 file contoh; data seed deterministik.
- Audit log akses/aksi sensitif; consent pemrosesan data; nama cek resi disamarkan.
- CSP nonce, security headers, rate limit, sanitasi formula Excel.
- Docker PHP 8.4 + Apache + MySQL 8.4, CI GitHub Actions, Dependabot, contoh Nginx TLS.
- Helper database SQLite/MySQL untuk Linux.
- Dokumentasi lengkap di `docs/`; dokumentasi lama diarsipkan di `docs/archive/`.

### Changed

- PHP minimum menjadi 8.4.1 (selaras Symfony 8).
- `laravel/tinker` pindah ke `require-dev`.
- Seeder demo dilewati di production (warning, exit 0).
- Tema, favicon/icon, dan brand mark diseragamkan.
- Timezone default `Asia/Jakarta`.

### Fixed

- Race condition kode resi/nomor permintaan.
- Guard hapus barang atas usulan pemusnahan.
- Validasi status/umur pengajuan pemusnahan.
- Format kode resi, cache berkas privat, formula injection Excel.
- Duplikasi viewer identitas lama dihapus.
- Seed Docker tanpa Faker.

### Verification

- 232 test lulus (1109 assertions), Pint, build, composer/npm audit bersih.
- Docker MySQL: 3 user, 40 barang, 30 permintaan; publik/login HTTP 200.
- Lihat [docs/12-release-notes.md](docs/12-release-notes.md).
