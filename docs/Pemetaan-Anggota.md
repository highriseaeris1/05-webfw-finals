# Pemetaan Anggota Tim dan Progres Pekerjaan

Dokumen ini memetakan kelima anggota tim ke tugas wajib masing-masing, lalu merangkum progres yang sudah dikerjakan. Status fitur dinilai terhadap **syarat minimum pada `Checklist Spesifikasi Proyek`**, bukan terhadap kelengkapan desain final. Gap terhadap desain final dan risiko implementasi dicatat terpisah agar tidak tercampur dengan status checklist.

Dokumen ini sudah difact-check ulang pada 29 November 2026 dengan bantuan subagent independen (kode, test, route, seeder, dan `docs/references`). Koreksi dari fact-check sudah diterapkan.

Sumber yang dipakai:

1. **Prompt log** di `docs/prompt-logs/` (permintaan dan konteks yang ditulis anggota).
2. **Riwayat commit** dan **kode aktual** pada branch `devs/hideokojima` di `b560ede` (29 November 2026). Commit ini sama dengan `origin/dev`.
3. **`Pembagian Tugas.pdf`** untuk penanggung jawab W1–W12.
4. **`Checklist Spesifikasi Proyek.pdf`** dan `Checklist Spesifikasi.xlsx` untuk syarat minimum.
5. **`Use Case dan Struktur Data.pdf`** untuk ERD, relasi, dan transisi status.
6. **`Alur dan Fitur Sistem.pdf`** untuk alur bisnis.
7. **`Laporan Progres Minggu 3 (Final).pdf`**, **`Diagram Use Case (Final).pdf`**, **`Progres 5.pdf`**, dan mockup untuk desain final.
8. **`README.md`** dan kode aplikasi untuk kondisi implementasi sebenarnya.

Catatan rujukan: branch `dev` lokal di mesin sweep ini masih di `4d2dfe8`, sedangkan branch aktif `devs/hideokojima` dan `origin/dev` sudah di `b560ede`. Seluruh status di dokumen ini mengikuti `b560ede`.

---

## 1. Ringkasan Identitas

| Anggota | Nama Resmi | Branch Kerja | OS | Peran Repositori | Fitur Wajib |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Anggota 1 | **Atika** | `devs/atika` | Windows | Kontributor | W5, W7 |
| Anggota 2 | **Ratu** | `devs/ratu` | Windows | Kontributor | W1, W2, W3 |
| Anggota 3 | **Ibnu** | `devs/ibnu` | Windows | Kontributor | W9, W10 |
| Anggota 4 | **Dean** | `devs/dean` | Windows | Kontributor | W6, W11 |
| Anggota 5 | **Hideo Kojima** | `devs/hideokojima` | Linux | **Repository Maintainer** | W4, W8 |

W12 (repositori dan README) menjadi tanggung jawab bersama seluruh anggota.

---

## 2. Bukti Identifikasi

Pemetaan ini tidak hanya menebak dari nama branch; ada bukti eksplisit di prompt log dan commit.

| Anggota | Bukti Kunci |
| :--- | :--- |
| **Atika** | Prompt log `20261125_142935_atika_room-b451619d.md` dibuka dengan kalimat: *"Halo, saya Atika, Anggota 1 di tim ini, dan saya sedang di branch devs/atika."* Pekerjaannya mencakup W5 (`permintaan` + `detail_permintaan` + pengajuan publik) dan W7 (daftar permintaan dengan pencarian, filter, paginasi). |
| **Ratu** | Prompt log `20261126_144739_ratu_room-3f8a2c71.md` dan `20261126_160253_ratu_room-966a43be.md` berisi paket W1 (login, logout, ubah kata sandi), W2 (middleware peran, dashboard per peran), dan W3 (kelola pengguna). Paket itu persis milik Anggota 2 pada Pembagian Tugas. Commit author: `who-ratuu`. |
| **Ibnu** | Prompt log `20261127_142756_ibnu_097926d8.md` meminta *"Implementasi fitur laporan"* (W9) dan kemudian menangani unggah foto barang (W10). W9 dan W10 adalah milik Anggota 3. Commit author: `Noot002`. |
| **Dean** | Prompt log `20261125_140339_dean_room-38f08569.md` menyebut *"tugasku di sini sebagai anggota ke 4"* dan merencanakan W6 (status alur) + W11 (data contoh). Commit author: `Redwinter666`. |
| **Hideo Kojima** | Satu-satunya anggota resmi yang tersisa setelah empat di atas terpetakan, sehingga memegang Anggota 5 (W4 + W8). Diperkuat oleh perannya sebagai maintainer: merge PR #1, #3, #4, #5, #6, #7, #10, #11, #12, #13 dan penyelesaian konflik rute. Commit author: `highriseaeris1` / `Hideo Kojima`. |

Alias author commit yang perlu diketahui saat menelusuri riwayat:

| Author Git | Anggota |
| :--- | :--- |
| `atikasarii` | Atika |
| `who-ratuu` | Ratu |
| `Noot002` | Ibnu |
| `Redwinter666` | Dean |
| `highriseaeris1` / `Hideo Kojima` | Hideo Kojima |

