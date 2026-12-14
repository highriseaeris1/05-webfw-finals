# Dokumentasi Proyek Lost and Found Fasilkom UNSIKA

Status dokumen: **Rilis Final (pembaruan 14 Desember 2026)**.

Dokumentasi di direktori ini menjadi acuan aktif untuk kondisi kode saat ini. Dokumen
historis tersimpan di [`docs/archive/`](./archive/) sebagai arsip read-only; jangan
menggunakan arsip sebagai status fitur terbaru.

## Peta dokumentasi

| Dokumen | Isi |
| :--- | :--- |
| [01-overview.md](./01-overview.md) | Latar belakang, masalah, tujuan, aktor, ruang lingkup, dan status rilis |
| [02-features.md](./02-features.md) | Fitur W1 sampai W12, pemetaan UC-01 sampai UC-20, halaman, dan bukti uji |
| [03-business-flows.md](./03-business-flows.md) | Alur pengajuan, verifikasi, status, pengambilan, pemusnahan, dan laporan |
| [04-architecture.md](./04-architecture.md) | Stack, struktur direktori, request lifecycle, service, model, frontend, dan lokalisasi |
| [05-database.md](./05-database.md) | Skema tabel, relasi, enum, migration, seeder, dan aturan integritas |
| [06-security-privacy.md](./06-security-privacy.md) | Kontrol keamanan, privasi data, audit trail, dan residual risk |
| [07-testing-qa.md](./07-testing-qa.md) | Cara menjalankan tes, cakupan tes, QA browser/Docker, dan checklist manual |
| [08-deployment.md](./08-deployment.md) | Prasyarat, quick start SQLite/MySQL, Docker, produksi non-Docker, dan troubleshooting |
| [09-operations.md](./09-operations.md) | Runbook operasional: database, backup/restore, log, retensi, dan penanganan insiden |
| [10-team-and-task-mapping.md](./10-team-and-task-mapping.md) | Daftar lima anggota tim, branch, pembagian W1 sampai W12, dan pemetaan UC |
| [11-known-gaps.md](./11-known-gaps.md) | Gap fungsional, keamanan, dan operasional yang belum ditutup |
| [12-release-notes.md](./12-release-notes.md) | Ringkasan perubahan rilis, hasil verifikasi, dan catatan upgrade |
| [MIGRATION.md](./MIGRATION.md) | Catatan migrasi repositori |

## Ringkasan verifikasi terakhir

- `php artisan test`: **276 passed (1527 assertions)** pada suite lokal SQLite in-memory;
  CI juga menjalankan suite pada MySQL 8.4.
- `vendor/bin/pint --test`: **PASS**.
- `npm run build`: sukses, menghasilkan aset CSS/JS serta font self-hosted IBM Plex Sans
  dan IBM Plex Mono.
- `npm audit`: 0 vulnerability (`composer audit` melaporkan advisory dependensi tingkat
  rendah/menengah di lockfile yang dipantau lewat Dependabot).
- Docker: image PHP 8.4 + Apache (user `www-data`, port internal 8080) dan MySQL 8.4
  berjalan sehat pada endpoint `/up`; seed menghasilkan 3 user, 40 barang, dan 30 permintaan.
- Pemeriksaan browser: tema terang/gelap, toggle bahasa ID/EN, dialog Panduan Pengunjung,
  footer UNSIKA + popover Tim Pengembang, CSP nonce, dan tata letak desktop/mobile
  diverifikasi tanpa error console.

## Batas klaim

Proyek ini adalah **rilis final untuk kebutuhan akademik dan demonstrasi**, bukan layanan
yang telah melalui audit keamanan pihak ketiga. Lihat [11-known-gaps.md](./11-known-gaps.md)
untuk daftar residual risk yang terbuka.

## Arsip historis

- [docs/archive/README.md](./archive/README.md): panduan isi arsip.
- [docs/archive/Pemetaan-Anggota.md](./archive/Pemetaan-Anggota.md): pemetaan tugas awal.
- [docs/archive/Workflow.md](./archive/Workflow.md): catatan workflow awal.
- [docs/archive/references/](./archive/references/): dokumen referensi spesifikasi awal.
