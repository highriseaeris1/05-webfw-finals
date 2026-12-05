# Dokumentasi Proyek Lost and Found Fasilkom UNSIKA

Status dokumen: **Final Release, revisi 5 Desember 2026** — live di
https://fasilkom-lostfound.my.id (deployment 30 November 2026; code freeze).

Dokumentasi ini adalah acuan aktif untuk kondisi kode saat ini. Seluruh dokumen lama
(`Workflow.md`, `Pemetaan-Anggota.md`, referensi PDF/XLSX, dan mockup) telah dipindahkan
ke [`docs/archive/`](./archive/) dan tetap dilacak Git. Arsip tersebut adalah snapshot
historis; jangan memakai status di dalamnya sebagai status rilis terbaru. Prompt log
tidak diarsipkan; semuanya berada di [`docs/prompt-logs/`](./prompt-logs/).

## Peta dokumentasi

| Dokumen | Isi |
| :--- | :--- |
| [01-overview.md](./01-overview.md) | Latar belakang, masalah, tujuan, aktor, ruang lingkup, dan status rilis |
| [02-features.md](./02-features.md) | Fitur W1–W12, pemetaan UC-01–UC-20, halaman, dan bukti implementasi |
| [03-business-flows.md](./03-business-flows.md) | Alur pengajuan, verifikasi, status, pengambilan, pemusnahan, dan laporan |
| [04-architecture.md](./04-architecture.md) | Stack, struktur direktori, request lifecycle, service, model, dan keputusan desain |
| [05-database.md](./05-database.md) | Skema tabel, relasi, enum, migration, seeder, dan aturan integritas |
| [06-security-privacy.md](./06-security-privacy.md) | Kontrol keamanan, privasi data, audit trail, dan residual risk |
| [07-testing-qa.md](./07-testing-qa.md) | Cara test, cakupan test, QA browser, QA Docker, dan checklist manual |
| [08-deployment.md](./08-deployment.md) | Quick start, SQLite/MySQL helper, Docker, Apache/Nginx, dan release checklist |
| [09-operations.md](./09-operations.md) | Runbook operasional: seed/clear, backup, log, retensi, dan insiden |
| [10-team-and-task-mapping.md](./10-team-and-task-mapping.md) | Pemetaan lima anggota, branch, W1–W12, UC, bukti commit, dan riwayat PR |
| [11-known-gaps.md](./11-known-gaps.md) | Gap dan risiko yang belum ditutup, ditulis jujur tanpa klaim berlebihan |
| [12-release-notes.md](./12-release-notes.md) | Ringkasan perubahan rilis, status deployment produksi, hasil verifikasi, dan integrasi PR #22/#23 |
| [MIGRATION.md](./MIGRATION.md) | Catatan migrasi repositori dan insiden privasi |
| [prompt-logs/](./prompt-logs/) | Prompt log verbatim seluruh sesi (historis dan rilis) |
| [qa/](./qa/) | Bukti screenshot QA browser |

## Bukti verifikasi terakhir

- `php artisan test`: **242 passed (1173 assertions)** pada suite lokal SQLite in-memory;
  CI juga menjalankan suite yang sama pada MySQL 8.4.
- `vendor/bin/pint --test`: **PASS** (148 file, cache framework dikecualikan).
- `npm run build`: sukses.
- `composer audit`: tidak ada advisory; `npm audit`: 0 vulnerability.
- Docker: image berhasil dibangun, container berjalan sebagai `www-data`, stack
  `app` + MySQL 8.4 berjalan, halaman publik/login merespons HTTP 200, dan seed MySQL
  menghasilkan 3 user, 40 barang, serta 30 permintaan.
- QA browser: favicon/ikon, dark mode otomatis + toggle, CSP nonce, dan dialog konfirmasi
  aksi diverifikasi dengan `agent-browser` 0.27.0.

## Batas klaim

Proyek ini adalah **Final Release untuk demonstrasi akademik**, bukan layanan produksi
yang sudah diaudit pihak ketiga. Integrasi rilis sudah selesai lewat PR #22
(`devs/hideokojima → dev`) dan PR #23 (`dev → main`); instance produksi live di
https://fasilkom-lostfound.my.id. Lihat [11-known-gaps.md](./11-known-gaps.md) untuk
residual risk dan [12-release-notes.md](./12-release-notes.md) untuk status deployment.

## Arsip

- [docs/archive/README.md](./archive/README.md) — penjelasan arsip dan peta path lama.
- [docs/archive/Pemetaan-Anggota.md](./archive/Pemetaan-Anggota.md) — pemetaan historis.
- [docs/archive/Workflow.md](./archive/Workflow.md) — workflow tim sebelum rilis.
- [docs/archive/references/](./archive/references/) — PDF/XLSX/mockup sumber.