**Catatan keputusan dua peran:** arahan *"Untuk W2 boleh hanya ada 2 peran pengguna berdasarkan keputusan dosen"* tercatat di prompt log Ibnu Turn 8 (`20261127_142756_ibnu_097926d8.md:540`). Namun belum ada artefak primer (surat/email/notulen) di repositori, dan `Checklist Spesifikasi Proyek` PDF/XLSX masih menulis **tiga peran**. Karena itu dokumen ini mencatat keputusan tersebut sebagai **keputusan tim yang mengacu ke arahan dosen**, bukan sebagai bukti formal; lampirkan bukti saat presentasi.

---

## 3. Progres per Anggota

### Anggota 1 — Atika (`devs/atika`)

**Tanggung jawab:** W5 satu transaksi berelasi, W7 pencarian/filter/paginasi.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W5 | **Selesai** — tabel `detail_permintaan` (FK `permintaan_id` + `barang_id`, unique gabungan), model `DetailPermintaan`, relasi `Permintaan hasMany detailPermintaan` dan `Barang hasMany detailPermintaan`, alur pengajuan publik yang menyimpan header + detail + mengubah barang menjadi `diajukan`, serta test relasi/atomisitas. | `5682670`, `63fd943`, `DetailPermintaanTest`, `PengajuanTest` |
| W7 | **Selesai** — pencarian `kode_resi`, `nama_pemohon`, dan `nama_barang` lewat `detailPermintaan.barang`; filter status/tanggal; paginasi 10 + `withQueryString()`; feature test. | `e1f75e5`, `0789105`, `63fd943`, `PermintaanIndexTest` |

**Catatan penting:**
- Relasi ke data master terjadi **lewat `detail_permintaan.barang_id`**; tabel `permintaan` sendiri tidak punya FK langsung ke `barang`/`kategori`. Ini memenuhi W5 secara literal, tetapi `detail_permintaan` masih berupa pivot dua kolom tanpa status/quantity.
- Form pengajuan publik saat ini melayani **satu barang per pengajuan**. Struktur `detail_permintaan` sudah one-to-many, tetapi formulir multi-barang belum dibuat; mockup final juga menampilkan satu pilihan barang, jadi multi-barang lebih tepat dicatat sebagai fitur opsional dari dokumen use case lama, bukan gap desain final.
- Route `/admin/permintaan` masih berada **di luar** grup `auth + role:admin` dan hanya diberi komentar TODO. Ini celah integrasi W7 (Atika/Maintainer), bukan kekurangan W2 Ratu. Selama celah ini ada, klaim W2 "Selesai" belum sepenuhnya sah.
- Menu sidebar `Permintaan` masih berstatus placeholder/disabled (`resources/views/partials/sidebar.blade.php`), sehingga halaman W7 hanya bisa dibuka lewat URL langsung.
- `BarangController@destroy` belum mengecek relasi `detail_permintaan` (TODO), sementara FK `detail_permintaan.barang_id` memakai `restrictOnDelete`. Menghapus barang `tersedia` yang masih punya detail berpotensi menghasilkan `QueryException`/500.
- Pengajuan yang ditolak tidak mengembalikan `barang.status` ke `tersedia`, sehingga barang tidak bisa diklaim ulang atau dihapus. Ini gap alur W6, bukan W5.
- Generator `kode_resi`/`nomor_permintaan` memakai `lockForUpdate()` pada baris terakhir; bila belum ada baris pada tanggal tersebut, lock tidak mengunci apa pun dan dua pengajuan pertama bisa bentrok di unique index. Belum ada test konkurensi.
- `GET /barang/{barang}/ajukan` tetap mengembalikan 200 untuk barang yang sudah tidak tersedia (hanya menampilkan peringatan), bukan 404.
- Beranda katalog, detail barang, pencarian publik, cek status/resi, dan riwayat permintaan belum ada; `/` masih memakai `welcome.blade.php` bawaan Laravel.
- Pekerjaan W5/W7 sudah masuk `dev` melalui PR #1 dan PR #13 (`b560ede`).

### Anggota 2 — Ratu (`devs/ratu`)

**Tanggung jawab:** W1 login/logout, W2 peran pengguna (2 peran berakun sesuai keputusan tim), W3 kelola pengguna.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W1 | **Selesai** — login via email/username, logout, ubah kata sandi, session regeneration, akun nonaktif ditolak, feature test lengkap. | `3062478`, `3ace82b`, `ec207a2`, `9a6ebeb`, `28cc110`, `e12327a` |
| W2 | **Sebagian (2 peran)** — middleware `role`, halaman 403, serta dashboard dan menu terpisah Admin/Pengawas sudah berjalan dan teruji. Namun route `/admin/permintaan` masih dapat dibuka tanpa login, sehingga klausul checklist *"peran lain tidak bisa membuka halaman yang bukan haknya walau mengetik URL langsung"* belum terpenuhi. | `4cfc44b`, `42c2e66`, `be0df1b`, `AccessControlTest` |
| W3 | **Selesai** — daftar + pencarian pengguna, tambah pengguna, edit pengguna, aktif/nonaktifkan, aturan minimal satu Admin aktif, dan pengujian akses. | `fd5997e`, `4e8482d`, `b6858a4`, `67c7ddc`, `e12327a` |

