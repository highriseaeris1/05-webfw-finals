# 06 — Keamanan dan Privasi

Dokumen ini menjelaskan kontrol yang **benar-benar ada di kode**, batasannya, dan
residual risk yang tidak boleh diklaim selesai. Audit terakhir: 29 November 2026.

## Kontrol yang sudah diterapkan

### Autentikasi dan sesi

- Login email **atau** username; password di-hash oleh cast `hashed`.
- Session ID diregenerasi setelah login (anti session fixation).
- Logout menghapus sesi + token CSRF.
- `AuthenticateSession` mencabut sesi lain saat kata sandi berubah.
- `EnsureUserIsActive` memutus sesi akun yang dinonaktifkan.
- Login `POST /login` dibatasi `throttle:5,1`.
- Cookie: `http_only=true`, `same_site=lax`, serialization JSON; template produksi
  memakai `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true`.

### Otorisasi

- Semua route admin memakai `auth + active + role:admin`.
- Semua route pengawas memakai `auth + active + role:pengawas`.
- Berkas KTP/selfie hanya bisa dibuka Admin melalui controller terautentikasi.
- Admin tidak bisa menonaktifkan diri sendiri atau menghabiskan Admin aktif terakhir.
- Admin tidak bisa menurunkan perannya sendiri lewat form edit.

### Validasi dan unggahan

- Form Request untuk seluruh input penting; pesan validasi Bahasa Indonesia.
- KTP/KTM + selfie: `file`, `image`, `mimes:jpg,jpeg,png`, maks 2048 KB,
  dimensi 300–4000 px per sisi.
- Foto barang: `image`, JPG/PNG/WEBP, maks 2048 KB, dimensi 300–4000 px.
- Berkas identitas disimpan di disk privat dengan nama acak; foto barang di disk publik.
- Transaksi pengajuan membersihkan berkas jika penyimpanan DB gagal.
- Viewer berkas privat memakai `Cache-Control: no-store`, `Pragma: no-cache`,
  `X-Content-Type-Options: nosniff`.

### Header, CSP, cache, dan indeks

- `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`,
  `X-Permitted-Cross-Domain-Policies: none`, `Referrer-Policy`,
  `Permissions-Policy`, COOP, CORP, `X-Download-Options`.
- HSTS hanya saat HTTPS.
- Halaman ber-sesi/admin/pengawas/auth/cek resi/berhasil memakai
  `Cache-Control: no-store, private`, `Pragma: no-cache`, dan
  `X-Robots-Tag: noindex, nofollow, noarchive`.
- CSP: `script-src 'self' 'nonce-...'` tanpa `unsafe-inline`; script inline diberi
  nonce, inline `onsubmit` diganti `resources/js/app.js`.
- `style-src 'self' 'unsafe-inline'` masih dipakai karena style inline lama; ini
  residual risk yang dicatat, bukan kontrol penuh.
- `public/robots.txt` memblokir area admin, pengawas, dashboard, login, cek resi,
  dan halaman berhasil.

### Rate limit

| Route | Batas |
| :--- | :--- |
| `POST /login` | 5/menit |
| `POST /barang/{barang}/ajukan` | 5/menit + 20/hari |
| `GET /cek-status` | 10/menit |
| Beranda/detail barang | 120/menit |
| Form pengajuan/berhasil/login (GET) | 30/menit |
| Ekspor laporan PDF/Excel | 10/menit |
| Viewer berkas identitas | 60/menit |
| `PUT /kata-sandi` | 6/menit |

### Privasi data

- Halaman cek resi publik hanya menampilkan nama pemohon yang **disamarkan**;
  email/NIK tidak ditampilkan.
- Form pengajuan meminta persetujuan pemrosesan KTP/KTM, selfie, dan NIK;
  `consent_at` disimpan di `permintaan`.
- Data identitas tidak dimasukkan ke metadata audit log.
- Ekspor Excel disanitasi dari formula injection.
- `Permintaan` tidak memiliki endpoint API publik; data diakses lewat Blade terautentikasi.
- File privat tidak disajikan lewat URL publik; `public/storage` hanya menunjuk disk publik.

### Audit trail

`audit_logs` mencatat aksi yang terdaftar di `AuditSensitiveAccess`:

- login sukses/gagal dan logout (event autentikasi);
- akses daftar permintaan, viewer/berkas identitas, daftar pengguna, edit pengguna,
  riwayat, daftar laporan, daftar pemusnahan, dan daftar umur barang;
- ekspor laporan PDF/Excel;
- setujui/tolak/tandai diambil;
- tambah/edit/toggle pengguna dan ubah kata sandi;
- tambah/ubah/hapus barang/kategori;
- ajukan/setujui/tolak pemusnahan.

Metadata berisi route, method, dan periode laporan; **tidak** berisi nama, NIK, email,
atau isi berkas. **IP address dan user-agent disimpan** untuk kebutuhan audit dan harus
mengikuti kebijakan retensi. Redirect error tidak dicatat sebagai aksi sukses; kegagalan
menulis audit dilaporkan ke log aplikasi tanpa membatalkan aksi bisnis yang sudah selesai.

