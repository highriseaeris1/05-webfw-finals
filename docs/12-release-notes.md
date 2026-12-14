# 12: Release Notes

## Ringkasan rilis

- **Nama produk:** Lost and Found Fasilkom UNSIKA
- **Versi / status:** Rilis Final (pembaruan 14 Desember 2026)
- **Framework:** Laravel 13, PHP 8.4.1+, Tailwind CSS 4, Vite 8

Rilis ini menyatukan seluruh fitur inti barang temuan (W1 sampai W12), penguatan keamanan
dan privasi, dukungan dua bahasa (ID/EN), panduan pengunjung, sistem desain terang/gelap
dengan font self-hosted, serta paket Docker dan dokumentasi operasional.

## Pembaruan 14 Desember 2026

### Pengalaman pengunjung dan riwayat resi

- Pengajuan klaim tetap berjalan tanpa akun atau login.
- Riwayat kode resi (`kode_resi`) disimpan hanya di `localStorage` browser (`lf_riwayat`,
  maksimal 10 kode).
- Petunjuk tanpa login, anjuran memakai perangkat pribadi di luar mode penyamaran
  (incognito), serta anjuran mencatat atau mengambil screenshot kode resi ditambahkan
  secara konsisten pada beranda, formulir pengajuan, halaman berhasil, dan dialog panduan.
- Penambahan dialog **Panduan Pengunjung** (`#visitor-guide-dialog`) berisi 4 langkah alur
  klaim dan catatan privasi, dipicu dari tombol `Panduan` / `Guide` di header publik serta
  pemicu sekunder di ringkasan formulir klaim.

### Lokalisasi dwibahasa (ID default dan EN)

- Bahasa Indonesia (`id`) ditetapkan sebagai bahasa bawaan di `config/app.php`.
- Penambahan endpoint `POST /locale` (`LocaleController`, throttle 60/menit, proteksi
  open redirect same-host) dan middleware `SetLocale` (membaca sesi, lalu cookie
  `lf_locale`, lalu fallback `id`, sekaligus menyetel `Carbon::setLocale()`).
- Kamus lengkap `lang/id/` dan `lang/en/` (`ui.php`, `enums.php`, `messages.php`,
  `validation.php`) mencakup seluruh tampilan publik, autentikasi, panel Admin, panel
  Pengawas, label enum, pesan validasi, ekspor PDF/Excel, serta halaman galat
  `403`, `404`, `419`, `429`, `500`, dan `503`.

### Desain antarmuka, tema, dan tipografi

- Sistem tema baru berbasis token CSS semantik: **Warm Architectural Paper** (terang) dan
  **Deep Warm Charcoal** (gelap), mengikuti `prefers-color-scheme` dengan tombol ikon 34px
  tanpa bingkai (`sistem -> terang -> gelap`, tersimpan di `localStorage` `lf-theme`) dan
  tombol primer tema gelap seragam charcoal.
- Tipografi beralih ke **IBM Plex Sans** (bobot 400, 500, 600) dan **IBM Plex Mono**
  (bobot 400, 500) yang di-self-host melalui Vite `@fonts`.
- Seluruh halaman daftar memakai templat paginasi kustom terlokalisasi
  (`partials/pagination.blade.php`, ringkasan `Menampilkan`/`Showing`).
- Daftar "Sudah terambil" memakai grid kolom tetap agar judul, kategori, tanggal, dan
  badge sejajar di desktop maupun mobile; tata letak formulir pengajuan sejajar penuh
  dengan container utama dengan tombol pilih berkas bergaya seragam di tema terang dan gelap.
- Seluruh tampilan layar dibersihkan dari blok `<style>` dan atribut `style=` inline
  (hanya template cetak PDF DomPDF yang mempertahankan `<style>`).

### Footer dan identitas tim

- Footer (hanya pada halaman publik dan autentikasi; panel Admin/Pengawas tidak memuat
  footer) diperbarui menjadi tiga zona:
  - kata lambang `UNSIKA` berbingkai tipis yang otomatis mengikuti warna teks tema terang
    maupun gelap, tanpa memuat berkas gambar sama sekali, bersama teks bertumpuk
    `Fasilkom` / `Universitas Singaperbangsa Karawang`;
  - tiga kontak Fasilkom (Instagram `fasilkomunsika`, email
    `fasilkom@unsika.ac.id`, telepon `+62 878-9631-4494`);
  - tombol popover `Tim Pengembang` / `Development Team` (`#team-members-popover`, baris
    kohort `Angkatan 2024` / `Class of 2024`) yang
    menampilkan entri unggulan pemelihara dengan avatar GitHub live (label kini `Link GitHub` / `GitHub link` di halaman `/tim-pengembang`)
    berlabel `Profil GitHub` / `GitHub profile`, diikuti empat anggota tim beserta NPM.
    Tautan entri unggulan menuju `github.com/highriseaeris1`.