**Catatan penting:**
- Implementasi dua peran sudah selesai; status W2 ditahan di **Sebagian** hanya karena satu route admin (W7) belum diproteksi. Setelah route dipindah ke grup `auth + role:admin` dan test disesuaikan, W2 dapat dinaikkan menjadi **Selesai (2 peran)**.
- Keputusan dua peran mengacu ke arahan dosen yang dicatat di prompt log Ibnu Turn 8; checklist resmi masih menyebut tiga peran, jadi bukti pendukung perlu dilampirkan.
- `EnsureUserHasRole` hanya memeriksa `role`, bukan `is_active`; sesi akun yang dinonaktifkan tetap bisa memakai panel sampai logout. `EnsureUserIsActive` belum ada.
- Perubahan kata sandi tidak memanggil `Auth::logoutOtherDevices()` dan tidak ada `AuthenticateSession`; sesi lain yang sudah aktif tetap valid setelah kata sandi diubah. Login juga belum memiliki rate limiting.
- Sidebar memiliki beberapa menu placeholder (`Permintaan`, `Umur barang`, `Riwayat`, `Pemusnahan`), sehingga "menu berbeda" sebagian dipenuhi oleh entri yang belum berfungsi.
- Pekerjaan masuk `dev` melalui integrasi `960031e` dan PR #3 (`608a65b`).

### Anggota 3 — Ibnu (`devs/ibnu`)

**Tanggung jawab:** W9 laporan, W10 unggah berkas.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W9 | **Selesai** — halaman laporan Pengawas per periode, ringkasan status, tabel rincian, ekspor PDF (DomPDF) dan Excel (Maatwebsite), feature test; tampilan/ekspor sudah menyesuaikan cast enum `StatusPermintaan`. | `9f32662`, `0eb2fe0`, `735d48a`, `LaporanTest` |
| W10 | **Selesai** — unggah KTP/KTM dan selfie pada pengajuan publik (validasi `mimes:jpg,jpeg,png`, maks 2048 KB, disimpan di disk `local`/private) serta unggah foto barang pada CRUD Admin (validasi `image`, MIME JPG/PNG/WEBP, maks 2 MB, dimensi minimal 300x300, disimpan di disk `public`). | KTP/selfie: `63fd943` (Atika); foto barang: `18a2a12`, `c9e07e1`, `13f09d7` (Ibnu) |

**Catatan penting:**
- W10 adalah hasil gabungan: **Atika** membuat `BerkasPengajuanService` dan validasi KTP/selfie sebagai dependensi W5 (masih ada TODO W10 di service), sedangkan **Ibnu** melengkapi unggah foto barang. Baris tabel perlu mencantumkan kedua kontribusi agar atribusi tidak salah.
- Validasi `dimensions:min_width=300,min_height=300` hanya berlaku untuk foto barang; KTP/selfie memakai `mimes` + `max`. Foto barang juga masih `nullable`.
- Belum ada route/controller terautentikasi untuk **menampilkan** berkas KTP/selfie kepada Admin. Berkas sudah privat, tetapi UI verifikasi identitas (UC-15) belum ada.
- Path file contoh di `PermintaanSeeder` (`private/identitas/...`, `private/selfie/...`) tidak sesuai lokasi unggahan sebenarnya (`pengajuan/identitas/...`, `pengajuan/selfie/...`), sehingga viewer nantinya akan 404 untuk data demo.
- Laporan W9 baru merekap tabel `permintaan`; belum ada kolom nama barang/`detail_permintaan`. Default periode laporan adalah bulan berjalan, sedangkan data contoh berakhir Oktober 2026, sehingga halaman laporan default kosong pada 29 November 2026.
- Dua test `LaporanTest` gagal di lingkungan sweep karena paket `Dompdf\Dompdf` dan `Maatwebsite\Excel\Facades\Excel` tidak ada di `vendor/` lokal; keduanya ada di `composer.lock`. Jalankan `composer install` untuk mengatasinya.
- Pekerjaan masuk `dev` melalui PR #4 (`29b467a`), PR #10 (`54721eb`), dan PR #12 (`b47740c`).

### Anggota 4 — Dean (`devs/dean`)

**Tanggung jawab:** W6 status alur, W11 data contoh.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W6 | **Selesai (minimum)** — enum `StatusPermintaan`, service transisi `permintaan` dengan `DB::transaction()` + `lockForUpdate()`, Form Request, controller, route aksi di grup `auth + role:admin`, badge/tombol aksi, dan pengujian. | `cbc8765`, `StatusPermintaanTest`, `StatusTransitionTest` |
| W11 | **Selesai (minimum)** — `UserSeeder` membuat 3 akun resmi (2 Admin + 1 Pengawas, satu nonaktif) dan `PermintaanSeeder` membuat 30 header permintaan (8 diajukan, 5 disetujui, 12 diambil, 5 ditolak), plus `DataContohSeederTest`. | `217ded8`, `UserSeeder`, `PermintaanSeeder` |

