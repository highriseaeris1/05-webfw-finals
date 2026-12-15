# 04: Keamanan dan Privasi

## 1. Autentikasi, Sesi Tunggal, dan Reset Kata Sandi

- **Login dan Pembatasan Percobaan**: Login menerima email atau username melalui `LoginRequest`. Rute `POST /login` dibatasi `5 permintaan/menit` per IP, ditambah rate limiter per kombinasi IP+akun (`5 gagal / 15 menit`) dan pembatas lintas-IP per akun (`15 gagal / 15 menit`). Kegagalan dicatat ke `audit_logs` tanpa menulis nilai identifier.
- **Satu Sesi Aktif per Pengguna (`EnsureSingleSession`)**: Setiap login berhasil menghasilkan token sesi baru pada `users.active_session_id` dan memutar/menghapus `remember_token`. Apabila perangkat lama masih aktif atau memiliki cookie "Ingat saya" sebelumnya, permintaan berikutnya langsung diputus, diarahkan ke `/login`, dan menampilkan pemberitahuan bahwa sesi telah diambil alih oleh perangkat lain.
- **Pencabutan Sesi saat Mutasi Akun**: Mengubah kata sandi (`PasswordController`), memicu reset kata sandi oleh Admin, mengubah peran akun, atau menonaktifkan akun langsung mencabut `active_session_id` dan `remember_token` milik target melalui `forceFill()`.
- **Masa Berlaku Reset Kata Sandi 30 Menit**: Tidak ada registrasi mandiri atau pemulihan kata sandi publik. Admin dapat memicu reset untuk akun lain (`PATCH /admin/users/{user}/reset-password`), yang menuliskan sandi sementara acak 12 karakter (hanya tampil satu kali kepada Admin) dengan masa berlaku 30 menit. Pengguna target wajib mengganti kata sandi di `/kata-sandi` pada login pertama; lewat dari 30 menit, sandi sementara ditolak hingga Admin mengulang reset.
- **Masa Berlaku "Ingat Saya"**: Cookie recaller memakai batas bawaan 7 hari (`AUTH_REMEMBER_LIFETIME=10080` menit pada `config/auth.php`).

## 2. Otorisasi dan Pemisahan Data

- **Kontrol Peran Berbasis Middleware**: Seluruh rute Admin dilindungi middleware `auth`, `active`, `password.changed`, dan `role:admin`. Rute Pengawas memakai `role:pengawas`.
- **Proteksi Admin Aktif Terakhir**: Melalui `DB::transaction()` dan `lockForUpdate()`, sistem menolak penonaktifan diri sendiri, penurunan peran sendiri, serta penonaktifan atau penurunan peran Admin aktif terakhir.
- **Verifikasi Sebelum Keputusan Klaim**: Halaman daftar permintaan hanya menampilkan tautan **Periksa** untuk permintaan baru (`diajukan`), sehingga Admin meninjau data pengaju, nomor WhatsApp/email, KTP/KTM, swafoto, dan foto barang terlebih dahulu sebelum menekan **Setujui** atau **Tolak**.
- **Pemisahan Disk Publik dan Privat**: Foto barang disimpan pada disk publik (`storage/app/public/barang`), sedangkan foto KTP/KTM dan swafoto pemohon disimpan pada disk privat (`storage/app/private/pengajuan`) menggunakan nama acak dan disajikan hanya kepada Admin melalui `BerkasPermintaanController` (dengan validasi awalan folder dan header `Cache-Control: no-store`).
- **Pembatasan Proxy Avatar Staf (`UserAvatarService`)**: Avatar sidebar dan daftar pengguna diambil melalui endpoint `/panel/users/{user}/avatar` (terautentikasi). Pengambilan eksternal (Google lalu Gravatar) menegakkan HTTPS, menonaktifkan pengalihan otomatis agar setiap tujuan redirect lolos daftar host tepercaya, memverifikasi MIME gambar non-SVG, dan membatasi ukuran maksimal 512 KB agar tidak bocor atau membuka SSRF maupun XSS SVG.

