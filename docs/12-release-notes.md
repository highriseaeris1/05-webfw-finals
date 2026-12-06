# 12 — Release Notes

## Rilis

- **Nama:** Lost and Found Fasilkom UNSIKA — Final Release.
- **Tanggal paket:** 5 Desember 2026 (revisi 6 Desember 2026: footer, mode gelap,
  audit dokumentasi); deployment produksi 30 November 2026.
- **Status:** **live** di https://fasilkom-lostfound.my.id.
- **Branch kerja:** `devs/hideokojima`.
- **Basis integrasi:** `dev` / `origin/dev` pada `7a6c561` (merge PR #21).
- **Integrasi:** PR #22 (`devs/hideokojima → dev`) dan PR #23 (`dev → main`) merged;
  `main` = `e7a4bc4` sebelum PR dokumentasi pasca-rilis. Code freeze aktif.

## Ringkasan

Rilis ini menyelesaikan paket aplikasi Lost and Found dari fitur inti sampai kesiapan
deployment: katalog publik, pengajuan klaim, verifikasi identitas, alur status,
riwayat, pemusnahan, laporan, dashboard, keamanan, tema, Docker, CI, dan dokumentasi.
Dokumentasi W12 selesai sebagai bagian Final Release; integrasi ke `dev`/`main`
selesai lewat PR #22 dan #23, lalu instance produksi di-deploy dan diverifikasi.

## Fitur utama

- Publik: katalog, pencarian/filter, detail, pengajuan tanpa login, upload KTP/selfie,
  cek resi, consent data.
- Admin: dashboard, kategori/barang, permintaan, viewer identitas, status, umur barang,
  riwayat, pengguna.
- Pengawas: dashboard, pemusnahan, riwayat, laporan PDF/Excel.
- Auth: login email/username, logout, ubah sandi, sesi aman, akun nonaktif ditolak.

## Perubahan penting

- Revisi modul barang: `nama_penemu` opsional, kolom `lokasi_penemuan` + filter
  lokasi/datalist khusus admin, foto wajib saat tambah dan wajib saat edit bila belum
  ada; `nama_penemu`/`lokasi_penemuan` tidak tampil ke pengunjung.
- Footer identitas kelompok (`Lost & Found` + 4 anggota/NPM) didesain ulang dan hanya
  tampil di halaman publik/auth; panel admin/pengawas tidak memuat footer. Dukungan mode
  gelap dipindahkan ke `resources/css/app.css` (`html.dark .footer-identitas`).
- W9: nama barang dari `detail_permintaan` masuk tabel, PDF, dan Excel.
- `DemoBerkasSeeder` menyediakan 60 file contoh privat tanpa biner di repo.
- Dark mode otomatis + toggle tiga status.
- Security: header, CSP nonce, no-store/noindex, sanitasi formula Excel, validasi
  resi/gambar, guard hapus/pemusnahan, audit log, rate limit.
- Branding: favicon/icon dari `icon.png`, brand mark di publik/panel/auth.
- Tooling: helper SQLite/MySQL Linux, Docker PHP 8.4 + MySQL 8.4, CI GitHub Actions
  (SQLite + MySQL + build image), Dependabot, contoh Nginx TLS.
- Produksi: container non-root port 8080, proxy tepercaya default, cookie secure default,
  log harian, migrasi terpisah dari start, backup script + systemd timer, error pages
  404/419/429/500/503.
- Privasi: nama di cek resi disamarkan, alasan admin tidak ditampilkan publik,
  persetujuan pemrosesan identitas disimpan, audit akses/ekspor tidak memuat
  nama/NIK/email/isi berkas (IP/UA tersimpan untuk audit).
- Dependensi: patch Symfony, `composer audit` dan `npm audit` bersih.

## Deployment produksi (30 November 2026)

- URL: https://fasilkom-lostfound.my.id (Cloudflare proxied).
- Stack: Nginx + PHP 8.4-FPM + MariaDB 11.8 di VPS; Cloudflare SSL strict, HSTS,
  Bot Fight Mode, managed WAF, dan blokir crawler AI.
- TLS: Let's Encrypt (apex + www) dengan auto-renew.
- Operasional: UFW hanya Cloudflare untuk 80/443, fail2ban, SSH key-only, backup harian
  terenkripsi, health check `/up`.
- Data demo/uji di instance produksi dibersihkan; akun Admin/Pengawas tetap.
- Detail kredensial dan tutorial ada di log deployment privat (tidak di repo).

## Verifikasi

- `php artisan test`: **244 passed (1182 assertions)**.
- Pint: **PASS (148 file)**.
- CI GitHub Actions: hijau pada PR #22 dan PR #23.
- `npm run build`: sukses.
- CI: suite SQLite, suite MySQL 8.4, dan build image Docker.
- Docker build + stack MySQL: sukses; container non-root port 8080; publik/login
  HTTP 200; seed 3 user, 40 barang, 30 permintaan.
- QA browser: ikon/favicon, dark mode, CSP, dan konfirmasi aksi; screenshot di
  [`docs/qa/`](./qa/).
- `composer audit`/`npm audit`: bersih.

## Catatan upgrade

- PHP minimum sekarang **8.4.1+**.
- Migration baru: `consent_at`, `audit_logs`, dan
  `2026_12_04_000001_add_lokasi_penemuan_and_make_nama_penemu_nullable_to_barang_table`.
- `barang.nama_penemu` sekarang nullable; `barang.lokasi_penemuan` ditambahkan.
- Seeder demo (semua seeder demo) dilewati dengan warning saat `APP_ENV=production`.
- Admin pertama produksi dibuat dengan `php artisan admin:create`; opsi `--password`
  ditolak di produksi, gunakan prompt.
- `laravel/tinker` sekarang dev-only.
- Docker: image berjalan sebagai `www-data`, port internal 8080 (host tetap 8000),
  `RUN_MIGRATIONS=false` untuk produksi; jalankan migrasi sebagai langkah rilis terpisah.
- Template produksi: `TRUSTED_PROXIES` default (Docker `172.16.0.0/12`, non-Docker
  `127.0.0.1`), cookie secure default, `LOG_STACK=daily`, `QUEUE_CONNECTION=sync`.
- Backup: `scripts/backup/backup.sh` + contoh systemd timer; drill restore bulanan.
- `.env.docker` adalah file lokal; jangan commit. Profil produksi:
  salin `.env.docker.production.example` menjadi `.env.docker`, lalu isi rahasia.
- `RUN_SEEDER` default `false`; demo lokal boleh `true`.

## Langkah rilis (selesai)

1. Commit perubahan mengikuti grup di `reqs.txt` — selesai.
2. Push `devs/hideokojima` — selesai.
3. **PR #22**: `devs/hideokojima → dev` — merged, CI hijau.
4. Merge PR #22 ke `dev` — selesai (`957c02c`).
5. **PR #23**: `dev → main` — merged, CI hijau (`e7a4bc4`).
6. Deploy ke produksi dan verifikasi — selesai; code freeze aktif.

Perubahan pasca-rilis harus lewat PR baru.

## Known issues

Lihat [11-known-gaps.md](./11-known-gaps.md). Yang paling penting: bukti keputusan dua
peran, race condition MySQL, CSP style inline, retensi/enkripsi PII, MFA, captcha,
restore drill, dan pemantauan produksi berkelanjutan.