**Catatan penting:**
- Alur `permintaan` (`diajukan → disetujui/ditolak → diambil`) sudah memenuhi W6. Namun alur bisnis penuh belum tersambung: saat **ditolak**, `barang.status` tidak dikembalikan ke `tersedia`; saat **diambil**, `barang.status` tidak diubah ke `terambil` dan `riwayat_pengambilan` belum dibuat. `StatusPermintaanService` hanya mengubah baris `permintaan`.
- Akibatnya, satu penolakan membuat barang tetap `diajukan` selamanya: tidak bisa diklaim ulang lewat form publik dan tidak bisa dihapus lewat `BarangController` (yang hanya mengizinkan status `tersedia`). Ini gap fungsional yang perlu ditutup.
- `StatusBarang::transisiSah()` saat ini hanya dipakai unit test; belum ada `StatusBarangService` yang mengeksekusi transisi barang.
- W11 memenuhi syarat minimum (3 akun resmi + 30 transaksi), tetapi `DatabaseSeeder` juga membuat akun lama **`test@example.com`** dengan password `password`; karena migration memberi default `role = pengawas` dan `is_active = true`, akun itu ikut aktif dan bisa login ke panel Pengawas. Setelah `migrate --seed`, jumlah user menjadi **4**, bukan 3.
- `PermintaanSeeder` hanya membuat header tanpa `detail_permintaan`/`riwayat_pengambilan`, tanpa `KategoriSeeder`/`BarangSeeder`, dan tanggalnya tersebar 1 Agustus–27 Oktober 2026. Akibatnya dashboard "hari ini/bulan ini" dan laporan default bulan berjalan bisa menampilkan nol.
- `DataContohSeederTest` hanya mengecek tiga email yang dikenal, sehingga tidak menangkap akun keempat.
- Pekerjaan W6/W11 masuk `dev` melalui PR #5 (`4d2dfe8`); pembaruan log Dean ada di PR #11 (`c777645`).

### Anggota 5 — Hideo Kojima (`devs/hideokojima`)

**Tanggung jawab:** W4 dua data master, W8 dashboard per peran; sekaligus Repository Maintainer.

| Area | Progres | Bukti |
| :--- | :--- | :--- |
| W4 | **Selesai** — migration, model, factory, Form Request validasi Bahasa Indonesia, controller CRUD dengan pencarian/filter/paginasi, route `admin.kategori.*` & `admin.barang.*`, menu sidebar aktif, 6 view Blade, serta feature test `KategoriManagementTest` dan `BarangManagementTest`. `lockForUpdate()` hanya dipakai pada operasi hapus, bukan store/update. | `cb2519e`, `4b3480b`, `KategoriManagementTest`, `BarangManagementTest` |
| W8 | **Selesai** — `DashboardSummaryService` + `DashboardController` menghitung angka nyata dari `barang`, `kategori`, `permintaan`, dan `users` untuk dashboard Admin (4 metrik utama, transaksi hari ini/per status, master & akun) maupun Pengawas (4 metrik utama, ringkasan permintaan, kandidat pemusnahan > 3 tahun, riwayat diambil terbaru). | `088ee68`, `DashboardSummaryService`, `DashboardSummaryTest` |
| Maintainer | **Berjalan** — merge PR #1 (`3f2642e`), integrasi Ratu + penyelesaian konflik rute (`960031e`), PR #3 (`608a65b`), PR #4 (`29b467a`), PR #5 (`4d2dfe8`), PR #6 (`1efca68`), PR #7 (`a9266bd`), PR #10 (`54721eb`), PR #11 (`c777645`), PR #12 (`b47740c`), PR #13 (`b560ede`). | Riwayat merge di `dev` |

**Catatan penting:**
- W4 dan W8 sudah memenuhi checklist dan masuk `dev` melalui PR #7.
- Kartu **"Dimusnahkan tahun ini"** pada dashboard Pengawas selalu bernilai 0 selama belum ada alur pemusnahan: tidak ada kode aplikasi yang mengubah `barang.status` menjadi `dimusnahkan` (hanya enum, factory, dan test). Ini perlu dicatat sebagai TODO, bukan angka produksi.
- `DashboardSummaryService` masih memakai `barang.created_at` untuk `dimusnahkanTahunIni` dan `permintaan` berstatus `diambil` untuk `riwayatDiambilTerbaru`; keduanya diberi TODO sampai `riwayat_pengambilan` dan alur pemusnahan W6 penuh dibuat.
- W4 sudah masuk `dev`; ini membuka jalan bagi seeder `kategori`/`barang` W11 dan alur status `barang`/`riwayat_pengambilan` W6.

---

## 4. Status Fitur Wajib (W1–W12)

Status di bawah mengacu pada syarat minimum `Checklist Spesifikasi Proyek`, bukan pada kelengkapan desain final.