## Ringkasan fitur inti lainnya

- **Publik:** katalog barang `tersedia`, pencarian, filter kategori, paginasi, detail
  barang, pengajuan klaim dengan unggah KTP/KTM + selfie + `consent_at`, dan cek status
  dengan nama pemohon tersamar.
- **Admin:** dashboard nyata, CRUD kategori dan barang (`nama_penemu` opsional,
  `lokasi_penemuan` + filter khusus Admin, foto wajib saat tambah dan saat edit bila belum
  ada), pengelolaan permintaan, viewer berkas privat `no-store`, pemantauan umur barang
  (>1/2/3 tahun), pengajuan pemusnahan, riwayat pengambilan, dan kelola pengguna.
- **Pengawas:** dashboard pemantauan, persetujuan/penolakan pemusnahan, riwayat
  pengambilan, dan laporan periode dengan ekspor PDF serta Excel (memuat nama barang dan
  sanitasi formula).
- **Keamanan dan operasional:** CSP nonce script, header keamanan, `no-store`/`noindex`
  pada halaman sensitif, `audit_logs`, rate limit, `php artisan admin:create`, guard seeder
  produksi, helper SQLite/MySQL lokal, Docker non-root (`www-data`, port 8080), skrip
  backup, dan CI GitHub Actions (SQLite, MySQL 8.4, dan Docker).

## Hasil verifikasi

- `php artisan test`: **276 passed (1527 assertions)**.
- `vendor/bin/pint --test`: **PASS**.
- `npm run build`: **PASS** (aset CSS/JS dan manifest font self-hosted IBM Plex Sans +
  IBM Plex Mono).
- Cache Laravel (`config:cache`, `route:cache`, `view:cache`, `optimize:clear`): **PASS**.
- `npm audit`: 0 vulnerability (`composer audit` mencatat advisory rendah/menengah pada
  lockfile yang dipantau berkala).
- Pemeriksaan browser desktop (1440 px) dan mobile (390 px): 0 console error, 0 page
  error, 0 pelanggaran CSP, 0 horizontal overflow, tema terang/gelap dan bahasa ID/EN
  berjalan normal.

## Catatan upgrade

- PHP minimum: **8.4.1+** (selaras dengan dependensi Symfony 8.x).
- Pastikan `npm run build` dijalankan agar aset CSS/JS terbaru serta berkas font
  self-hosted (`public/build/fonts-manifest.json`) ikut terbangun.
- Variabel bahasa default pada `config/app.php` adalah `APP_LOCALE=id` dan
  `APP_FALLBACK_LOCALE=id`.
- Migration `2026_12_04_000001` menambahkan kolom `lokasi_penemuan` dan menjadikan
  `nama_penemu` nullable pada tabel `barang`.
- Pada produksi, buat Admin pertama memakai `php artisan admin:create` secara interaktif
  (opsi `--password` ditolak di produksi); seeder demo otomatis dilewati saat
  `APP_ENV=production`.
- Untuk Docker produksi, salin `.env.docker.production.example` menjadi `.env.docker`,
  isi kredensial, dan biarkan `RUN_MIGRATIONS=false` agar migrasi dijalankan terpisah.

## Rilis 14 Desember 2026 — arsip data dan penyempurnaan antarmuka

- Impor/ekspor arsip ZIP khusus Admin di `/admin/arsip` (menu sidebar "Arsip Data"):
  ekspor kategori, barang, dan foto dalam `manifest.json` + JSON + sidik jari SHA-256;
  impor tervalidasi ketat (anti-traversal, anti-zip-bomb, magic bytes, transaksi).
- Halaman Tanya Jawab publik di `/faq` dengan empat kategori; tautan teks di footer
  dan di dalam dialog Panduan, bukan tombol header.
- Avatar dan nama tampilan GitHub anggota tim diambil dinamis dari GitHub API.
- Atika dan Ratu tampil tanpa profil GitHub atas permintaan mereka berdua: hanya nama, NPM, dan penampung inisial seukuran avatar lain agar baris tetap sejajar.
- Header publik: switcher bahasa/tema selalu di kiri Panduan, Cek Status, dan Masuk Staf.
- Sidebar panel sejajar satu sumbu di keadaan terbuka maupun terlipat.

## Keterbatasan yang diketahui

Lihat [11-known-gaps.md](./11-known-gaps.md) untuk daftar lengkap gap dan residual risk,
termasuk desain dua peran berakun, race condition multi-proses MySQL, pengetatan CSP
`style-src`, enkripsi dan retensi otomatis PII, MFA, captcha, serta pemantauan produksi.
