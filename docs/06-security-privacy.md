# 06: Keamanan dan Privasi

Dokumen ini merangkum kontrol keamanan yang benar-benar aktif di kode, batasannya, dan
residual risk yang belum ditutup. Pembaruan terakhir: 14 Desember 2026.

## Kontrol yang diterapkan

### Autentikasi dan sesi

- Login menerima email atau username; kata sandi di-hash oleh cast `hashed`.
- Session ID diregenerasi setelah login untuk mencegah session fixation.
- Logout membatalkan sesi dan meregenerasi token CSRF.
- `AuthenticateSession` mencabut sesi perangkat lain ketika kata sandi diubah.
- `EnsureUserIsActive` memutus sesi akun yang dinonaktifkan.
- `POST /login` dibatasi `throttle:5,1` per IP, ditambah kunci per akun
  (`login:{identifier}|{ip}`, maks 5 kegagalan, jendela 900 detik) yang
  menahan serangan terdistribusi terhadap satu akun yang sama.
- Kegagalan login dicatat audit (`auth.failed`) hanya dengan nama kolom
  identifikasi, tidak dengan nilainya, agar jejak audit tidak menjadi
  daftar akun yang diserang.
- Cookie sesi memakai `http_only=true`, `same_site=lax`, dan serialisasi JSON; konfigurasi
  produksi menerapkan `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true`.

### Otorisasi dan redirect

- Seluruh route Admin mensyaratkan `auth`, `active`, dan `role:admin`.
- Seluruh route Pengawas mensyaratkan `auth`, `active`, dan `role:pengawas`.
- Berkas KTP/KTM dan selfie hanya dapat diakses oleh Admin melalui controller terautentikasi.
- Admin tidak dapat menonaktifkan diri sendiri, menurunkan perannya sendiri, atau
  menonaktifkan Admin aktif terakhir.
- `POST /locale` memvalidasi nilai `in:id,en`, menyimpan cookie `lf_locale` (`SameSite=Lax`,
  `Secure` di produksi), dan hanya melakukan redirect ke `Referer` bila host-nya cocok
  dengan host aplikasi (proteksi open redirect).

### Validasi dan unggahan

- Seluruh masukan penting divalidasi melalui Form Request dengan pesan terlokalisasi
  (`lang/{id,en}/validation.php`).
- KTP/KTM dan selfie: `file`, `image`, `mimes:jpg,jpeg,png`, maksimal 2048 KB, dimensi
  300 sampai 4000 px per sisi.
- Foto barang: wajib saat tambah dan wajib saat edit bila barang belum punya foto atau
  berkas lama hilang; `image`, JPG/PNG/WEBP, maksimal 2048 KB, dimensi 300 sampai 4000 px.
- Berkas identitas disimpan di disk privat dengan nama acak; foto barang di disk publik.
- Transaksi pengajuan menghapus berkas privat bila penyimpanan database gagal.
- Arsip impor/ekspor ZIP hanya untuk Admin (`role:admin`): arsip ditolak bila
  mengandung traversal (`..`), jalur absolut, pemisah Windows, berkas tak terduga
  di luar `foto/` dan `berkas/`, lebih dari 25 berkas, berkas > 5 MB, total > 50 MB,
  rasio kompresi tidak wajar (indikasi zip bomb), atau sidik jari SHA-256 manifest
  tidak cocok. Isi gambar diverifikasi dengan magic bytes (JPEG/PNG/WebP) dan
  disimpan dengan nama acak kriptografis di disk privat; tulisan database terjadi
  dalam satu transaksi setelah seluruh arsip lolos validasi.
- Viewer berkas privat mengirim header `Cache-Control: no-store`, `Pragma: no-cache`, dan
  `X-Content-Type-Options: nosniff`.

### Header keamanan, CSP, cache, dan indeks

- `SecurityHeaders` memasang `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`,
  `X-Permitted-Cross-Domain-Policies: none`, `Referrer-Policy`, `Permissions-Policy`,
  `Cross-Origin-Opener-Policy`, `Cross-Origin-Resource-Policy`, dan `X-Download-Options`.
