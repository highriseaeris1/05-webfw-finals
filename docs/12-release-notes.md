# 12 — Release Notes

## Rilis

- **Nama:** Lost and Found Fasilkom UNSIKA — Final Release.
- **Tanggal paket:** 29 November 2026.
- **Branch kerja:** `devs/hideokojima`.
- **Basis integrasi:** `dev` / `origin/dev` pada `7a6c561` (merge PR #21).
- **Rencana integrasi:** PR 1 `devs/hideokojima → dev`, lalu PR 2 `dev → main`.
  Commit/merge/push dilakukan maintainer; agent tidak mengeksekusinya.

## Ringkasan

Rilis ini menyelesaikan paket aplikasi Lost and Found dari fitur inti sampai kesiapan
deployment: katalog publik, pengajuan klaim, verifikasi identitas, alur status,
riwayat, pemusnahan, laporan, dashboard, keamanan, tema, Docker, CI, dan dokumentasi.
Dokumentasi W12 selesai sebagai bagian Final Release; integrasi ke `dev`/`main`
dilakukan maintainer lewat PR 1 dan PR 2.

## Fitur utama

- Publik: katalog, pencarian/filter, detail, pengajuan tanpa login, upload KTP/selfie,
  cek resi, consent data.
- Admin: dashboard, kategori/barang, permintaan, viewer identitas, status, umur barang,
  riwayat, pengguna.
- Pengawas: dashboard, pemusnahan, riwayat, laporan PDF/Excel.
- Auth: login email/username, logout, ubah sandi, sesi aman, akun nonaktif ditolak.

## Perubahan penting pada siklus rilis

- W9: nama barang dari `detail_permintaan` masuk tabel, PDF, dan Excel.
- `DemoBerkasSeeder` menyediakan 60 file contoh privat tanpa biner di repo.
- Dark mode otomatis + toggle tiga status.
- Security: header, CSP nonce, no-store/noindex, sanitasi formula Excel, validasi
  resi/gambar, guard hapus/pemusnahan, audit log, rate limit.
- Branding: favicon/icon dari `icon.png`, brand mark di publik/panel/auth.
- Tooling: helper SQLite/MySQL Linux, Docker PHP 8.4 + MySQL 8.4, CI GitHub Actions,
  Dependabot, contoh Nginx TLS.
- Privasi: nama di cek resi disamarkan, alasan admin tidak ditampilkan publik,
  persetujuan pemrosesan identitas disimpan, audit akses/ekspor tidak memuat
  nama/NIK/email/isi berkas (IP/UA tersimpan untuk audit).
- Dependensi: patch Symfony, `composer audit` dan `npm audit` bersih.

## Verifikasi

- `php artisan test`: **232 passed (1109 assertions)**.
- Pint: PASS.
- `npm run build`: sukses.
- Docker build + stack MySQL: sukses; publik/login HTTP 200; seed 3 user, 40 barang,
  30 permintaan.
- QA browser: ikon/favicon, dark mode, CSP, dan konfirmasi aksi; screenshot di
  [`docs/qa/`](./qa/).
- `composer audit`/`npm audit`: bersih.

## Catatan upgrade

- PHP minimum sekarang **8.4.1+**.
- Migration baru: `consent_at`, `audit_logs`.
- Seeder demo dilewati dengan warning saat `APP_ENV=production` (exit 0, bukan error).
- Admin pertama produksi dibuat dengan `php artisan admin:create`.
- `laravel/tinker` sekarang dev-only.
- `.env.docker` adalah file lokal; jangan commit. Profil produksi:
  salin `.env.docker.production.example` menjadi `.env.docker` (compose membaca nama
  file itu), lalu isi rahasia.
- `RUN_SEEDER` default `false`; demo lokal boleh `true`.

## Langkah rilis (PR 1 dan PR 2)

1. Commit perubahan mengikuti grup di `reqs.txt`.
2. Push `devs/hideokojima`.
3. Buka **PR 1**: `devs/hideokojima → dev`; tunggu CI hijau dan review.
4. Merge PR 1 ke `dev`; verifikasi ulang `dev`.
5. Buka **PR 2**: `dev → main`; merge setelah PR 1 terverifikasi.
6. Tag rilis dan lampirkan `docs/12-release-notes.md`.

Perintah di atas hanya panduan maintainer. Agent tidak menjalankan commit, merge,
atau push.

## Known issues

Lihat [11-known-gaps.md](./11-known-gaps.md). Yang paling penting: bukti keputusan dua
peran, verifikasi MySQL penuh/race, CSP style inline, retensi/enkripsi PII, MFA,
captcha, dan eksekusi PR 2.