### Dependensi

- `composer audit`: tidak ada advisory pada pemeriksaan terakhir.
- `npm audit`: 0 vulnerability.
- CI menjalankan audit, test, Pint, dan build; Dependabot mingguan disiapkan.
- Audit terakhir bersih; paket Symfony terdampak berada pada rilis patch
  (`http-kernel` 8.1.13, `mailer`/`routing` 8.1.12) di lock saat ini.

## Residual risk yang harus disampaikan

| Risiko | Status | Dampak | Mitigasi berikutnya |
| :--- | :--- | :--- | :--- |
| Enumerasi kode resi publik | Sebagian | Resi berurutan; nama disamarkan, alasan admin disembunyikan, tetapi status/barang masih terlihat | Token acak, verifikasi kedua, atau masking lebih ketat |
| KTP/selfie tidak dienkripsi at-rest | Belum | Bergantung permission OS/volume/backup | Enkripsi volume/disk, backup terenkripsi |
| Retensi PII belum otomatis | Belum | Berkas menumpuk | Kebijakan retensi + command purge terjadwal |
| IP/user-agent di audit log | Sebagian | Data pribadi tersimpan tanpa retensi | Kebijakan retensi audit + purge |
| TRUSTED_PROXIES/HOSTS | Manual | Host divalidasi dengan pola anchored/escaped; `X-Forwarded-Host` dari proxy tepercaya dapat menentukan host efektif. `APP_ENV=local` mematikan TrustHosts. | Isi IP/CIDR sempit dan domain nyata; jangan `*`; jangan pakai `APP_ENV=local` di server publik |
| Docker demo profile | Sebagian | `APP_ENV=local`, HTTP, cookie non-secure, seed demo opsional | Gunakan template Docker production + TLS/reverse proxy |
| CSP style `unsafe-inline` | Sebagian | Style injection masih mungkin | Migrasi style inline ke file/nonce |
| Tanpa MFA/lockout per akun | Belum | Brute force terdistribusi | MFA admin, lockout/rate limit per akun |
| Rate limit berbasis IP | Sebagian | NAT kampus atau proxy dapat mengubah perilaku | Isi `TRUSTED_PROXIES` dengan benar, pertimbangkan limiter per akun |
| Captcha/honeypot pengajuan | Belum | Spam dapat mengunci stok barang | Captcha/honeypot/kuota harian lebih ketat |
| Audit log belum immutable | Sebagian | Admin DB dapat mengubah log | Append-only storage/SIEM |
| Belum ada pentest/DAST | Belum | Klaim keamanan terbatas | Pentest pihak ketiga |
| `APP_KEY`/password produksi | Manual | Salah konfigurasi membuka risiko | Isi `.env` produksi dengan rahasia kuat, jangan commit |

## Persetujuan dan privasi pengguna

Form pengajuan menampilkan pemberitahuan bahwa KTP/KTM, selfie, dan NIK diproses hanya
untuk verifikasi klaim dan disimpan di penyimpanan privat. Pengguna wajib mencentang
persetujuan; waktu persetujuan disimpan di `consent_at`.

Kebijakan retensi formal belum ditetapkan. Sebelum produksi, tentukan:

1. berapa lama berkas identitas disimpan setelah status `diambil`/`ditolak`;
2. siapa yang berwenang menghapus;
3. bagaimana permintaan penghapusan dari pemohon diproses;
4. apakah backup berisi PII dienkripsi.

## Checklist keamanan sebelum rilis

- [ ] `APP_KEY` produksi diisi dan tidak dibagikan.
- [ ] `APP_DEBUG=false`, `APP_ENV=production`.
- [ ] HTTPS + redirect HTTP→HTTPS + HSTS.
- [ ] `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`.
- [ ] `TRUSTED_PROXIES` diisi IP/CIDR nyata, bukan `*`.
- [ ] `TRUSTED_HOSTS` diisi domain resmi.
- [ ] Seeder demo dilewati di produksi (`DatabaseSeeder` guard).
- [ ] Admin pertama dibuat dengan `php artisan admin:create`.
- [ ] Password akun demo diganti/dihapus.
- [ ] Kebijakan retensi `audit_logs` (termasuk IP/UA) ditetapkan.
- [ ] Permission `storage/` hanya untuk user aplikasi.
- [ ] Backup volume `app_storage` (berisi KTP) dienkripsi.
- [ ] `composer audit`, `npm audit`, test, dan build hijau.
- [ ] Audit akses PII dan retensi disepakati dengan pemilik proses.

## Yang tidak boleh diklaim

Jangan menyatakan aplikasi "bebas XSS", "bebas IDOR", "data KTP aman sepenuhnya",
atau "siap produksi tanpa catatan" hanya berdasarkan test suite. Kontrol di atas adalah
mitigasi teknis, bukan jaminan audit keamanan independen.