| Kode | Fitur | Penanggung Jawab | Status | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| W1 | Login dan logout | Anggota 2 (Ratu) | **Selesai** | Email/username + password hash, logout, ubah kata sandi, pengujian; sesi lain belum dicabut saat ganti sandi |
| W2 | Tiga peran pengguna (dijalankan sebagai 2 peran berakun) | Anggota 2 (Ratu) | **Sebagian (2 peran)** | Implementasi 2 peran selesai; route `/admin/permintaan` masih terbuka sehingga klausul proteksi rute W2 belum penuh |
| W3 | Kelola pengguna | Anggota 2 (Ratu) | **Selesai** | Tambah, edit, nonaktifkan, tentukan peran, minimal satu Admin aktif |
| W4 | Dua data master | Anggota 5 (Hideo) | **Selesai** | CRUD `kategori` & `barang`, migration, model, Form Request, test; locking hanya pada hapus |
| W5 | Satu transaksi berelasi | Anggota 1 (Atika) | **Selesai** | Header + detail `permintaan`, relasi ke `barang` via detail, pengajuan publik, test |
| W6 | Status alur | Anggota 4 (Dean) | **Selesai (minimum)** | Alur `permintaan` bertahap + route `role:admin`; status `barang`/riwayat belum |
| W7 | Pencarian, filter, paginasi | Anggota 1 (Atika) | **Selesai** | Pencarian kode resi/pemohon/nama barang, filter status/tanggal, paginasi; route belum diproteksi dan menu sidebar masih disabled |
| W8 | Dashboard per peran | Anggota 5 (Hideo) | **Selesai** | Angka nyata transaksi, master, dan akun; kartu "dimusnahkan" masih TODO/0 |
| W9 | Laporan | Anggota 3 (Ibnu) | **Selesai** | Rekap periode + PDF + Excel; ekspor butuh `composer install`; lingkup data masih `permintaan` |
| W10 | Unggah berkas | Anggota 3 (Ibnu) + Atika | **Selesai** | KTP/selfie private (Atika) + foto barang public (Ibnu), validasi MIME/ukuran/dimensi, test |
| W11 | Data contoh | Anggota 4 (Dean) | **Selesai (minimum)** | 3 akun resmi + 30 header permintaan; `migrate --seed` juga membuat akun ke-4 `test@example.com`; detail/riwayat dan seeder master belum ada |
| W12 | Repositori dan README | Seluruh anggota | **Belum memenuhi** | Riwayat Git bertahap; README masih default Laravel, belum memuat instalasi + akun uji |

---

## 5. Yang Masih Kurang: Gap dan Risiko

Status checklist di atas tidak sama dengan kelengkapan produk akhir. Ringkasan yang masih kurang:

| # | Area | Yang kurang | Dampak | PIC |
| :--- | :--- | :--- | :--- | :--- |
| 1 | W2/W7 | Route `/admin/permintaan` belum memakai `auth + role:admin`; test masih memanggil route sebagai guest | PII/kode resi bocor; W2 belum bisa disebut Selesai | Atika/Maintainer |
| 2 | W6 | Status `barang` tidak disinkronkan saat tolak/ambil; `riwayat_pengambilan` belum ada | Barang tidak bisa diklaim ulang; riwayat/pemusnahan tertahan | Dean |
| 3 | W11 | `test@example.com` aktif; seeder kategori/barang, detail/riwayat, tanggal, dan path file belum benar | Data demo tidak lengkap dan dashboard/laporan default bisa kosong | Dean |
| 4 | UC-15 | Viewer KTP/selfie dan aksi "Periksa identitas" belum ada | Admin tidak bisa memverifikasi identitas pemohon | Ibnu/Atika |
| 5 | UC-14 | Menu Permintaan masih disabled; halaman masih standalone dan belum punya kartu ringkasan | Modul tidak reachable dari panel dan belum sesuai mockup | Atika |
| 6 | UC-01–03 | Beranda katalog, detail barang, pencarian publik, dan blok "Sudah terambil" belum ada | Pengunjung tidak bisa menemukan barang | Atika |
| 7 | UC-06 | Cek status/resi belum ada | Pemohon tidak bisa melacak status pengajuan | Atika |
| 8 | UC-17 | Halaman umur barang belum ada | Admin tidak bisa memantau barang > 1/2/3 tahun | Dean |
| 9 | UC-18/19 | Riwayat pengambilan dan alur persetujuan pemusnahan belum ada | Pengawas tidak bisa melihat riwayat atau menyetujui pemusnahan | Dean |
| 10 | W12 | README masih default Laravel | Checklist W12 belum memenuhi | Hideo/All |
| 11 | Hardening | `EnsureUserIsActive`, pencabutan sesi saat ganti sandi, rate limit login, guard hapus barang, race kode resi, ekspor laporan, kartu "dimusnahkan" | Risiko keamanan dan operasional | Ratu/Hideo/Dean/Ibnu |

Rincian gap dan risiko ada di bawah ini.

### Gap terhadap Desain Final

Gap yang masih terbuka:

