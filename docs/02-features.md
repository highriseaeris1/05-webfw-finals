# 02: Fitur dan Pemetaan Use Case

## Status fitur wajib W1 sampai W12

| Kode | Fitur | Status | Implementasi utama | Bukti uji |
| :--- | :--- | :--- | :--- | :--- |
| W1 | Login dan logout | Selesai | `Auth\LoginController`, `Auth\PasswordController`, `LoginRequest`, `UpdatePasswordRequest` | `LoginTest`, `PasswordUpdateTest` |
| W2 | Peran pengguna | Selesai (2 peran berakun) | `UserRole`, `EnsureUserHasRole`, `EnsureUserIsActive`, grup route admin/pengawas | `AccessControlTest`, `EnsureUserIsActiveTest` |
| W3 | Kelola pengguna | Selesai | `Admin\UserController`, `StoreUserRequest`, `UpdateUserRequest` | `UserManagementTest` |
| W4 | Dua data master | Selesai | `Admin\KategoriController`, `Admin\BarangController`, Form Request masing-masing | `KategoriManagementTest`, `BarangManagementTest` |
| W5 | Satu transaksi berelasi | Selesai | `permintaan`, `detail_permintaan`, `PengajuanService`, `PengajuanController`, `KodePermintaanGenerator` | `PengajuanTest`, `DetailPermintaanTest`, `KodePermintaanGeneratorTest` |
| W6 | Status alur | Selesai | `StatusPermintaanService`, `PemusnahanService`, `Admin\PermintaanStatusController`, `PemusnahanController` | `StatusPermintaanTest`, `PemusnahanTest`, `StatusTransitionTest` |
| W7 | Pencarian, filter, paginasi | Selesai | `Admin\PermintaanController@index`, `IndexPermintaanRequest` | `PermintaanIndexTest` |
| W8 | Dashboard per peran | Selesai | `DashboardController`, `DashboardSummaryService` | `DashboardSummaryTest` |
| W9 | Laporan | Selesai | `Pengawas\LaporanController`, `LaporanPermintaanService`, `LaporanPermintaanExport`, DomPDF, Maatwebsite Excel | `LaporanTest` |
| W10 | Unggah berkas | Selesai | `BerkasPengajuanService`, `Admin\BerkasPermintaanController`, upload foto barang | `BerkasPermintaanTest`, `PengajuanTest`, `BarangManagementTest` |
| W11 | Data contoh | Selesai (3 akun, 2 peran berakun) | `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, `DemoBerkasSeeder` | `DataContohSeederTest` |
| W12 | Repositori dan dokumentasi | Selesai | `README.md`, `docs/01` sampai `docs/12`, CI, Docker | Dokumentasi aktif |

> Catatan W2/W11: Spesifikasi awal mencantumkan tiga peran berakun, sedangkan desain final
> menerapkan dua peran berakun (**Admin** dan **Pengawas**) serta **Pengunjung** tanpa akun.

## Pemetaan UC-01 sampai UC-20 ke route

| UC | Halaman / Route | Aktor | Status |
| :--- | :--- | :--- | :--- |
| UC-01 | `/` (beranda katalog) | Pengunjung | Ada |
| UC-02 | `/` dengan parameter `q` dan `kategori_id` | Pengunjung | Ada |
| UC-03 | `/barang/{barang}` | Pengunjung | Ada |
| UC-04 | `/barang/{barang}/ajukan` | Pengunjung | Ada |
| UC-05 | Upload KTP/KTM dan selfie pada form UC-04 | Pengunjung | Ada |
| UC-06 | `/cek-status` | Pengunjung | Ada |
| UC-07 | `/login` | Admin / Pengawas | Ada |
| UC-08 | `POST /logout` | Admin / Pengawas | Ada |
| UC-09 | `/kata-sandi` | Admin / Pengawas | Ada |
| UC-10 | `/admin/dashboard`, `/pengawas/dashboard` | Admin / Pengawas | Ada |
| UC-11 | `/admin/users` | Admin | Ada |
| UC-12 | `/admin/barang` | Admin | Ada |
| UC-13 | `/admin/kategori` | Admin | Ada |
| UC-14 | `/admin/permintaan` | Admin | Ada |
| UC-15 | `/admin/permintaan/{permintaan}/berkas` | Admin | Ada |
| UC-16 | `PATCH /admin/permintaan/{permintaan}/diambil` | Admin | Ada |
| UC-17 | `/admin/umur-barang` | Admin | Ada |
| UC-18 | `/admin/riwayat`, `/pengawas/riwayat` | Admin / Pengawas | Ada |
| UC-19 | `/pengawas/pemusnahan` | Pengawas | Ada |
| UC-20 | `/pengawas/laporan` beserta ekspor PDF/Excel | Pengawas | Ada |

## Fitur lintas aplikasi

- **Lokalisasi ID dan EN:** Bahasa Indonesia (`id`) sebagai default dan Bahasa Inggris (`en`)
  dapat dipilih lewat `POST /locale` (`LocaleController`, middleware `SetLocale`, cookie
  `lf_locale`). Terjemahan mencakup antarmuka publik/panel/auth, label enum, pesan flash,
  validasi Form Request, ekspor PDF/Excel, serta halaman galat (`403`, `404`, `419`, `429`,
  `500`, `503`).
- **Tema, tipografi, dan paginasi:** Tema terang **Warm Architectural Paper** dan tema
  gelap **Deep Warm Charcoal** mengikuti preferensi sistem, dilengkapi tombol ikon 34px
  tanpa bingkai (`sistem -> terang -> gelap`, tersimpan di `localStorage` `lf-theme`) dan
  tombol primer tema gelap seragam charcoal. Seluruh halaman memakai font self-hosted
  **IBM Plex Sans** (400, 500, 600) dan **IBM Plex Mono** (400, 500) melalui Vite
  `@fonts`, serta paginasi kustom terlokalisasi (`Menampilkan`/`Showing`) di seluruh
  halaman daftar.
- **Footer publik dan autentikasi:** Tampil tepat satu kali pada halaman publik dan
  autentikasi (`layouts/public`, `layouts/app`), dan tidak dimuat pada panel Admin/Pengawas
  (`layouts/panel`). Footer memuat kata lambang `UNSIKA` berbingkai tipis
  yang mengikuti warna teks tema aktif, bersama teks bertumpuk
  `Fasilkom` / `Universitas Singaperbangsa Karawang`, empat tautan ikon sosial
  resmi UNSIKA (Instagram `official.unsika`, YouTube `@unsikaofficial6229`)
  dan Fasilkom (Instagram `fasilkomunsika`, YouTube
  `@fasilkomunsikaofficial8915`) yang dikelompokkan berlabel UNSIKA dan Fasilkom, serta
  tautan `Tim Pengembang` / `Development Team` menuju halaman `/tim-pengembang`
  (baris kohort `Angkatan 2024` / `Class of 2024`) yang menampilkan lima anggota resmi
  dengan avatar GitHub live; entri pemelihara memakai nama tampilan GitHub dinamis
  berlabel `Link GitHub` / `GitHub link`, diikuti empat kontributor beserta NPM,
  dan semua avatar berikut tautannya diambil dinamis dari GitHub API.

## Fitur per kelompok

### Publik

- Katalog barang `tersedia` dengan foto, kategori, tanggal ditemukan, pencarian, filter
  kategori, dan paginasi 9 item per halaman.
- Daftar "Sudah terambil" berformat grid kolom rata dan halaman detail barang.
- Dialog Panduan Pengunjung (`#visitor-guide-dialog`) berisi 4 langkah alur klaim dan
  catatan privasi, dibuka melalui tombol `Panduan` / `Guide` di header publik atau tombol
  bantuan di ringkasan formulir klaim.
