# 11 — Gap dan Residual Risk

Dokumen ini sengaja tidak menutupi kekurangan. Status "final release" berarti paket
aplikasi siap didemonstrasikan dan didokumentasikan, bukan berarti seluruh risiko
produksi sudah hilang.

Status dokumen: Final Release, revisi 6 Desember 2026.

## Gap fungsional/checklist

### 1. W2/W11: dua peran berakun vs checklist tiga peran

- **Kondisi:** implementasi memakai Admin + Pengawas (dua peran berakun) dan Pengunjung
  tanpa akun. Checklist resmi masih menulis Admin/Petugas/Pengguna; W11 mensyaratkan
  tiga akun “satu per peran”, sedangkan 3 akun saat ini = 2 Admin + 1 Pengawas.
- **Bukti keputusan:** arahan dosen tercatat di prompt log Ibnu Turn 8; tidak ada surat
  atau dokumen primer di repo.
- **Dampak:** dosen/penguji dapat mempertanyakan pemenuhan W2/W11 jika hanya membaca
  checklist.
- **Tindakan:** lampirkan bukti arahan saat presentasi atau minta dosen mengonfirmasi
  tertulis. Jangan mengubah kode menjadi tiga peran tanpa keputusan tim.

### 2. Pengajuan multi-barang

- Form final melayani satu barang per pengajuan, sesuai mockup final.
- Struktur `detail_permintaan` sudah one-to-many, tetapi UI multi-barang belum dibuat.
- Tidak dianggap gap desain final; catat sebagai fitur opsional.

### 3. Laporan hanya pada level header + nama barang

- Laporan sudah menampilkan nama barang dari `detail_permintaan`.
- Belum ada rincian kuantitas/atribut detail lain karena model `detail_permintaan`
  memang hanya berisi relasi barang.

## Gap historis

### Nomor PR historis tidak lengkap

- Merge commit yang terlihat hanya untuk PR #1, #3–#7, #10–#14, #17, #19–#21.
- PR #2, #8, #9, #15, #16, #18 tidak memiliki merge commit; riwayat integrasi tidak
  sepenuhnya linier.

## Gap keamanan/privasi

### 4. Enumerasi kode resi dan data publik

- Kode resi berurutan (`LF-YYYYMMDD-NNNN`) dan halaman cek resi menampilkan nama
  tersamar, status, dan nama barang; alasan admin sekarang tidak ditampilkan mentah.
- Throttle 10/menit + format regex + noindex membantu, tetapi bukan verifikasi identitas.
- Mitigasi lanjutan: token acak, verifikasi email/4 digit NIK, atau kurangi detail publik.

### 5. KTP/selfie belum dienkripsi at-rest

- Berkas disimpan privat dan hanya disajikan lewat controller Admin.
- Belum ada enkripsi tingkat aplikasi/volume atau backup terenkripsi otomatis.
- Wajib diatasi jika data nyata dipakai, bukan data demo.

### 6. Retensi PII belum otomatis

- Belum ada scheduler pembersihan KTP/selfie atau kebijakan retensi resmi.
- Backup volume `app_storage` berisi KTP dan harus diperlakukan sebagai data sensitif.

### 7. Audit log belum immutable

- `audit_logs` mencatat akses/aksi sensitif tanpa nama/NIK/email/isi berkas, tetapi
  menyimpan IP/UA dan admin database masih bisa mengubah/menghapusnya.
- Belum ada pengiriman ke SIEM atau penyimpanan append-only.

### 8. CSP belum sepenuhnya ketat

- `script-src` sudah nonce tanpa `unsafe-inline`; `style-src` masih `'unsafe-inline'`
  karena style inline lama.
- Belum ada `upgrade-insecure-requests` atau laporan CSP otomatis.

### 9. Autentikasi belum MFA/lockout per akun

- Throttle login 5/menit berbasis IP; belum ada MFA, lockout per akun, atau captcha.
- Brute force terdistribusi dan shared IP/NAT tetap menjadi risiko.

### 10. Spam pengajuan publik

- Throttle 5/menit + 20/hari per IP mengurangi spam, tetapi belum ada captcha/honeypot.
- Spam tetap dapat mengubah status barang menjadi `diajukan` sampai Admin menolak.

### 11. Upload belum melalui pipeline gambar

- Validasi `image`, MIME, ukuran, dan dimensi sudah ada.
- Belum ada re-encode, EXIF stripping, malware scanning, atau enkripsi file.

### 12. Rate limit bergantung IP/proxy

- Template produksi sudah mengisi `TRUSTED_PROXIES` (Docker `172.16.0.0/12`, non-Docker
  `127.0.0.1`) dan aplikasi menolak boot bila HTTPS produksi tanpa proxy dengan
  `REMOTE_ADDR` privat.
- `TrustProxies` aktif dari stack middleware global Laravel dan membaca
  `config/trustedproxy.php`; di instance produksi saat ini Nginx menimpa `REMOTE_ADDR`
  dari `CF-Connecting-IP`. Jika pindah dari Cloudflare, sesuaikan konfigurasi ini.