1. **Beranda publik dan katalog barang (UC-01–UC-03) belum ada.** `/` masih merender `welcome.blade.php` bawaan Laravel; belum ada daftar barang `tersedia`, blok "Sudah terambil", pencarian/filter publik, atau halaman detail barang. Form pengajuan hanya bisa dibuka lewat URL langsung `/barang/{barang}/ajukan`.
2. **Cek status/resi (UC-06) belum ada.** Halaman `pengajuan/berhasil` menampilkan kode resi, tetapi tidak ada route untuk mengecek status berdasarkan kode resi. Catatan: "Riwayat Permintaan Anda" hanya ada di dokumen `Use Case dan Struktur Data` versi lama, bukan di diagram final 20 use case.
3. **Verifikasi identitas Admin (UC-15) belum ada.** KTP/KTM dan selfie tersimpan di disk private, tetapi belum ada route/controller/tampilan Admin untuk membuka berkas. Mockup Admin juga menampilkan aksi "Periksa identitas" yang belum diimplementasikan. Path file contoh di seeder tidak sesuai lokasi unggahan sebenarnya.
4. **Alur status barang penuh (UC-14 + UC-16) belum tersambung.** Saat ditolak, barang tidak kembali `tersedia`; saat diambil, barang tidak menjadi `terambil`; `riwayat_pengambilan` belum dibuat. Satu penolakan membuat barang tidak bisa diklaim ulang atau dihapus.
5. **Riwayat pengambilan (UC-18) dan pemusnahan (UC-19) belum ada.** Belum ada tabel/model/halaman `riwayat_pengambilan`; belum ada `StatusBarangService`, policy, route, atau alur persetujuan Pengawas. Menu `Riwayat` dan `Pemusnahan` masih placeholder.
6. **Memantau umur barang (UC-17) belum ada.** Menu `Umur barang` masih disabled; yang tersedia hanya hitungan agregat di dashboard dan tabel kandidat pemusnahan > 3 tahun di dashboard Pengawas.
7. **Modul Kelola Permintaan belum reachable dari sidebar.** Menu `Permintaan` masih disabled, sehingga Admin harus mengetik URL. Halaman juga masih HTML standalone dengan CSS inline, belum memakai `layouts.panel`, dan belum menampilkan kartu ringkasan serta aksi "Periksa identitas" seperti mockup. Paginasi memakai style Tailwind yang tidak dimuat halaman standalone.
8. **Halaman publik juga masih standalone.** `pengajuan/create.blade.php` dan `pengajuan/berhasil.blade.php` memakai `<!DOCTYPE html>` + CSS inline, belum mengikuti sistem desain panel; mockup menempatkan form dan kode resi langsung di beranda.
9. **Pengajuan multi-barang bukan gap desain final.** Mockup final menampilkan satu pilihan barang; kemampuan multi-barang hanya muncul di `Use Case dan Struktur Data` versi lama. Struktur `detail_permintaan` sudah mendukung one-to-many, tetapi form multi-barang belum dibuat dan sifatnya opsional.
10. **Data contoh W11 belum lengkap untuk demo.** `PermintaanSeeder` hanya membuat 30 header tanpa `detail_permintaan`/`riwayat_pengambilan`, belum ada `KategoriSeeder`/`BarangSeeder`, tanggal data berakhir Oktober 2026, dan path foto identitas/selfie tidak sesuai lokasi unggahan.
11. **README W12 belum memenuhi checklist.** `README.md` masih templat Laravel; belum ada panduan instalasi proyek dan daftar akun uji.

### Risiko Implementasi dan Keamanan

1. **Route `/admin/permintaan` terbuka.** Route W7 masih di luar middleware `auth` dan `role:admin`; siapa pun yang mengetik URL bisa melihat nama pemohon, kode resi, nomor permintaan, status, dan barang. `PermintaanIndexTest` juga masih memanggil route tanpa `actingAs`, sehingga test bergantung pada celah ini; `IndexPermintaanRequest::authorize()` masih `true`.
2. **Hardening sesi dan login.** `EnsureUserIsActive` belum ada; sesi akun nonaktif tetap bisa memakai panel sampai logout. Perubahan kata sandi tidak mencabut sesi lain. Login belum memiliki rate limiting.
3. **Relasi W5 vs hapus barang.** FK `detail_permintaan.barang_id` memakai `restrictOnDelete`, tetapi `BarangController@destroy` belum mengecek detail (TODO); penghapusan barang `tersedia` yang punya detail berpotensi 500.
4. **Race condition kode resi.** `KodePermintaanGenerator` hanya mengunci baris terakhir; saat belum ada baris untuk tanggal tersebut, dua pengajuan pertama bisa memperoleh kode yang sama dan bentrok di unique index.
5. **Barang tidak tersedia masih menampilkan form.** `GET /barang/{barang}/ajukan` mengembalikan 200 dengan peringatan, bukan 404, sehingga detail barang yang sudah diambil masih bisa diintip lewat ID.
6. **Ekspor W9 gagal di environment ini.** Test PDF gagal karena `Dompdf\Dompdf` tidak ada di `vendor/`; test Excel gagal karena `Maatwebsite\Excel\Facades\Excel` tidak ada. Keduanya ada di `composer.lock`; jalankan `composer install`.
7. **Laporan default kosong dengan data contoh.** Default periode adalah bulan berjalan, sedangkan data contoh berakhir Oktober 2026; laporan belum menampilkan nama barang.
8. **Kartu "Dimusnahkan tahun ini" selalu 0.** Belum ada alur yang mengubah status barang menjadi `dimusnahkan`.
9. **Akun demo keempat.** `migrate --seed` membuat `test@example.com` aktif sebagai Pengawas dengan password `password`; ini perlu dibersihkan sebelum demo dan dicatat di README.

