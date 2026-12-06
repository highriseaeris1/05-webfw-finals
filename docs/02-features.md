# 02 — Fitur dan Pemetaan Use Case

## Status fitur wajib W1–W12

| Kode | Fitur | Status | Implementasi utama | Bukti uji |
| :--- | :--- | :--- | :--- | :--- |
| W1 | Login dan logout | Selesai | `Auth\LoginController`, `Auth\PasswordController`, `LoginRequest`, `UpdatePasswordRequest` | `LoginTest`, `PasswordUpdateTest` |
| W2 | Peran pengguna | Selesai (2 peran berakun) | `UserRole`, `EnsureUserHasRole`, `EnsureUserIsActive`, grup route admin/pengawas | `AccessControlTest`, `EnsureUserIsActiveTest` |
| W3 | Kelola pengguna | Selesai | `Admin\UserController`, `StoreUserRequest`, `UpdateUserRequest` | `UserManagementTest` |
| W4 | Dua data master | Selesai | `Admin\KategoriController`, `Admin\BarangController`, Form Request masing-masing | `KategoriManagementTest`, `BarangManagementTest` |
| W5 | Satu transaksi berelasi | Selesai | `permintaan` + `detail_permintaan`, `PengajuanService`, `PengajuanController`, `KodePermintaanGenerator` | `PengajuanTest`, `DetailPermintaanTest`, `KodePermintaanGeneratorTest` |
| W6 | Status alur | Selesai | `StatusPermintaanService`, `PemusnahanService`, `Admin\PermintaanStatusController`, `PemusnahanController` | `StatusPermintaanTest`, `PemusnahanTest`, `StatusTransitionTest` |
| W7 | Pencarian, filter, paginasi | Selesai | `Admin\PermintaanController@index`, `IndexPermintaanRequest` | `PermintaanIndexTest` |
| W8 | Dashboard per peran | Selesai | `DashboardController`, `DashboardSummaryService` | `DashboardSummaryTest` |
| W9 | Laporan | Selesai | `Pengawas\LaporanController`, `LaporanPermintaanService`, `LaporanPermintaanExport`, DomPDF/Maatwebsite | `LaporanTest` |
| W10 | Unggah berkas | Selesai | `BerkasPengajuanService`, `Admin\BerkasPermintaanController`, upload foto barang | `BerkasPermintaanTest`, `PengajuanTest`, `BarangManagementTest` |
| W11 | Data contoh | Selesai dengan catatan (3 akun; 2 peran berakun) | `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, `DemoBerkasSeeder` | `DataContohSeederTest` |
| W12 | Repositori dan README | Selesai (Final Release, revisi 6 Desember 2026) | README root, dokumentasi `docs/01`–`docs/12`, CI, Docker | Dokumentasi ini |

> Catatan W2/W11: checklist resmi menulis 3 peran, sedangkan implementasi memakai
> **Admin + Pengawas** sebagai dua peran berakun dan Pengunjung tanpa akun. Keputusan ini
> berasal dari arahan dosen yang tercatat di prompt log, bukan dari dokumen primer di repo.
> Jangan mengklaim "tiga peran berakun" tanpa bukti tersebut.

## Pemetaan UC-01–UC-20 ke halaman dan route

| UC | Halaman/route | Aktor | Status |
| :--- | :--- | :--- | :--- |
| UC-01 | `/` — beranda katalog | Pengunjung | Ada |
| UC-02 | `/` dengan `q` dan `kategori_id` | Pengunjung | Ada |
| UC-03 | `/barang/{barang}` | Pengunjung | Ada |
| UC-04 | `/barang/{barang}/ajukan` | Pengunjung | Ada |
| UC-05 | Upload KTP/KTM + selfie pada form UC-04 | Pengunjung | Ada |
| UC-06 | `/cek-status` | Pengunjung | Ada |
| UC-07 | `/login` | Admin/Pengawas | Ada |
| UC-08 | `POST /logout` | Admin/Pengawas | Ada |
| UC-09 | `/kata-sandi` | Admin/Pengawas | Ada |
| UC-10 | `/admin/dashboard`, `/pengawas/dashboard` | Admin/Pengawas | Ada |
| UC-11 | `/admin/users` | Admin | Ada |
| UC-12 | `/admin/barang` | Admin | Ada |
| UC-13 | `/admin/kategori` | Admin | Ada |
| UC-14 | `/admin/permintaan` | Admin | Ada |
| UC-15 | `/admin/permintaan/{permintaan}/berkas` | Admin | Ada |
| UC-16 | Aksi “Tandai diambil” pada UC-14 | Admin | Ada |
| UC-17 | `/admin/umur-barang` | Admin | Ada |
| UC-18 | `/admin/riwayat`, `/pengawas/riwayat` | Admin/Pengawas | Ada |
| UC-19 | `/pengawas/pemusnahan` | Pengawas | Ada |
| UC-20 | `/pengawas/laporan` + PDF/Excel | Pengawas | Ada |

## Fitur per kelompok

### Publik

- Katalog barang `tersedia` dengan foto (jika ada), kategori, tanggal, pencarian,
  filter kategori, dan pagination 9.
- Blok “Sudah terambil” dan katalog barang terambil.
- Detail barang: status, kategori, tanggal ditemukan, deskripsi, dan tombol ajukan
  hanya untuk barang `tersedia`.
- Form pengajuan tanpa login: nama, email, NPM/NIK, KTP/KTM, selfie, dan checkbox
  persetujuan pemrosesan data.
- Kode resi `LF-YYYYMMDD-NNNN` dan nomor `REQ-NNNN`.
- Cek status dengan kode resi; nama pemohon ditampilkan tersamar.
- Tema terang/gelap otomatis dan toggle manual.
- Footer identitas kelompok (`Lost & Found` + 4 anggota/NPM) di halaman publik dan auth,
  tampil tepat satu kali; panel admin/pengawas tidak memuat footer.

### Admin

- Dashboard ringkasan barang, permintaan, umur barang, kategori, dan akun.
- CRUD kategori dan barang dengan pencarian (nama barang/penemu/deskripsi), filter
  kategori/status/**lokasi penemuan (datalist)**, dan pagination 10.
- Foto barang **wajib** saat menambah barang dan wajib saat edit hanya bila barang belum
  punya foto (kolom DB tetap nullable); nama penemu **opsional**; lokasi penemuan wajib
  saat tambah dan opsional saat edit. Validasi gambar/dimensi 300–4000 px, maks 2 MB.
- Daftar permintaan dengan pencarian kode resi/nama/nama barang, filter status/tanggal,
  pagination, dan aksi status.
- Viewer identitas privat (KTP/KTM dan selfie) dengan `no-store`.
- Pemantauan umur barang (>1/2/3 tahun) dan pengajuan pemusnahan.
- Riwayat pengambilan.
- Kelola pengguna: tambah, edit, aktif/nonaktif, proteksi Admin terakhir.

### Pengawas

- Dashboard ringkasan dan kandidat pemusnahan.
- Persetujuan/penolakan usulan pemusnahan.
- Riwayat pengambilan.
- Laporan rekap per periode: ringkasan status, tabel nama barang, PDF, dan Excel.

## Akun demo

Dibuat oleh `database/seeders/UserSeeder.php`:

| Email | Username | Peran | Status | Password |
| :--- | :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif | `password` |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif | `password` |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif | `password` |

Password demo **hanya untuk lokal/demo**. Jangan menjalankan seeder demo di produksi;
seluruh seeder demo (`User`, `Kategori`, `Barang`, `Permintaan`, `DemoBerkas`) menolak
berjalan saat `APP_ENV=production`.