## 3. Keamanan Arsip ZIP (`ArsipDataService`)

- **Validasi Struktural**: Impor arsip dibatasi maksimal 250 berkas, 5 MB per berkas, dan 150 MB total; menolak jalur traversal (`..`), null byte, jalur absolut, pemisah `\`, POSIX symlink, rasio dekompresi mencurigakan (zip bomb), dan berkas di luar `manifest.json`, `kategori.json`, `barang.json`, `permintaan.json`, `foto/`, dan `berkas/`.
- **Integritas dan Magic Bytes**: `manifest.json` wajib menyertakan sidik jari SHA-256 yang cocok untuk semua berkas JSON terkait, serta seluruh berkas foto divalidasi berdasarkan magic bytes asli (JPEG, PNG, WebP).
- **Enkripsi Opsional `arsip.lock`**: Ketika diekspor dengan kata sandi, seluruh arsip ZIP dibungkus ke satu wadah `arsip.lock` dengan penurunan kunci `Argon2id` (salt acak 16 byte) dan enkripsi terautentikasi `XChaCha20-Poly1305` (nonce acak). Kata sandi tidak pernah disimpan atau dicatat ke audit log.
- **Pemulihan Bersih**: Seluruh penulisan database berada dalam satu transaksi. Jika impor gagal di tengah jalan, transaksi di-rollback dan seluruh berkas gambar yang baru ditulis langsung dihapus dari disk.

## 4. Header Keamanan, CSP, Sanitasi, dan Audit

- **Header Global Termasuk Halaman Galat**: `ContentSecurityPolicy` (`script-src 'self' 'nonce-...'` tanpa `unsafe-inline`) dan `SecurityHeaders` (`X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy`, `Permissions-Policy`, `COOP`, `CORP`, dan `HSTS` pada HTTPS) dipasang secara global di `bootstrap/app.php`.
- **Halaman Sensitif Tanpa Cache & Indeks**: Rute autentikasi, cek resi, formulir pengajuan, dan seluruh panel Admin/Pengawas menerima `Cache-Control: no-store, private, max-age=0` dan `X-Robots-Tag: noindex, nofollow, noarchive`.
- **Sanitasi Ekspor dan Pencarian**: `LaporanPermintaanExport` memberi awalan petik tunggal `'` pada sel yang diawali whitespace + karakter pemicu formula Excel (`=`, `+`, `-`, `@`, `\t`, `\r`, `\n`). Semua pencarian teks memakai `App\Support\SqlLike` dengan escape wildcard `!%` dan `!_`.
- **Privasi Pengunjung**: Halaman cek resi menyamarkan nama pemohon (`Str::mask`), menyembunyikan alasan penolakan, serta tidak menyimpan data `nama_penemu` dan `lokasi_penemuan` barang di respons publik.
- **Audit Trail**: `AuditSensitiveAccess` dan `AuditLogger` mencatat seluruh akses dan mutasi sensitif (login, gagal login, lihat berkas KTP/selfie, persetujuan/penolakan klaim, kelola akun, reset sandi, ekspor/impor arsip, serta keputusan pemusnahan) ke tabel `audit_logs` tanpa menyertakan PII pemohon di kolom `metadata`.

## 5. Rate Limit Aktif

| Endpoint / Aksi | Batas |
| :--- | :--- |
| `POST /login` | 5/menit per IP; 5/15 menit per IP+akun; 15/15 menit per akun |
| `POST /barang/{barang}/ajukan` | 5/menit dan 20/hari |
| `GET /cek-status` | 10/menit |
| `GET /`, `/barang/{barang}`, `/panel/users/{user}/avatar` | 120/menit |
| `POST /locale`, `GET /admin/permintaan/{permintaan}/berkas*` | 60/menit |
| Ekspor PDF, Excel, dan Ekspor/Impor Arsip ZIP | 10/menit |
| `PUT /kata-sandi` | 6/menit |