- Residual: CIDR harus disesuaikan dengan topologi nyata; NAT kampus tetap dapat membuat
  banyak pengguna berbagi IP; `*` tetap dilarang.

## Gap operasional/deployment

### 13. Docker: residual hardening

- `.env.docker.example` adalah profil **demo lokal**; `.env.docker.production.example`
  adalah profil produksi dan harus disalin menjadi `.env.docker`.
- Image berjalan sebagai `www-data`, port internal 8080, healthcheck `/up`, dan
  config/route/view cache di entrypoint.
- Migrasi otomatis hanya bila `RUN_MIGRATIONS=true`; produksi default `false` dan
  dijalankan sebagai langkah rilis terpisah.
- `DB_ROOT_PASSWORD` di-scrub dari environment container app; container db tetap
  menerimanya lewat compose.
- Compose memakai `cap_drop: ALL`, `no-new-privileges`, log rotation, dan
  `restart: on-failure:3`.
- Residual: root filesystem belum `read_only`, resource limit (CPU/RAM) belum
  ditetapkan, dan pembaruan digest image dilakukan manual lewat Dependabot/PR.

### 14. Backup/restore: otomatis, drill manual

- Script `scripts/backup/backup.sh` + contoh systemd timer disediakan; retensi default
  14 hari dan enkripsi `age` opsional.
- Instance produksi saat ini memakai cron backup harian terenkripsi (AES-256) dengan
  retensi 7 hari; detail ada di log deployment privat.
- Salinan off-host dan uji restore belum diotomasi; lakukan drill restore bulanan.
- Backup database/volume KTP wajib dienkripsi dan diperlakukan sebagai data sensitif.

### 15. Monitoring/alerting minimum

- Belum ada APM, SIEM, alert 5xx, alert storage, atau notifikasi anomali.
- Log dan audit log tersedia, tetapi belum ada pipeline monitoring.

### 16. Belum ada pentest/DAST pihak ketiga

- Test suite dan review statis bukan pengganti pentest.
- Jangan mengklaim "aman sepenuhnya" atau "siap produksi tanpa catatan".

## Sudah ditutup pada rilis ini

- README W12 dan dokumentasi Final Release selesai.
- PHP requirement 8.4.1+ selaras dengan lock/Symfony.
- Seeder demo dilewati di production; seeder tidak bergantung Faker.
- Tinker dipindah ke `require-dev`; image produksi tidak memasangnya.
- PII nama di cek resi disamarkan; alasan admin tidak ditampilkan publik; persetujuan
  pemrosesan data disimpan.
- Audit trail akses berkas/ekspor/aksi sensitif; IP/UA tetap tunduk kebijakan retensi.
- CSP nonce, security headers, no-store/noindex, rate limit, audit dependency.
- Duplikasi viewer identitas lama dihapus.
- View default Laravel yang tidak dipakai dihapus.
- Timezone default `Asia/Jakarta` (dapat dioverride `APP_TIMEZONE`).
- Command `admin:create` untuk Admin pertama produksi.
- Trusted proxy/host dibaca dari config sehingga tetap berlaku setelah `config:cache`.
- Docker image PHP 8.4 + Apache, MySQL 8.4, CI, Dependabot, template Nginx TLS,
  template Docker produksi.
- Footer identitas kelompok hanya di halaman publik dan auth, tampil tepat satu kali,
  mendukung tema terang/gelap, dan tidak dimuat di panel admin/pengawas; dikunci
  `FooterIdentitasTest`.
- `barang.nama_penemu` opsional; `barang.lokasi_penemuan` + filter admin; foto wajib saat
  tambah dan wajib saat edit bila belum ada.
- Rollback migration barang aman; CHECK `barang.status` dipertahankan pada SQLite.
- Filter admin tidak valid kembali ke daftar bersih dengan pesan; foto hilang di disk
  mewajibkan unggah ulang.
- Container non-root (`www-data`), port 8080, healthcheck image, cap-drop,
  `no-new-privileges`, log rotation, dan `RUN_MIGRATIONS` terpisah.
- Base image dipin ke digest (PHP, Composer, Node, MySQL) dan dipantau Dependabot.
- `TRUSTED_PROXIES` default produksi + fail-fast untuk proxy privat; cookie secure
  default; `QUEUE_CONNECTION=sync`.
- CI menjalankan suite MySQL 8.4 dan build/smoke test image Docker.
- Error pages 404/419/429/500/503; backup script + systemd timer contoh.
- PR #22/#23 merged; instance produksi live di https://fasilkom-lostfound.my.id.
- Cloudflare SSL strict, HSTS, Bot Fight Mode, managed WAF, dan blokir crawler AI.
- Backup harian terenkripsi + auto-renew TLS di instance produksi.
- Data demo/uji di instance produksi dibersihkan; akun Admin/Pengawas tetap.