- Form pengajuan tanpa akun atau login: nama, email, NPM/NIK, foto KTP/KTM, foto selfie,
  dan checkbox persetujuan pemrosesan data.
- Penerbitan kode resi `LF-YYYYMMDD-NNNN` dan nomor `REQ-NNNN`, lengkap dengan tombol
  salin kode.
- Riwayat resi disimpan hanya di `localStorage` browser (`lf_riwayat`, maksimal 10 kode).
  Petunjuk tanpa login, anjuran perangkat pribadi non-incognito, serta anjuran mencatat
  atau mengambil screenshot kode resi tampil di beranda, formulir klaim, halaman berhasil,
  dan langkah ketiga dialog Panduan Pengunjung.
- Halaman cek status publik dengan nama pemohon tersamar.
- Halaman Tanya Jawab (`/faq`) berisi delapan pertanyaan umum pengunjung; tautannya tersedia sebagai tautan teks di footer, bukan tombol header.

### Admin

- Dashboard ringkasan barang, permintaan, umur barang, kategori, dan akun.
- CRUD kategori dan barang dengan pencarian (nama barang, penemu, deskripsi), filter
  kategori, status, dan lokasi penemuan (datalist), serta paginasi 10 item per halaman.
- Foto barang wajib saat tambah barang dan saat edit bila barang belum punya foto atau
  berkas lama hilang (kolom database tetap nullable). Nama penemu opsional; lokasi
  penemuan wajib saat tambah dan opsional saat edit; keduanya hanya tampil di panel Admin.
- Daftar permintaan dengan pencarian kode resi, nama pemohon, atau nama barang, filter
  status dan rentang tanggal, paginasi, serta aksi persetujuan/penolakan/pengambilan.
- Viewer berkas identitas privat (KTP/KTM dan selfie) dengan header `Cache-Control: no-store`.
- Pemantauan umur barang (>1, >2, >3 tahun) dan pengajuan pemusnahan.
- Riwayat pengambilan barang.
- Kelola pengguna (tambah, edit, aktif/nonaktif) dengan proteksi minimal satu Admin aktif.

### Pengawas

- Dashboard pemantauan dan daftar kandidat pemusnahan.
- Persetujuan dan penolakan usulan pemusnahan dengan alasan.
- Riwayat pengambilan barang.
- Laporan rekap per periode: ringkasan status, tabel nama barang, serta ekspor PDF dan Excel.
- Arsip data ZIP (`/admin/arsip`): ekspor kategori, barang, dan foto ke satu berkas
  `manifest.json` + JSON terstruktur, serta impor berkas hasil ekspor yang sama.
  Seluruh isi arsip divalidasi (jalur, ukuran, MIME, sidik jari SHA-256) sebelum
  disimpan, dan setiap ekspor/impor dicatat di audit log.

## Akun demo

Dibuat oleh `database/seeders/UserSeeder.php`:

| Email | Username | Peran | Status | Password |
| :--- | :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif | `password` |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif | `password` |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif | `password` |

Password demo hanya untuk lingkungan lokal atau demonstrasi. Seluruh seeder demo
(`UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, `DemoBerkasSeeder`)
otomatis dilewati saat `APP_ENV=production`.
