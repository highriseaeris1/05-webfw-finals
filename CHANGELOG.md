# Changelog

## [1.0.0] - 2026-12-14 (Final Hotfix Release)

### Ditambahkan
- Dukungan **nomor WhatsApp aktif (opsional)** pada formulir klaim pengajuan (`nomor_whatsapp`), tampilan verifikasi Admin, dan impor/ekspor arsip ZIP.
- Mekanisme **reset kata sandi oleh Admin** untuk akun lain dengan sandi sementara acak 12 karakter, jendela pembaruan wajib 30 menit, serta panduan khusus pada panel bantuan halaman login.
- Penegakan **satu sesi aktif per pengguna** (`EnsureSingleSession`) dengan dialog pemberitahuan saat sesi digantikan oleh perangkat lain serta pengaturan batas masa berlaku cookie "Ingat saya" (7 hari).
- **Ekspor dan impor arsip ZIP terenkripsi opsional** (`arsip.lock`) memakai `Argon2id` + `XChaCha20-Poly1305` dan deteksi arsip terenkripsi otomatis di sisi klien dengan prompt kata sandi.
- Indikator foto profil staf pada sidebar dan tabel kelola pengguna melalui proxy terautentikasi (`/panel/users/{user}/avatar`) dengan resolusi berurutan Google -> Gravatar -> placeholder inisial.
- Halaman `/faq` dan `/tim-pengembang` beserta latar ambient statis pada hero beranda dan animasi latar halus pada halaman tim.
- Dialog "Tentang aplikasi" di sidebar khusus Admin dan penguatan pembatas percobaan login (`throttle` per IP, per IP+akun, dan lintas-IP per akun).
- Skrip DX Composer (`composer check`, `composer lint`, `composer lint:fix`).

### Diperbaiki dan Ditingkatkan
- Alur verifikasi klaim: tombol **Setujui** dan **Tolak** dipindahkan ke dalam halaman pemeriksaan berkas pengaju (`admin.permintaan.berkas.show`) lengkap dengan rincian WhatsApp dan foto barang temuan, sehingga Admin meninjau data pemohon terlebih dahulu sebelum mengambil keputusan.
- Penampilan status permintaan (`Diajukan`, `Disetujui`, `Diambil`, `Ditolak`) di halaman `/cek-status` dan Panduan menjadi lebih jelas dengan kontras tinggi dan jarak tipografi yang bersih.
- Tata letak tombol lipat sidebar dipindahkan menyatu di header brand, perbaikan skala halaman `/cek-status`, penyesuaian foto barang di sidebar formulir klaim, dan perbaikan margin `.lf-definition-grid`.
- Sinkronisasi penyimpanan foto barang pada `ArsipDataService` ke disk `public` (`barang/...`), pembersihan otomatis berkas baru jika transaksi impor gagal, validasi POSIX symlink & SIDIK JARI `sha256` wajib pada arsip, serta perbaikan pembacaan Central Directory ZIP berbasis ekor berkas di frontend.
- Pencabutan `active_session_id` dan `remember_token` memakai `forceFill()` ketika peran berubah, akun dinonaktifkan, kata sandi diganti, atau reset sandi dimulai.
- Proteksi transaksi dan `lockForUpdate()` pada `UserController::update()`, `BarangController::update()`, konfirmasi ketiadaan usulan pemusnahan aktif saat klaim di `PengajuanService`, pengurutan `LENGTH` pada `KodePermintaanGenerator`, serta sanitasi whitespace awal pada formula Excel dan pencarian wildcard aman melalui `App\Support\SqlLike`.
- Penerapan global `ContentSecurityPolicy` dan `SecurityHeaders` di `bootstrap/app.php` sehingga halaman galat (seperti 404) tetap menerima header keamanan.
- Konsolidasi dokumentasi akhir untuk pengguna, operator, dan pengembang (penghapusan `docs/archive/`, `docs/qa/`, dan catatan pengembangan historis).

## [0.9.0] - 2026-12-05

- Peluncuran fitur inti katalog, pengajuan klaim publik, viewer berkas privat, pemantauan umur barang dan pemusnahan, ekspor PDF/Excel laporan Pengawas, serta tema terang/gelap dan dua bahasa (ID/EN).
- Penyediaan konfigurasi Docker PHP 8.4 + Apache + MySQL 8.4, skrip helper lokal Linux, skrip backup terenkripsi, halaman galat terpadu, serta pipeline GitHub Actions CI.

## [0.8.0] - 2026-11-30

- Penyebaran instance produksi pertama di `https://fasilkom-lostfound.my.id` dengan reverse proxy TLS, WAF, HSTS, dan jadwal backup harian.