- `Strict-Transport-Security` (HSTS) dipasang pada request HTTPS.
- Halaman ber-sesi, area Admin/Pengawas, autentikasi, formulir klaim, halaman berhasil,
  dan cek resi memakai `Cache-Control: no-store, private, max-age=0`, `Pragma: no-cache`,
  dan `X-Robots-Tag: noindex, nofollow, noarchive`.
- `ContentSecurityPolicy` memasang `script-src 'self' 'nonce-...'` tanpa `unsafe-inline`.
  Skrip tema inline memakai nonce, dan konfirmasi/dialog/popover/salin/riwayat ditangani
  dari `resources/js/app.js` tanpa inline event handler.
- Seluruh view layar sudah bebas blok `<style>` dan atribut `style=` inline (hanya
  template cetak PDF DomPDF `pengawas/laporan/pdf.blade.php` yang memakai `<style>`).
  Header CSP saat ini masih mempertahankan `style-src 'self' 'unsafe-inline'` hingga
  tahap pengetatan berikutnya.
- `public/robots.txt` memblokir `/admin/`, `/pengawas/`, `/dashboard`, `/kata-sandi`,
  `/login`, `/cek-status`, dan `/pengajuan/berhasil`.

### Rate limit

| Route | Batas |
| :--- | :--- |
| `POST /login` | 5/menit |
| `POST /barang/{barang}/ajukan` | 5/menit dan 20/hari |
| `GET /cek-status` | 10/menit |
| `GET /` dan `GET /barang/{barang}` | 120/menit |
| `GET /barang/{barang}/ajukan`, `/pengajuan/berhasil`, `/login` | 30/menit |
| `POST /locale` | 60/menit |
| Ekspor laporan PDF dan Excel | 10/menit |
| Viewer berkas identitas (`berkas`, `identitas`, `selfie`) | 60/menit |
| `PUT /kata-sandi` | 6/menit |

### Privasi data

- Pengunjung tidak memiliki akun atau login. Riwayat resi disimpan hanya di `localStorage`
  browser perangkat (`lf_riwayat`, maksimal 10 kode), bukan di server.
- `barang.nama_penemu` dan `barang.lokasi_penemuan` hanya tampil di panel Admin, tidak
  termasuk pencarian publik, dan disembunyikan dari serialisasi lewat `$hidden`.
- Halaman cek resi publik menampilkan nama pemohon tersamar tanpa email atau NPM/NIK.
- Formulir pengajuan mewajibkan persetujuan pemrosesan KTP/KTM, selfie, dan NPM/NIK;
  waktu persetujuan disimpan di `permintaan.consent_at`.
- Data identitas pemohon tidak ditulis ke kolom `metadata` audit log.
- Ekspor Excel menyanitasi nilai input pengguna untuk mencegah formula injection.
- Tidak ada endpoint API publik untuk tabel `permintaan`.
- Symlink `public/storage` hanya mengarah ke `storage/app/public`, tidak pernah ke disk privat.

### Audit trail

`AuditSensitiveAccess` mencatat aksi berikut ke tabel `audit_logs`:

- login sukses, login gagal, dan logout;
- akses daftar permintaan, viewer berkas identitas, daftar pengguna, form edit pengguna,
  riwayat, laporan, daftar pemusnahan, dan umur barang;
- ekspor laporan PDF dan Excel;
- persetujuan, penolakan, dan penandaan diambil;
- tambah, edit, ubah status pengguna, dan ubah kata sandi;
- tambah, ubah, dan hapus barang atau kategori;
- pengajuan, persetujuan, dan penolakan pemusnahan.

Kolom `metadata` hanya menyimpan route, metode, dan periode laporan (tanpa nama, NIK,
email, atau isi berkas). IP address dan user-agent disimpan untuk kebutuhan audit sehingga
harus masuk kebijakan retensi.

### Dependensi

- `npm audit`: 0 vulnerability.
- `composer audit`: mencatat beberapa advisory tingkat rendah/menengah pada paket
  lockfile (`guzzlehttp/guzzle`, `laravel/framework`, `league/commonmark`, `nesbot/carbon`)
  yang perlu diperbarui berkala melalui `composer update` dan Dependabot.
- CI menjalankan pengujian, Laravel Pint, build aset, dan audit dependensi.

## Residual risk

