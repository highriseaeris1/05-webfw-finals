# Pemetaan Anggota Tim dan Progres Pekerjaan

Dokumen ini memetakan kelima anggota tim ke tugas wajib masing-masing, lalu merangkum progres yang sudah dikerjakan. Status fitur dinilai terhadap **syarat minimum pada `Checklist Spesifikasi Proyek`**, bukan terhadap kelengkapan desain final. Gap terhadap desain final dan risiko implementasi dicatat terpisah agar tidak tercampur dengan status checklist.

Dokumen ini sudah difact-check ulang pada 29 November 2026 dengan bantuan subagent independen (kode, test, route, seeder, dan `docs/references`). Koreksi dari fact-check sudah diterapkan.

Sumber yang dipakai:

1. **Prompt log** di `docs/prompt-logs/` (permintaan dan konteks yang ditulis anggota).
2. **Riwayat commit** dan **kode aktual** pada branch `dev` di `8bd33b7` (29 November 2026, setelah PR #17), ditambah viewer UC-15 di working tree `devs/ibnu` yang belum di-merge.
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
- `BarangController@destroy` **sudah mengecek** `detailPermintaan()`/`riwayatPengambilan()` dan mengembalikan error bila barang pernah masuk transaksi; potensi 500 dari FK `restrictOnDelete` sudah ditutup (PR #17).
- Pengajuan yang ditolak sekarang mengembalikan `barang.status` ke `tersedia` lewat `StatusPermintaanService` (W6 penuh, PR #17).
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
| W10 | **Selesai** — unggah KTP/KTM dan selfie pada pengajuan publik (disk `local`/private, validasi MIME + maks 2048 KB), unggah foto barang pada CRUD Admin (disk `public`, validasi image/MIME/ukuran/dimensi), serta viewer identitas Admin (UC-15). | KTP/selfie: `63fd943` (Atika); foto barang: `18a2a12`, `c9e07e1`, `13f09d7` (Ibnu); viewer: `BerkasPermintaanController`, `BerkasPermintaanTest` (Ibnu) |

**Catatan penting:**
- W10 adalah hasil gabungan: **Atika** membuat `BerkasPengajuanService` dan validasi KTP/selfie sebagai dependensi W5; **Ibnu** melengkapi unggah foto barang dan viewer identitas Admin (UC-15). TODO di service sudah dibersihkan.
- Validasi `dimensions:min_width=300,min_height=300` hanya berlaku untuk foto barang; KTP/selfie memakai `mimes` + `max`. Foto barang tetap `nullable`.
- **Viewer KTP/selfie sudah ada** melalui `Admin\BerkasPermintaanController` + route `admin.permintaan.berkas.*`; hanya Admin yang dapat membuka berkas privat; data demo tanpa file menampilkan "Berkas tidak tersedia". Viewer dikerjakan di `devs/ibnu` dan menunggu merge ke `dev`.
- Path file contoh di `PermintaanSeeder` sudah sesuai (`pengajuan/identitas/...`, `pengajuan/selfie/...`); factory test masih memakai path dummy `private/...` dan tidak dipakai viewer.
- Laporan W9 merekap tabel `permintaan`; belum ada kolom nama barang/`detail_permintaan`. Data contoh W11 sekarang mencakup transaksi bulan berjalan, sehingga laporan default tidak kosong pada November 2026.
- Paket `Dompdf\Dompdf` dan `Maatwebsite\Excel\Facades\Excel` sudah terpasang; `LaporanTest` lulus di lingkungan ini.
- Pekerjaan masuk `dev` melalui PR #4 (`29b467a`), PR #10 (`54721eb`), dan PR #12 (`b47740c`).

### Anggota 4 — Dean (`devs/dean`)

**Tanggung jawab:** W6 status alur, W11 data contoh.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W6 | **Selesai** — enum `StatusPermintaan`/`StatusBarang`, service transisi dengan `DB::transaction()` + `lockForUpdate()`, sinkronisasi status barang saat ditolak/diambil, riwayat pengambilan, alur pemusnahan, Form Request/controller/route `role:admin`, dan pengujian. | `cbc8765`, `d59f86f`, `StatusPermintaanTest`, `RiwayatPengambilanTest`, `PemusnahanTest`, `UmurBarangTest` |
| W11 | **Selesai** — `UserSeeder` (3 akun resmi: 2 Admin + 1 Pengawas), `KategoriSeeder`, `BarangSeeder`, dan `PermintaanSeeder` (30 transaksi + detail/riwayat, tanggal relatif, path berkas benar); `DatabaseSeeder` memanggil semuanya; `DataContohSeederTest` lulus. | `217ded8`, `d59f86f`, `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, `DataContohSeederTest` |

**Catatan penting:**
- Alur penuh sudah tersambung: penolakan mengembalikan `barang.status` ke `tersedia`; penandaan diambil mengubah barang menjadi `terambil` dan mencatat `riwayat_pengambilan`; pemusnahan barang tua ditangani `PemusnahanController` dengan status `dimusnahkan`.
- `StatusPermintaanService` memakai `DB::transaction()` + `lockForUpdate()` dan efek samping ke barang/riwayat; `UmurBarangController` menangani pemantauan >1/2/3 tahun.
- W11 sudah lengkap: `DatabaseSeeder` memanggil `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, dan `PermintaanSeeder`; tidak ada lagi akun legacy `test@example.com` di seeder.
- `PermintaanSeeder` membuat 30 transaksi dengan detail/riwayat, tanggal relatif termasuk bulan berjalan, dan path foto `pengajuan/identitas|selfie` yang sesuai viewer.
- `DataContohSeederTest` memverifikasi akun, kategori/barang, sebaran status, konsistensi status barang, data bulan berjalan, path berkas, dan idempotensi.
- Pekerjaan W6 penuh/W11 masuk `dev` melalui PR #17 (`8bd33b7`/`d59f86f`).

### Anggota 5 — Hideo Kojima (`devs/hideokojima`)

**Tanggung jawab:** W4 dua data master, W8 dashboard per peran; sekaligus Repository Maintainer.

| Area | Progres | Bukti |
| :--- | :--- | :--- |
| W4 | **Selesai** — migration, model, factory, Form Request validasi Bahasa Indonesia, controller CRUD dengan pencarian/filter/paginasi, route `admin.kategori.*` & `admin.barang.*`, menu sidebar aktif, 6 view Blade, serta feature test `KategoriManagementTest` dan `BarangManagementTest`. `lockForUpdate()` hanya dipakai pada operasi hapus, bukan store/update. | `cb2519e`, `4b3480b`, `KategoriManagementTest`, `BarangManagementTest` |
| W8 | **Selesai** — `DashboardSummaryService` + `DashboardController` menghitung angka nyata dari `barang`, `kategori`, `permintaan`, dan `users` untuk dashboard Admin (4 metrik utama, transaksi hari ini/per status, master & akun) maupun Pengawas (4 metrik utama, ringkasan permintaan, kandidat pemusnahan > 3 tahun, riwayat diambil terbaru). | `088ee68`, `DashboardSummaryService`, `DashboardSummaryTest` |
| Maintainer | **Berjalan** — merge PR #1 (`3f2642e`), integrasi Ratu + penyelesaian konflik rute (`960031e`), PR #3 (`608a65b`), PR #4 (`29b467a`), PR #5 (`4d2dfe8`), PR #6 (`1efca68`), PR #7 (`a9266bd`), PR #10 (`54721eb`), PR #11 (`c777645`), PR #12 (`b47740c`), PR #13 (`b560ede`), PR #17 (`8bd33b7`). | Riwayat merge di `dev` |

**Catatan penting:**
- W4 dan W8 sudah memenuhi checklist dan masuk `dev` melalui PR #7.
- Kartu **"Dimusnahkan tahun ini"** sudah punya alur pemusnahan (PR #17); `DashboardSummaryService` masih memakai `barang.created_at`, jadi angkanya perlu diselaraskan dengan tanggal pemusnahan/riwayat.
- `DashboardSummaryService` masih memakai `barang.created_at` untuk `dimusnahkanTahunIni` dan `permintaan` berstatus `diambil` untuk `riwayatDiambilTerbaru`; alur W6 penuh sudah ada, tetapi ringkasan ini perlu diselaraskan.
- W4 sudah masuk `dev`; W11 dan W6 penuh menyusul lewat PR #17 (`8bd33b7`/`d59f86f`).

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
| W6 | Status alur | Anggota 4 (Dean) | **Selesai** | Alur permintaan + status barang, riwayat pengambilan, pemusnahan, pemantauan umur; test |
| W7 | Pencarian, filter, paginasi | Anggota 1 (Atika) | **Selesai** | Pencarian kode resi/pemohon/nama barang, filter status/tanggal, paginasi; route belum diproteksi dan menu sidebar masih disabled |
| W8 | Dashboard per peran | Anggota 5 (Hideo) | **Selesai** | Angka nyata transaksi, master, dan akun; kartu "dimusnahkan" masih memakai `created_at` |
| W9 | Laporan | Anggota 3 (Ibnu) | **Selesai** | Rekap periode + PDF + Excel; lingkup data masih `permintaan` |
| W10 | Unggah berkas | Anggota 3 (Ibnu) + Atika | **Selesai** | KTP/selfie private + viewer identitas (Atika/Ibnu) + foto barang public (Ibnu); validasi MIME/ukuran/dimensi; test |
| W11 | Data contoh | Anggota 4 (Dean) | **Selesai** | 3 akun resmi, kategori/barang, 30 transaksi + detail/riwayat, tanggal relatif, path berkas benar; test seeder |
| W12 | Repositori dan README | Seluruh anggota | **Belum memenuhi** | Riwayat Git bertahap; README masih default Laravel, belum memuat instalasi + akun uji |

---

## 5. Yang Masih Kurang: Gap dan Risiko

Status checklist di atas tidak sama dengan kelengkapan produk akhir. Ringkasan yang masih kurang:

| # | Area | Yang kurang | Dampak | PIC |
| :--- | :--- | :--- | :--- | :--- |
| 1 | W2/W7 | Route `/admin/permintaan` belum memakai `auth + role:admin`; test masih memanggil route sebagai guest | PII/kode resi bocor; W2 belum bisa disebut Selesai | Atika/Maintainer |
| 2 | UC-14 | Menu Permintaan masih disabled; halaman masih standalone dan belum punya kartu ringkasan | Modul tidak reachable dari panel dan belum sesuai mockup | Atika |
| 3 | UC-01–03 | Beranda katalog, detail barang, pencarian publik, dan blok "Sudah terambil" belum ada | Pengunjung tidak bisa menemukan barang | Atika |
| 4 | UC-06 | Cek status/resi belum ada | Pemohon tidak bisa melacak status pengajuan | Atika |
| 5 | W12 | README masih default Laravel | Checklist W12 belum memenuhi | Hideo/All |
| 6 | Hardening | `EnsureUserIsActive`, pencabutan sesi saat ganti sandi, rate limit login, race kode resi, 404 barang tidak tersedia, kartu "dimusnahkan" memakai `created_at` | Risiko keamanan dan operasional | Ratu/Hideo/Dean/Ibnu |

Rincian gap dan risiko ada di bawah ini.

### Gap terhadap Desain Final

Gap yang masih terbuka:

1. **Beranda publik dan katalog barang (UC-01–UC-03) belum ada.** `/` masih merender `welcome.blade.php` bawaan Laravel; belum ada daftar barang `tersedia`, blok "Sudah terambil", pencarian/filter publik, atau halaman detail barang. Form pengajuan hanya bisa dibuka lewat URL langsung `/barang/{barang}/ajukan`.
2. **Cek status/resi (UC-06) belum ada.** Halaman `pengajuan/berhasil` menampilkan kode resi, tetapi tidak ada route untuk mengecek status berdasarkan kode resi. Catatan: "Riwayat Permintaan Anda" hanya ada di dokumen `Use Case dan Struktur Data` versi lama, bukan di diagram final 20 use case.
3. **Modul Kelola Permintaan belum reachable dari sidebar.** Menu `Permintaan` masih disabled, sehingga Admin harus mengetik URL. Halaman juga masih HTML standalone dengan CSS inline, belum memakai `layouts.panel`, dan belum menampilkan kartu ringkasan; aksi **"Periksa identitas"** sudah ditambahkan dan viewer UC-15 sudah berfungsi.
4. **Halaman publik juga masih standalone.** `pengajuan/create.blade.php` dan `pengajuan/berhasil.blade.php` memakai `<!DOCTYPE html>` + CSS inline, belum mengikuti sistem desain panel; mockup menempatkan form dan kode resi langsung di beranda.
5. **Pengajuan multi-barang bukan gap desain final.** Mockup final menampilkan satu pilihan barang; kemampuan multi-barang hanya muncul di `Use Case dan Struktur Data` versi lama. Struktur `detail_permintaan` sudah mendukung one-to-many, tetapi form multi-barang belum dibuat dan sifatnya opsional.
6. **README W12 belum memenuhi checklist.** `README.md` masih templat Laravel; belum ada panduan instalasi proyek dan daftar akun uji.

### Risiko Implementasi dan Keamanan

1. **Route `/admin/permintaan` terbuka.** Route W7 masih di luar middleware `auth` dan `role:admin`; siapa pun yang mengetik URL bisa melihat nama pemohon, kode resi, nomor permintaan, status, dan barang. `PermintaanIndexTest` juga masih memanggil route tanpa `actingAs`, sehingga test bergantung pada celah ini; `IndexPermintaanRequest::authorize()` masih `true`.
2. **Hardening sesi dan login.** `EnsureUserIsActive` belum ada; sesi akun nonaktif tetap bisa memakai panel sampai logout. Perubahan kata sandi tidak mencabut sesi lain. Login belum memiliki rate limiting.
3. **Race condition kode resi.** `KodePermintaanGenerator` hanya mengunci baris terakhir; saat belum ada baris untuk tanggal tersebut, dua pengajuan pertama bisa memperoleh kode yang sama dan bentrok di unique index.
4. **Barang tidak tersedia masih menampilkan form.** `GET /barang/{barang}/ajukan` mengembalikan 200 dengan peringatan, bukan 404, sehingga detail barang yang sudah diambil masih bisa diintip lewat ID.
5. **Kartu "Dimusnahkan tahun ini" memakai `barang.created_at`.** Alur pemusnahan sudah ada (PR #17), tetapi ringkasan belum memakai tanggal pemusnahan/riwayat; perlu diselaraskan.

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
| 29 Nov 2026 | PR #17 (Dean) di-merge (`8bd33b7`): W6 penuh (status barang/riwayat/pemusnahan/umur) dan W11 data contoh lengkap |
| 29 Nov 2026 | Ibnu menambahkan viewer identitas (UC-15) + aksi "Periksa identitas" di branch `devs/ibnu` (menunggu merge); Phase 2 2.1 selesai |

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

- **Jumlah peran:** tim memakai **dua peran berakun** (Admin + Pengawas); Pengunjung tanpa akun. Arahan dosen tercatat di prompt log Ibnu Turn 8, tetapi belum ada bukti primer di repo dan checklist resmi masih menulis tiga peran. W11 memakai 3 akun resmi (2 Admin + 1 Pengawas).

**Kontradiksi/ketidaklengkapan yang masih terbuka:**

1. **Antarmuka publik:** desain final memuat beranda katalog, detail barang, blok "Sudah terambil", cek resi, dan riwayat; implementasi baru memiliki form pengajuan per barang dan halaman kode resi.
2. **Dashboard:** angka ringkasan W8 sudah nyata; kartu "Dimusnahkan tahun ini" masih memakai `barang.created_at`, dan panel riwayat sudah memakai data riwayat W6 penuh; perlu verifikasi akhir.
3. **README:** checklist W12 mewajibkan README berisi instalasi dan akun uji; README repo masih bawaan Laravel.
4. **Struktur tabel:** ERD lama memakai tabel `admin` dan kolom `permintaan.nama`; implementasi memakai `users` dengan kolom `role` dan `permintaan.nama_pemohon`.
5. **Jumlah peran:** checklist resmi 3 peran vs implementasi 2 peran berakun; keputusan dosen baru tercatat sebagai arahan di prompt log, belum sebagai dokumen resmi.

---

## 8. Catatan Verifikasi Sweep

- `php artisan test` setelah merge PR #17 + viewer: **182 passed (906 assertions)**.
- `BerkasPermintaanTest` (viewer UC-15): **6 passed (25 assertions)**; `BarangManagementTest` (foto barang): **10 passed (86 assertions)**.
- Paket `Dompdf\Dompdf` dan `Maatwebsite\Excel\Facades\Excel` sudah terpasang; `LaporanTest` lulus.
- Route `admin.permintaan.berkas.*` terdaftar; `GET admin/permintaan` masih hanya memakai middleware `web` (belum `auth`/`role:admin`).

Dokumen ini bersifat pemetaan teknis, bukan penilaian individu. Fokusnya adalah memastikan setiap fitur punya pemilik yang jelas, status checklist tidak dilebih-lebihkan, dan gap terhadap desain final terlihat sebelum pekerjaan berikutnya dimulai.

---

## 9. Urutan Kerja Berikutnya (Kronologis)

Urutan ini disusun berdasarkan dependency dan risiko. Fase 0 bisa dimulai sekarang; fase berikutnya menunggu fase sebelumnya selesai.

### Fase 0 — Quick wins (bisa paralel)

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 0.1 | Amankan route `/admin/permintaan`: pindahkan ke grup `auth + role:admin`, ubah `PermintaanIndexTest` memakai `actingAs` Admin + kasus guest/Pengawas, aktifkan menu `Permintaan` di sidebar | Atika/Maintainer | — | `route:list` menunjukkan `auth,role:admin`; admin 200, pengawas 403, guest redirect; W2 naik ke Selesai |
| 0.2 | Rapikan W5/W7: kembalikan 404 untuk barang tidak tersedia dan cegah race `kode_resi` (guard hapus barang sudah ditutup di PR #17) | Atika | — | Test 404 dan unique/retry hijau |
| 0.3 | Draf README W12: langkah instalasi, `.env.example`, `migrate --seed`, akun uji | Hideo/All | — | README memuat langkah dan akun; final setelah W11 |

### Fase 1 — Core transaction

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 1.1 | **Selesai** — W6 penuh: sinkronisasi status `barang` saat tolak/ambil, `riwayat_pengambilan`, pemusnahan, dan pemantauan umur | Dean | W4/W5 | Tolak → barang `tersedia`; ambil → barang `terambil` + riwayat; `PemusnahanTest`/`UmurBarangTest` hijau |
| 1.2 | **Selesai** — W11 data demo: 3 akun, kategori/barang, 30 transaksi + detail/riwayat, tanggal relatif, path berkas benar | Dean | W4/W5/W6 | `DataContohSeederTest` hijau; dashboard/laporan default terisi |

### Fase 2 — Admin panel completeness

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 2.1 | **Selesai (di `devs/ibnu`, menunggu merge)** — UC-15: viewer KTP/selfie terautentikasi + aksi "Periksa identitas" | Ibnu | W10, route auth | `BerkasPermintaanTest`: Admin 200, guest redirect, Pengawas 403; berkas privat |
| 2.2 | **Selesai** — UC-17 halaman umur barang, UC-18 riwayat pengambilan, UC-19 persetujuan pemusnahan | Dean | W6 | `UmurBarangTest`/`RiwayatPengambilanTest`/`PemusnahanTest` hijau |
| 2.3 | Admin Kelola Permintaan: `layouts.panel`, kartu ringkasan, paginasi, menu sidebar aktif | Atika | W7/W8 | Tampilan sesuai mockup; test |

### Fase 3 — Public experience

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 3.1 | Beranda katalog, detail barang, pencarian/filter publik, blok "Sudah terambil" (UC-01–UC-03) | Atika | W4/W5/W10 | Route publik + test; `/` bukan `welcome` default |
| 3.2 | Cek status/resi (UC-06) dan riwayat pengajuan opsional | Atika | W5/W6 | Form cek resi menampilkan status/alasan; test |

### Fase 4 — Finalization

| Urutan | Pekerjaan | PIC | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- |
| 4.1 | README W12 final + hardening: `EnsureUserIsActive`, pencabutan sesi saat ganti sandi, rate limit login, kolom barang laporan, kartu "dimusnahkan" (`created_at`) | Hideo/Ratu/Ibnu/Dean | Semua fase | README lengkap; `php artisan test` hijau; `npm run build` sukses |

**Definition of done global:** `php artisan migrate:fresh --seed` menghasilkan data demo lengkap; `php artisan route:list` tidak menunjukkan route admin tanpa `auth/role`; `php artisan test` dan `npm run build` hijau; tidak ada `dd()`/`dump()` atau berkas `.env` yang ikut ter-commit.
