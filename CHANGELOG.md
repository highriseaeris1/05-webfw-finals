# Changelog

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