| Risiko | Status | Dampak | Mitigasi lanjutan |
| :--- | :--- | :--- | :--- |
| Enumerasi kode resi publik | Sebagian | Kode resi berurutan; meski nama disamarkan dan alasan admin disembunyikan, status dan nama barang tetap tampil | Token acak atau verifikasi faktor kedua |
| KTP/selfie belum dienkripsi at-rest | Belum | Keamanan berkas bergantung pada permission OS, volume, dan backup | Enkripsi disk/volume dan backup terenkripsi |
| Retensi PII belum otomatis | Belum | Berkas identitas menumpuk di storage | Kebijakan retensi dan scheduler purge berkas |
| IP/user-agent di `audit_logs` | Sebagian | Data teknis tersimpan tanpa batas waktu | Kebijakan retensi dan purge berkala |
| Konfigurasi `TRUSTED_PROXIES`/`HOSTS` | Dikurangi | Template produksi mengisi CIDR default dan menolak boot bila HTTPS produksi di balik proxy tanpa konfigurasi | Sesuaikan CIDR dengan topologi nyata; jangan gunakan `*` |
| CSP `style-src 'unsafe-inline'` | Sebagian | Kebijakan style CSP belum ketat meski view layar sudah bebas `<style>` inline | Hapus `'unsafe-inline'` setelah audit dependensi CSS |
| Tanpa MFA dan lockout per akun | Belum | Brute force terdistribusi melampaui limit IP | MFA untuk akun staf dan rate limit per akun |
| Rate limit berbasis IP | Sebagian | NAT kampus membuat banyak pengguna berbagi IP | Atur `TRUSTED_PROXIES` akurat dan pertimbangkan limiter akun |
| Tanpa captcha/honeypot pengajuan | Belum | Spam dapat mengubah status barang menjadi `diajukan` | Tambah captcha/honeypot atau kuota harian lebih ketat |
| `audit_logs` belum immutable | Sebagian | Administrator DB dapat memodifikasi tabel log | Kirim log ke penyimpanan append-only atau SIEM |
| Belum ada pentest/DAST independen | Belum | Klaim keamanan terbatas pada pengujian internal | Lakukan uji penetrasi pihak ketiga |
| Manajemen `APP_KEY` dan rahasia | Manual | Salah konfigurasi membuka risiko kebocoran sesi | Kelola `.env` terpisah di luar repositori |

## Persetujuan dan kebijakan retensi

Formulir pengajuan menjelaskan bahwa KTP/KTM, selfie, dan NPM/NIK diproses hanya untuk
verifikasi klaim dan disimpan secara privat. Sebelum penggunaan operasional penuh,
pengelola perlu menetapkan:

1. masa simpan berkas identitas setelah status `diambil` atau `ditolak`;
2. pihak yang berwenang menghapus berkas;
3. prosedur penanganan permintaan penghapusan dari pemohon;
4. kewajiban enkripsi untuk seluruh salinan backup yang memuat PII.

## Checklist keamanan sebelum rilis

- [ ] `APP_KEY` produksi unik dan tidak dibagikan.
- [ ] `APP_DEBUG=false` dan `APP_ENV=production`.
- [ ] HTTPS aktif beserta redirect HTTP ke HTTPS dan HSTS.
- [ ] `SESSION_SECURE_COOKIE=true` dan `SESSION_ENCRYPT=true`.
- [ ] `TRUSTED_PROXIES` diisi IP/CIDR nyata, bukan `*`.
- [ ] `TRUSTED_HOSTS` diisi domain resmi.
- [ ] Admin pertama dibuat dengan `php artisan admin:create` (tanpa opsi `--password`).
- [ ] Tidak ada akun demo yang aktif di produksi.
- [ ] Kebijakan retensi berkas privat dan `audit_logs` disepakati.
- [ ] Permission `storage/app/private` terbatas ke user aplikasi (`700`).
- [ ] Backup database dan storage privat berjalan otomatis serta terenkripsi.
- [ ] Halaman galat `403`, `404`, `419`, `429`, `500`, dan `503` memakai layout aplikasi.
- [ ] Suite tes, Pint, build aset, dan audit dependensi diverifikasi sebelum deploy.

## Batas klaim

Jangan menyatakan aplikasi bebas XSS, bebas IDOR, atau siap produksi tanpa catatan hanya
dari hasil tes otomatis. Kontrol di atas merupakan mitigasi teknis, bukan jaminan audit
keamanan independen.