---

## 6. Ringkasan Alur Integrasi

| Tanggal | Peristiwa |
| :--- | :--- |
| 25 Nov 2026 | Fondasi repo, referensi, AGENTS, Workflow, mockup, dan prompt log awal |
| 26 Nov 2026 | Atika mengerjakan W5 (header `permintaan`) dan menyelesaikan W7; Ratu mengerjakan W1, W2 (sebagian), dan W3 |
| 27 Nov 2026 | Dean menyelesaikan W6 (minimum) dan W11 (sebagian); Ibnu menyelesaikan W9 |
| 27 Nov 2026 | PR #1 (Atika) di-merge; Ratu diintegrasikan lewat `960031e` dan PR #3; PR #4 (Ibnu) dan PR #5 (Dean) di-merge |
| 27 Nov 2026 | Hideo menyelesaikan W4 (`kategori` & `barang`) dan W8 (dashboard angka nyata); PR #7 di-merge (`a9266bd`) |
| 27 Nov 2026 | Ibnu memperbaiki regresi `LaporanTest` akibat cast enum `StatusPermintaan`; PR #10 di-merge (`54721eb`) |
| 28 Nov 2026 | PR #11 (Dean) di-merge (`c777645`); Ibnu menulis koreksi atribusi W2 dan catatan keputusan dua peran di branch-nya |
| 29 Nov 2026 | PR #12 (Ibnu) di-merge (`b47740c`): unggah foto barang + koreksi dokumen W2/W7 |
| 29 Nov 2026 | PR #13 (Atika) di-merge (`b560ede`): `detail_permintaan`, relasi barang, pengajuan publik, dan pencarian nama barang |

---

## 7. Sumber dan Tafsiran yang Perlu Diketahui

| Dokumen | Dipakai untuk | Catatan |
| :--- | :--- | :--- |
| `Pembagian Tugas.pdf` | Penanggung jawab W1–W12 | Menetapkan Anggota 1–5 |
| `Checklist Spesifikasi Proyek.pdf` / `.xlsx` | Syarat minimum W1–W12 | Acuan status; W2 resmi masih menulis 3 peran |
| `Use Case dan Struktur Data.pdf` | ERD, relasi, transisi status | Versi lama: hanya Admin berakun; Pengawas ditiadakan; multi-barang disebut opsional |
| `Alur dan Fitur Sistem.pdf` | Alur bisnis | Versi lama: hanya Admin berakun; Pengawas ditiadakan |
| `Laporan Progres Minggu 3 (Final).pdf` + `Diagram Use Case (Final).pdf` | Desain final peran dan use case | 3 aktor: Pengunjung, Admin, Pengawas; 20 use case |
| `Progres 5.pdf` + mockup | Desain UI final | Beranda pengunjung, panel Admin/Pengawas, daftar/tambah pengguna; form pengajuan satu barang |
| `README.md` + kode aktual | Kondisi implementasi | README masih default Laravel; `b560ede` sudah memuat W4/W5/W7/W8/W10 |

**Keputusan yang sudah diambil:**

- **Jumlah peran:** tim memakai **dua peran berakun** (Admin + Pengawas); Pengunjung tanpa akun. Arahan dosen tercatat di prompt log Ibnu Turn 8, tetapi belum ada bukti primer di repo dan checklist resmi masih menulis tiga peran. W11 memakai 3 akun resmi (2 Admin + 1 Pengawas), ditambah akun legacy `test@example.com` yang perlu dibersihkan.

**Kontradiksi/ketidaklengkapan yang masih terbuka:**

1. **Antarmuka publik:** desain final memuat beranda katalog, detail barang, blok "Sudah terambil", cek resi, dan riwayat; implementasi baru memiliki form pengajuan per barang dan halaman kode resi.
2. **Dashboard:** angka ringkasan W8 sudah nyata, tetapi kartu "Dimusnahkan tahun ini" selalu 0 dan panel riwayat per barang masih memakai fallback sampai W6 penuh.
3. **README:** checklist W12 mewajibkan README berisi instalasi dan akun uji; README repo masih bawaan Laravel.
4. **Struktur tabel:** ERD lama memakai tabel `admin` dan kolom `permintaan.nama`; implementasi memakai `users` dengan kolom `role` dan `permintaan.nama_pemohon`.
5. **Jumlah peran:** checklist resmi 3 peran vs implementasi 2 peran berakun; keputusan dosen baru tercatat sebagai arahan di prompt log, belum sebagai dokumen resmi.

---

## 8. Catatan Verifikasi Sweep

