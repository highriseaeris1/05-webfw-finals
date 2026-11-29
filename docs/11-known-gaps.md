# 11 — Gap dan Residual Risk

Dokumen ini sengaja tidak menutupi kekurangan. Status "final release" berarti paket
aplikasi siap didemonstrasikan dan didokumentasikan, bukan berarti seluruh risiko
produksi sudah hilang.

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

## Gap rilis dan integrasi

### 4. Promosi `main` — selesai

- PR #22 (`devs/hideokojima → dev`) dan PR #23 (`dev → main`) sudah merged.
- `main` di `e7a4bc4` (sebelum PR dokumentasi pasca-rilis ini); code freeze aktif.
- Instance produksi live di https://fasilkom-lostfound.my.id.

### 5. Commit/PR final — selesai

- Commit rilis, push, PR #22, dan PR #23 sudah dieksekusi; CI hijau.
- Tidak ada `CommandCodeBot` di riwayat commit/contributors.
- `reqs.txt` disimpan sebagai rekomendasi historis.

### 6. Nomor PR historis tidak lengkap

- Merge commit yang terlihat hanya untuk PR #1, #3–#7, #10–#14, #17, #19–#21.
- PR #2, #8, #9, #15, #16, #18 tidak memiliki merge commit; riwayat integrasi tidak
  sepenuhnya linier.

## Gap keamanan/privasi

### 7. Enumerasi kode resi dan data publik

- Kode resi berurutan (`LF-YYYYMMDD-NNNN`) dan halaman cek resi menampilkan nama
  tersamar, status, dan nama barang; alasan admin sekarang tidak ditampilkan mentah.
- Throttle 10/menit + format regex + noindex membantu, tetapi bukan verifikasi identitas.
- Mitigasi lanjutan: token acak, verifikasi email/4 digit NIK, atau kurangi detail publik.

### 8. KTP/selfie belum dienkripsi at-rest

- Berkas disimpan privat dan hanya disajikan lewat controller Admin.
- Belum ada enkripsi tingkat aplikasi/volume atau backup terenkripsi otomatis.
- Wajib diatasi jika data nyata dipakai, bukan data demo.

### 9. Retensi PII belum otomatis

- Belum ada scheduler pembersihan KTP/selfie atau kebijakan retensi resmi.
- Backup volume `app_storage` berisi KTP dan harus diperlakukan sebagai data sensitif.

### 10. Audit log belum immutable

- `audit_logs` mencatat akses/aksi sensitif tanpa nama/NIK/email/isi berkas, tetapi
  menyimpan IP/UA dan admin database masih bisa mengubah/menghapusnya.
- Belum ada pengiriman ke SIEM atau penyimpanan append-only.

### 11. CSP belum sepenuhnya ketat

- `script-src` sudah nonce tanpa `unsafe-inline`; `style-src` masih `'unsafe-inline'`
  karena style inline lama.
- Belum ada `upgrade-insecure-requests` atau laporan CSP otomatis.

### 12. Autentikasi belum MFA/lockout per akun

- Throttle login 5/menit berbasis IP; belum ada MFA, lockout per akun, atau captcha.
- Brute force terdistribusi dan shared IP/NAT tetap menjadi risiko.

### 13. Spam pengajuan publik

- Throttle 5/menit + 20/hari per IP mengurangi spam, tetapi belum ada captcha/honeypot.
- Spam tetap dapat mengubah status barang menjadi `diajukan` sampai Admin menolak.

### 14. Upload belum melalui pipeline gambar

- Validasi `image`, MIME, ukuran, dan dimensi sudah ada.
- Belum ada re-encode, EXIF stripping, malware scanning, atau enkripsi file.

### 15. Rate limit bergantung IP/proxy

- `TRUSTED_PROXIES` harus diisi dengan IP/CIDR nyata. Jika kosong di balik proxy,
  throttle bisa global; jika `*`, header bisa dipalsukan.
- Di instance produksi saat ini, Nginx menimpa `REMOTE_ADDR` dari `CF-Connecting-IP`;
  `config/trustedproxy.php` ada tetapi middleware `TrustProxies` belum diregistrasi.
  Jika pindah dari Cloudflare, sesuaikan konfigurasi ini.

## Gap operasional/deployment

### 16. Docker demo vs produksi

- `.env.docker.example` adalah profil **demo lokal** (`APP_ENV=local`, HTTP,
  `SESSION_SECURE_COOKIE=false`, `RUN_SEEDER=false`).
- `.env.docker.production.example` disediakan untuk produksi; **salin menjadi
  `.env.docker`** (compose mengunci `env_file`), lalu isi secret, reverse proxy TLS,
  dan review konfigurasi.
- Stack Docker sudah diuji lokal dengan MySQL 8.4; belum ada WAF, DDoS protection,
  auto-scaling, atau orkestrasi.
- `env_file` compose meneruskan semua variabel (termasuk `DB_ROOT_PASSWORD`) ke
  container app. Untuk produksi, pisahkan env app/db atau gunakan Docker secrets.
- Container app berjalan sebagai root dan image memuat build tool; hardening lanjutan
  (non-root, image minimal, limit resource) belum dilakukan.

### 17. Backup/restore: otomatis di instance produksi, belum di repo

- Instance produksi saat ini memakai cron backup harian terenkripsi (AES-256) dengan
  retensi 7 hari; detail ada di log deployment privat.
- Repo belum menyediakan cron/backup otomatis bawaan dan belum ada uji restore otomatis.
- Backup database/volume KTP wajib dienkripsi.

### 18. Monitoring/alerting minimum

- Belum ada APM, SIEM, alert 5xx, alert storage, atau notifikasi anomali.
- Log dan audit log tersedia, tetapi belum ada pipeline monitoring.

### 19. Belum ada pentest/DAST pihak ketiga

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
- PR #22/#23 merged; instance produksi live di https://fasilkom-lostfound.my.id.
- Cloudflare SSL strict, HSTS, Bot Fight Mode, managed WAF, dan blokir crawler AI.
- Backup harian terenkripsi + auto-renew TLS di instance produksi.
- Data demo/uji di instance produksi dibersihkan; akun Admin/Pengawas tetap.