- `php artisan test` pada `b560ede`: **155 passed, 2 failed (779 assertions)**.
- Dua kegagalan berasal dari `LaporanTest`: satu karena `Dompdf\Dompdf` tidak ditemukan (PDF), satu karena `Maatwebsite\Excel\Facades\Excel` tidak ditemukan (Excel). Kedua paket ada di `composer.lock` tetapi tidak terpasang di `vendor/` lokal; jalankan `composer install` lalu ulangi suite.
- Test fitur W5/W7/W10 (`DetailPermintaanTest`, `PengajuanTest`, `PermintaanIndexTest`): **19 passed (86 assertions)**.
- Test W4/W8 + unggah foto barang W10 (`KategoriManagementTest`, `BarangManagementTest`, `DashboardSummaryTest`): **17 passed (155 assertions)**; 5 dari 10 test `BarangManagementTest` adalah test unggah foto barang.
- `php artisan route:list --except-vendor` mencatat 37 route; `GET admin/permintaan` hanya memakai middleware `web` (belum `auth`/`role:admin`).

Dokumen ini bersifat pemetaan teknis, bukan penilaian individu. Fokusnya adalah memastikan setiap fitur punya pemilik yang jelas, status checklist tidak dilebih-lebihkan, dan gap terhadap desain final terlihat sebelum pekerjaan berikutnya dimulai.

---

## 9. Urutan Kerja Berikutnya (Kronologis)

Urutan ini disusun berdasarkan dependency dan risiko. Fase 0 bisa dimulai sekarang; fase berikutnya menunggu fase sebelumnya selesai.

### Fase 0 — Quick wins (bisa paralel)

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 0.1 | Amankan route `/admin/permintaan`: pindahkan ke grup `auth + role:admin`, ubah `PermintaanIndexTest` memakai `actingAs` Admin + kasus guest/Pengawas, aktifkan menu `Permintaan` di sidebar | Atika/Maintainer | — | `route:list` menunjukkan `auth,role:admin`; admin 200, pengawas 403, guest redirect; W2 naik ke Selesai |
| 0.2 | Rapikan W5/W7: cek relasi `detail_permintaan` sebelum hapus barang, kembalikan 404 untuk barang tidak tersedia, cegah race `kode_resi` | Atika | — | Test hapus/FK, 404, dan unique/retry hijau |
| 0.3 | Draf README W12: langkah instalasi, `.env.example`, `migrate --seed`, akun uji | Hideo/All | — | README memuat langkah dan akun; final setelah W11 |

### Fase 1 — Core transaction

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 1.1 | W6 penuh: `StatusBarangService`, sinkronisasi status `barang` saat tolak/ambil, migration/model `riwayat_pengambilan`, policy, dan test | Dean | W4/W5 (selesai) | Tolak → barang `tersedia`; ambil → barang `terambil` + riwayat; transisi ilegal ditolak; test hijau |
| 1.2 | W11 data demo: hapus `test@example.com`, tambah `KategoriSeeder`/`BarangSeeder`, isi detail/riwayat, tanggal relatif, perbaiki path file, ketatkan test jumlah akun | Dean | W4/W5/W6 | `migrate --seed`: 3 akun resmi, 5 kategori, ±40 barang, 30 permintaan + detail/riwayat; dashboard/laporan default terisi |

### Fase 2 — Admin panel completeness

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 2.1 | UC-15: viewer KTP/selfie terautentikasi + aksi "Periksa identitas" | Ibnu/Atika | W10, route auth | Admin dapat membuka berkas privat; guest/Pengawas ditolak; test akses |
| 2.2 | UC-17 halaman umur barang, UC-18 riwayat pengambilan, UC-19 persetujuan pemusnahan + policy/menu | Dean | W6 | Halaman/menu aktif; policy berjalan; test |
| 2.3 | Admin Kelola Permintaan: `layouts.panel`, kartu ringkasan, paginasi, menu sidebar aktif | Atika | W7/W8 | Tampilan sesuai mockup; test |

### Fase 3 — Public experience

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 3.1 | Beranda katalog, detail barang, pencarian/filter publik, blok "Sudah terambil" (UC-01–UC-03) | Atika | W4/W5/W10 | Route publik + test; `/` bukan `welcome` default |
| 3.2 | Cek status/resi (UC-06) dan riwayat pengajuan opsional | Atika | W5/W6 | Form cek resi menampilkan status/alasan; test |

### Fase 4 — Finalization

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 4.1 | README W12 final + hardening: `EnsureUserIsActive`, pencabutan sesi saat ganti sandi, rate limit login, ekspor laporan, kolom barang laporan, kartu "dimusnahkan" | Hideo/Ratu/Ibnu/Dean | Semua fase | README lengkap; `php artisan test` hijau setelah `composer install`; `npm run build` sukses |

**Definition of done global:** `php artisan migrate:fresh --seed` menghasilkan data demo lengkap; `php artisan route:list` tidak menunjukkan route admin tanpa `auth/role`; `php artisan test` dan `npm run build` hijau; tidak ada `dd()`/`dump()` atau berkas `.env` yang ikut ter-commit.
