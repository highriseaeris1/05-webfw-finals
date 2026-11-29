# Pemetaan Anggota Tim dan Progres Pekerjaan

Dokumen ini memetakan kelima anggota tim ke tugas wajib masing-masing, lalu merangkum progres yang sudah dikerjakan. Status fitur dinilai terhadap **syarat minimum pada `Checklist Spesifikasi Proyek`**, bukan terhadap kelengkapan desain final. Gap terhadap desain final dan risiko implementasi dicatat terpisah agar tidak tercampur dengan status checklist.

Dokumen ini sudah difact-check ulang dan diperbarui setelah `origin/dev` digabungkan ke `devs/hideokojima` pada 29 November 2026.

Sumber yang dipakai:

1. **Prompt log** di `docs/prompt-logs/` (permintaan dan konteks yang ditulis anggota).
2. **Riwayat commit** dan **kode aktual** pada `origin/dev` di `a398fd9` (29 November 2026), yang hasil merge-nya ada di working tree `devs/hideokojima`, ditambah perubahan lokal W5, hardening sesi/login, dan layout publik.
3. **`Pembagian Tugas.pdf`** untuk penanggung jawab W1–W12.
4. **`Checklist Spesifikasi Proyek.pdf`** dan `Checklist Spesifikasi.xlsx` untuk syarat minimum.
5. **`Use Case dan Struktur Data.pdf`** untuk ERD, relasi, dan transisi status.
6. **`Alur dan Fitur Sistem.pdf`** untuk alur bisnis.
7. **`Laporan Progres Minggu 3 (Final).pdf`**, **`Diagram Use Case (Final).pdf`**, **`Progres 5.pdf`**, dan mockup untuk desain final.
8. **`README.md`** dan kode aplikasi untuk kondisi implementasi sebenarnya.

Catatan rujukan: branch `dev` lokal sudah di `a398fd9` (sama dengan `origin/dev`). `devs/hideokojima` berada di `37374b3`; hasil merge `a398fd9` dan perubahan W5/hardening/UI disimpan sebagai perubahan working tree yang belum di-commit. Tidak ada commit baru atau push yang dijalankan.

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
| **Ibnu** | Prompt log `20261127_142756_ibnu_097926d8.md` meminta *"Implementasi fitur laporan"* (W9) dan kemudian menangani unggah foto barang serta viewer identitas (W10). W9 dan W10 adalah milik Anggota 3. Commit author: `Noot002`. |
| **Dean** | Prompt log `20261125_140339_dean_room-38f08569.md` menyebut *"tugasku di sini sebagai anggota ke 4"* dan merencanakan W6 (status alur) + W11 (data contoh). Commit author: `Redwinter666`. |
| **Hideo Kojima** | Satu-satunya anggota resmi yang tersisa setelah empat di atas terpetakan, sehingga memegang Anggota 5 (W4 + W8). Diperkuat oleh perannya sebagai maintainer: merge PR #1, #3, #4, #5, #6, #7, #10, #11, #12, #13, #14, #17, #19, #20 dan penyelesaian konflik rute. Commit author: `highriseaeris1` / `Hideo Kojima`. |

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
| W7 | **Selesai** — pencarian `kode_resi`, `nama_pemohon`, dan `nama_barang` lewat `detailPermintaan.barang`; filter status/tanggal; paginasi 10 + `withQueryString()`; route sudah diproteksi `auth + role:admin`, menu sidebar aktif, dan tampilan memakai `layouts.panel` + kartu ringkasan. | `e1f75e5`, `0789105`, `63fd943`, `PermintaanIndexTest`, `16232a2`, `97a92d8` |

**Catatan penting:**
- Relasi ke data master terjadi **lewat `detail_permintaan.barang_id`**; tabel `permintaan` sendiri tidak punya FK langsung ke `barang`/`kategori`. Ini memenuhi W5 secara literal, tetapi `detail_permintaan` masih berupa pivot dua kolom tanpa status/quantity.
- Form pengajuan publik saat ini melayani **satu barang per pengajuan**. Struktur `detail_permintaan` sudah one-to-many, tetapi formulir multi-barang belum dibuat; mockup final juga menampilkan satu pilihan barang, jadi multi-barang lebih tepat dicatat sebagai fitur opsional dari dokumen use case lama, bukan gap desain final.
- `BarangController@destroy` sudah mengecek `detailPermintaan()`/`riwayatPengambilan()`; potensi 500 dari FK `restrictOnDelete` sudah ditutup (`BarangDeleteGuardTest`).
- Pengajuan yang ditolak mengembalikan `barang.status` ke `tersedia` lewat `StatusPermintaanService`.
- Generator `kode_resi`/`nomor_permintaan` sekarang memakai tabel `kode_permintaan_sequences` + `lockForUpdate()`; dua pengajuan pertama pada tanggal yang sama tidak lagi memperoleh kode yang sama. `GET /barang/{barang}/ajukan` sekarang mengembalikan **404** untuk barang yang tidak tersedia. Test: `KodePermintaanGeneratorTest`, `PengajuanTest`.
- Halaman publik (`beranda`, detail, form pengajuan, kode resi, cek status) sekarang memakai `layouts.public`; CSS halaman tetap dipertahankan lewat `@push('styles')`.
- Pekerjaan W5/W7 masuk `dev` melalui PR #1, PR #13, dan PR #20 (`a398fd9`).

### Anggota 2 — Ratu (`devs/ratu`)

**Tanggung jawab:** W1 login/logout, W2 peran pengguna (2 peran berakun sesuai keputusan tim), W3 kelola pengguna.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W1 | **Selesai** — login via email/username, logout, ubah kata sandi, session regeneration, akun nonaktif ditolak, feature test lengkap. | `3062478`, `3ace82b`, `ec207a2`, `9a6ebeb`, `28cc110`, `e12327a` |
| W2 | **Selesai (2 peran)** — middleware `role`, halaman 403, dashboard dan menu terpisah Admin/Pengawas, seluruh route admin/pengawas dilindungi `auth + role:...`, dan test guest/Pengawas tersedia. Route `/admin/permintaan` sudah masuk grup admin dan `PermintaanIndexTest` memakai `actingAs`. | `4cfc44b`, `42c2e66`, `be0df1b`, `AccessControlTest`, `PermintaanIndexTest`, `16232a2` |
| W3 | **Selesai** — daftar + pencarian pengguna, tambah pengguna, edit pengguna, aktif/nonaktifkan, aturan minimal satu Admin aktif, dan pengujian akses. | `fd5997e`, `4e8482d`, `b6858a4`, `67c7ddc`, `e12327a` |

**Catatan penting:**
- Keputusan dua peran mengacu ke arahan dosen yang dicatat di prompt log Ibnu Turn 8; checklist resmi masih menyebut tiga peran, jadi bukti pendukung perlu dilampirkan.
- `EnsureUserIsActive` sudah ditambahkan dan dipasang pada grup `auth`, `admin`, serta `pengawas`; sesi akun yang dinonaktifkan langsung diputus dan diarahkan ke login.
- `AuthenticateSession` + `Auth::logoutOtherDevices()` sudah aktif; sesi lain tercabut setelah kata sandi diubah. `POST /login` dibatasi `throttle:5,1` dan sudah diuji.
- Sidebar Admin/Pengawas sekarang aktif seluruhnya (Permintaan, Barang, Kategori, Umur barang, Riwayat, Pengguna, Pemusnahan, Laporan).
- Pekerjaan masuk `dev` melalui integrasi `960031e` dan PR #3 (`608a65b`).

### Anggota 3 — Ibnu (`devs/ibnu`)

**Tanggung jawab:** W9 laporan, W10 unggah berkas.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W9 | **Selesai** — halaman laporan Pengawas per periode, ringkasan status, tabel rincian, ekspor PDF (DomPDF) dan Excel (Maatwebsite), feature test; tampilan/ekspor sudah menyesuaikan cast enum `StatusPermintaan`. | `9f32662`, `0eb2fe0`, `735d48a`, `LaporanTest` |
| W10 | **Selesai** — unggah KTP/KTM dan selfie pada pengajuan publik (disk `local`/private, validasi MIME + maks 2048 KB), unggah foto barang pada CRUD Admin (disk `public`, validasi image/MIME/ukuran/dimensi), serta viewer identitas Admin (UC-15). | KTP/selfie: `63fd943` (Atika); foto barang: `18a2a12`, `c9e07e1`, `13f09d7` (Ibnu); viewer: `ab081cc`, `468bc54`, `BerkasPermintaanController`, `BerkasPermintaanTest` (Ibnu) |

**Catatan penting:**
- W10 adalah hasil gabungan: **Atika** membuat `BerkasPengajuanService` dan validasi KTP/selfie sebagai dependensi W5; **Ibnu** melengkapi unggah foto barang dan viewer identitas Admin (UC-15). TODO di service sudah dibersihkan.
- Validasi `dimensions:min_width=300,min_height=300` hanya berlaku untuk foto barang; KTP/selfie memakai `mimes` + `max`. Foto barang tetap `nullable`.
- Viewer KTP/selfie sudah ada melalui `Admin\BerkasPermintaanController` + route `admin.permintaan.berkas.*`; hanya Admin yang dapat membuka berkas privat. Data demo tanpa file menampilkan "Berkas tidak tersedia".
- Path file contoh di `PermintaanSeeder` sudah sesuai (`pengajuan/identitas/...`, `pengajuan/selfie/...`).
- **Sisa gap:** laporan W9 belum menampilkan kolom nama barang/`detail_permintaan`; lingkupnya masih header `permintaan`. Ekspor PDF/Excel juga membutuhkan `composer install` karena `vendor/` di lingkungan sweep belum memuat Dompdf/Maatwebsite.
- Pekerjaan masuk `dev` melalui PR #4 (`29b467a`), PR #10 (`54721eb`), PR #12 (`b47740c`), dan PR #19 (`e4c6eab`).

### Anggota 4 — Dean (`devs/dean`)

**Tanggung jawab:** W6 status alur, W11 data contoh.

| Fitur | Progres | Bukti |
| :--- | :--- | :--- |
| W6 | **Selesai** — enum `StatusPermintaan`/`StatusBarang`, service transisi dengan `DB::transaction()` + `lockForUpdate()`, sinkronisasi status barang saat ditolak/diambil, riwayat pengambilan, alur pemusnahan, Form Request/controller/route `role:admin`, dan pengujian. | `cbc8765`, `d59f86f`, `StatusPermintaanTest`, `RiwayatPengambilanTest`, `PemusnahanTest`, `UmurBarangTest` |
| W11 | **Selesai** — `UserSeeder` (3 akun resmi: 2 Admin + 1 Pengawas), `KategoriSeeder`, `BarangSeeder`, dan `PermintaanSeeder` (30 transaksi + detail/riwayat, tanggal relatif, path berkas benar); `DatabaseSeeder` memanggil semuanya; `DataContohSeederTest` lulus. | `217ded8`, `d59f86f`, `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, `DataContohSeederTest` |

**Catatan penting:**
- Alur penuh sudah tersambung: penolakan mengembalikan `barang.status` ke `tersedia`; penandaan diambil mengubah barang menjadi `terambil` dan mencatat `riwayat_pengambilan`; pemusnahan barang tua ditangani `PemusnahanController` dengan status `dimusnahkan`.
- `StatusPermintaanService` memakai `DB::transaction()` + `lockForUpdate()` dan efek samping ke barang/riwayat; `UmurBarangController` menangani pemantauan >1/2/3 tahun.
- W11 sudah lengkap: `DatabaseSeeder` memanggil `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, dan `PermintaanSeeder`; tidak ada lagi akun legacy `test@example.com`.
- `PermintaanSeeder` membuat 30 transaksi dengan detail/riwayat, tanggal relatif termasuk bulan berjalan, dan path foto `pengajuan/identitas|selfie` yang sesuai viewer.
- `DataContohSeederTest` memverifikasi akun, kategori/barang, sebaran status, konsistensi status barang, data bulan berjalan, path berkas, dan idempotensi.
- Pekerjaan W6 penuh/W11 masuk `dev` melalui PR #17 (`8bd33b7`).

### Anggota 5 — Hideo Kojima (`devs/hideokojima`)

**Tanggung jawab:** W4 dua data master, W8 dashboard per peran; sekaligus Repository Maintainer.

| Area | Progres | Bukti |
| :--- | :--- | :--- |
| W4 | **Selesai** — migration, model, factory, Form Request validasi Bahasa Indonesia, controller CRUD dengan pencarian/filter/paginasi, route `admin.kategori.*` & `admin.barang.*`, menu sidebar aktif, 6 view Blade, serta feature test `KategoriManagementTest` dan `BarangManagementTest`. `lockForUpdate()` hanya dipakai pada operasi hapus, bukan store/update. | `cb2519e`, `4b3480b`, `KategoriManagementTest`, `BarangManagementTest` |
| W8 | **Selesai** — `DashboardSummaryService` + `DashboardController` menghitung angka nyata dari `barang`, `kategori`, `permintaan`, `users`, `UsulanPemusnahan`, dan `RiwayatPengambilan` untuk dashboard Admin maupun Pengawas. Kartu "Dimusnahkan tahun ini" memakai `UsulanPemusnahan` berstatus disetujui dan `tanggal_keputusan`; panel riwayat memakai `RiwayatPengambilan`. | `088ee68`, `DashboardSummaryService`, `DashboardSummaryTest` |
| Maintainer | **Berjalan** — merge PR #1 (`3f2642e`), integrasi Ratu + penyelesaian konflik rute (`960031e`), PR #3 (`608a65b`), PR #4 (`29b467a`), PR #5 (`4d2dfe8`), PR #6 (`1efca68`), PR #7 (`a9266bd`), PR #10 (`54721eb`), PR #11 (`c777645`), PR #12 (`b47740c`), PR #13 (`b560ede`), PR #14 (`8b60351`), PR #17 (`8bd33b7`), PR #19 (`e4c6eab`), PR #20 (`a398fd9`). | Riwayat merge di `dev` |

**Catatan penting:**
- W4 dan W8 sudah memenuhi checklist dan masuk `dev` melalui PR #7; W8 dilengkapi lagi setelah W6/W11 lewat PR #17.
- W4 sudah masuk `dev`; W11 dan W6 penuh menyusul lewat PR #17. W10 viewer dan UI publik/Admin menyusul lewat PR #19/#20.
- Sisa pekerjaan Hideo saat ini adalah **README W12**, review/merge PR, dan verifikasi akhir sebelum `dev`/`main`.

---

## 4. Status Fitur Wajib (W1–W12)

Status di bawah mengacu pada syarat minimum `Checklist Spesifikasi Proyek`, bukan pada kelengkapan desain final.

| Kode | Fitur | Penanggung Jawab | Status | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| W1 | Login dan logout | Anggota 2 (Ratu) | **Selesai** | Email/username + password hash, logout, ubah kata sandi, pengujian; sesi lain dicabut saat ganti sandi; login dibatasi throttle |
| W2 | Tiga peran pengguna (dijalankan sebagai 2 peran berakun) | Anggota 2 (Ratu) | **Selesai (2 peran)** | Middleware, menu, 403, dan seluruh route admin/pengawas sudah diproteksi; test guest/Pengawas tersedia |
| W3 | Kelola pengguna | Anggota 2 (Ratu) | **Selesai** | Tambah, edit, nonaktifkan, tentukan peran, minimal satu Admin aktif |
| W4 | Dua data master | Anggota 5 (Hideo) | **Selesai** | CRUD `kategori` & `barang`, migration, model, Form Request, test; locking hanya pada hapus |
| W5 | Satu transaksi berelasi | Anggota 1 (Atika) | **Selesai** | Header + detail `permintaan`, relasi ke `barang` via detail, pengajuan publik, test |
| W6 | Status alur | Anggota 4 (Dean) | **Selesai** | Alur permintaan + status barang, riwayat pengambilan, pemusnahan, pemantauan umur; test |
| W7 | Pencarian, filter, paginasi | Anggota 1 (Atika) | **Selesai** | Pencarian kode resi/pemohon/nama barang, filter status/tanggal, paginasi, route terproteksi, menu aktif |
| W8 | Dashboard per peran | Anggota 5 (Hideo) | **Selesai** | Angka nyata transaksi, master, akun, pemusnahan, dan riwayat pengambilan |
| W9 | Laporan | Anggota 3 (Ibnu) | **Selesai** | Rekap periode + PDF + Excel; lingkup data masih header `permintaan` (belum ada kolom barang) |
| W10 | Unggah berkas | Anggota 3 (Ibnu) + Atika | **Selesai** | KTP/selfie private + viewer identitas (Atika/Ibnu) + foto barang public (Ibnu); validasi MIME/ukuran/dimensi; test |
| W11 | Data contoh | Anggota 4 (Dean) | **Selesai** | 3 akun resmi, kategori/barang, 30 transaksi + detail/riwayat, tanggal relatif, path berkas benar; test seeder |
| W12 | Repositori dan README | Seluruh anggota | **Belum memenuhi** | Riwayat Git bertahap; README masih default Laravel, belum memuat instalasi + akun uji |

---

## 5. Yang Masih Kurang: Gap dan Risiko

Status checklist di atas tidak sama dengan kelengkapan produk akhir. Ringkasan yang masih kurang:

| # | Area | Yang kurang | Dampak | PIC |
| :--- | :--- | :--- | :--- | :--- |
| 1 | W12 | README masih default Laravel | Checklist W12 belum memenuhi | Hideo/All |
| 2 | W9 | Kolom nama barang/`detail_permintaan` belum ada di laporan; ekspor butuh `composer install` | Laporan belum menunjukkan barang yang diambil | Ibnu |
| 3 | Demo viewer | Seeder menulis path berkas contoh, tetapi file fisik contoh tidak disertakan | "Periksa identitas" menampilkan "Berkas tidak tersedia" pada data demo | Dean |
| 4 | Dokumentasi peran | Checklist resmi masih 3 peran; keputusan dosen 2 peran baru berupa arahan di prompt log | Perlu bukti pendukung saat presentasi | Hideo/All |
| 5 | Polish visual | Layout bersama sudah dipakai; detail spacing/warna masih bisa diseragamkan dengan mockup | Tidak memblokir fungsi, hanya kerapian tampilan | Atika |

Rincian gap dan risiko ada di bawah ini.

### Gap terhadap Desain Final

1. **Laporan W9 belum menampilkan nama barang.** Tabel dan ekspor masih berisi header `permintaan`; `detail_permintaan.barang` belum di-join, sehingga laporan tidak bisa menunjukkan barang yang diambil.
2. **README W12** masih templat Laravel; belum ada panduan instalasi proyek dan daftar akun uji.
3. **Berkas contoh viewer identitas belum disertakan.** Seeder menulis path yang benar, tetapi file fisik contoh tidak ada; halaman "Periksa identitas" menampilkan "Berkas tidak tersedia" pada data demo.
4. **Pengajuan multi-barang bukan gap desain final.** Mockup final menampilkan satu pilihan barang; kemampuan multi-barang hanya muncul di `Use Case dan Struktur Data` versi lama. Struktur `detail_permintaan` sudah mendukung one-to-many, tetapi form multi-barang belum dibuat dan sifatnya opsional.
5. **Polish visual opsional.** Layout bersama (`layouts.public`/`layouts.panel`) sudah dipakai; detail spacing/warna masih bisa diseragamkan dengan mockup.

### Risiko Implementasi dan Keamanan

1. **Ekspor laporan di lingkungan sweep.** `Dompdf\Dompdf` dan `Maatwebsite\Excel\Facades\Excel` tidak ada di `vendor/` lokal; keduanya ada di `composer.lock`. Jalankan `composer install` sebelum menilai `LaporanTest`.
2. **Bukti keputusan dua peran.** Checklist resmi masih menulis tiga peran; keputusan dosen belum berupa dokumen resmi di repo.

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
| 29 Nov 2026 | PR #14 (Hideo) di-merge (`8b60351`): audit pekerjaan, fact-check dokumen, pembaruan pemetaan dan TODO |
| 29 Nov 2026 | PR #17 (Dean) di-merge (`8bd33b7`): W6 penuh (status barang/riwayat/pemusnahan/umur) dan W11 data contoh lengkap |
| 29 Nov 2026 | PR #19 (Ibnu) di-merge (`e4c6eab`): viewer identitas UC-15 + test |
| 29 Nov 2026 | PR #20 (Atika) di-merge (`a398fd9`): proteksi route Admin, beranda publik, detail barang, cek resi, dan UI pengelolaan permintaan |
| 29 Nov 2026 | `origin/dev` (`a398fd9`) digabungkan ke working tree `devs/hideokojima`; merge commit dibatalkan, perubahan belum di-commit |
| 29 Nov 2026 | Perubahan lokal selesai: W5 404/race, hardening sesi/login, dan layout publik/Admin (belum di-commit) |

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
| `README.md` + kode aktual | Kondisi implementasi | README masih default Laravel; `a398fd9` + perubahan lokal memuat W4–W11, hardening, dan layout publik |

**Keputusan yang sudah diambil:**

- **Jumlah peran:** tim memakai **dua peran berakun** (Admin + Pengawas); Pengunjung tanpa akun. Arahan dosen tercatat di prompt log Ibnu Turn 8, tetapi belum ada bukti primer di repo dan checklist resmi masih menulis tiga peran. W11 memakai 3 akun resmi (2 Admin + 1 Pengawas).

**Kontradiksi/ketidaklengkapan yang masih terbuka:**

1. **Laporan:** W9 sudah memenuhi minimum, tetapi belum menampilkan nama barang.
2. **README:** checklist W12 mewajibkan README berisi instalasi dan akun uji; README repo masih bawaan Laravel.
3. **Struktur tabel:** ERD lama memakai tabel `admin` dan kolom `permintaan.nama`; implementasi memakai `users` dengan kolom `role` dan `permintaan.nama_pemohon`.
4. **Jumlah peran:** checklist resmi 3 peran vs implementasi 2 peran berakun; keputusan dosen baru tercatat sebagai arahan di prompt log, belum sebagai dokumen resmi.

---

## 8. Catatan Verifikasi Sweep

- `php artisan test` pada working tree setelah W5/hardening/UI: **204 passed, 2 failed (973 assertions)**.
- Dua kegagalan berasal dari `LaporanTest`: satu karena `Dompdf\Dompdf` tidak ditemukan (PDF), satu karena `Maatwebsite\Excel\Facades\Excel` tidak ditemukan (Excel). Kedua paket ada di `composer.lock` tetapi tidak terpasang di `vendor/` lokal; jalankan `composer install` lalu ulangi suite.
- `php artisan route:list --path=admin/permintaan -v` menunjukkan `GET admin/permintaan` memakai `web`, `auth`, `active`, dan `role:admin`. `POST /login` memakai `web`, `guest`, dan `throttle:5,1`.
- Test baru: `KodePermintaanGeneratorTest` (sequence kode), `PengajuanTest` (404 barang tidak tersedia), `EnsureUserIsActiveTest`, `LoginTest` (throttle 429), `PasswordUpdateTest` (sesi lama diputus).
- Route publik `/` sekarang `beranda` (`BerandaController@index`), ditambah `/barang/{barang}`, `/cek-status`, dan route pemusnahan/umur/riwayat.
- `PermintaanIndexTest` sudah memakai `actingAs` Admin serta menguji guest redirect dan Pengawas 403.
- `BarangDeleteGuardTest`, `BerandaTest`, `CekStatusTest`, `BerkasPermintaanTest`, `UmurBarangTest`, `RiwayatPengambilanTest`, dan `PemusnahanTest` sudah tersedia.
- `vendor/bin/pint --test` untuk 13 berkas yang diubah: **PASS**.

---

## 9. Urutan Kerja Berikutnya (Kronologis)

Bagian ini adalah urutan eksekusi yang disarankan. Satu langkah diselesaikan dan di-review sebelum langkah berikutnya dimulai, kecuali ditandai "bisa paralel".

### 9.1 Ringkasan eksekusi

1. **Hideo** — tulis README W12 (instalasi, `.env.example`, `migrate --seed`, akun uji) dan verifikasi akhir. **Review:** seluruh anggota.
2. **Ibnu** — tambahkan kolom nama barang pada laporan W9 dan verifikasi ekspor PDF/Excel setelah `composer install`. **Review/merge:** Hideo.
3. **Dean** — QA data demo: sediakan berkas contoh viewer identitas atau pastikan pesan "Berkas tidak tersedia" jelas; verifikasi dashboard/pemusnahan/riwayat end-to-end. **Review/merge:** Hideo.
4. **Atika** — polish visual opsional halaman publik/Admin agar spacing dan warna lebih dekat ke mockup. **Review/merge:** Hideo.

### 9.2 PIC per anggota

| Anggota | Pekerjaan berikutnya | Output yang diharapkan |
| :--- | :--- | :--- |
| **Atika** | Polish visual opsional halaman publik/Admin | Tampilan lebih dekat ke mockup; tidak memblokir fungsi |
| **Ratu** | — (hardening sesi/login selesai) | Sesi nonaktif berhenti; sesi lain tercabut; login terlindungi |
| **Ibnu** | Kolom nama barang pada laporan W9, verifikasi ekspor PDF/Excel | Laporan menampilkan barang; ekspor teruji |
| **Dean** | QA data demo, viewer identitas, dashboard/pemusnahan/riwayat | Data demo siap dipresentasikan |
| **Hideo Kojima** | README W12, review/merge PR, verifikasi akhir `dev`/`main` | W12 memenuhi checklist; branch stabil |

### 9.3 Detail pekerjaan tersisa

| Urutan | Pekerjaan | PIC | Reviewer/Merge | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | README W12: instalasi, `.env.example`, `migrate --seed`, akun uji, catatan `composer install` | Hideo | Seluruh anggota | — | README lengkap; akun uji sesuai seeder |
| 2 | Laporan W9: join `detail_permintaan.barang`, tambahkan kolom nama barang pada tabel/ekspor | Ibnu | Hideo | W5 | Laporan dan ekspor memuat barang; test |
| 3 | QA data demo: berkas contoh viewer, dashboard/pemusnahan/riwayat end-to-end | Dean | Hideo | W6/W11 | Data demo siap presentasi |
| 4 | Polish visual halaman publik/Admin (opsional) | Atika | Hideo | — | Spacing/warna lebih dekat ke mockup |
| 5 | Verifikasi akhir: `composer install`, `php artisan test`, `npm run build`, `route:list`, `migrate:fresh --seed` | Hideo | Seluruh anggota | Semua di atas | Suite hijau; build sukses; data demo lengkap |

### 9.4 Aturan branch dan merge

- Setiap anggota bekerja di branch pribadi `devs/<nama>` dan mengajukan PR ke `dev`.
- Hanya **Hideo Kojima** yang melakukan merge ke `dev` dan `main`.
- Sebelum PR: jalankan `php artisan test`, `vendor/bin/pint --test`, `php artisan route:list`, dan `npm run build`.
- Jangan push langsung ke `dev`/`main` dan jangan memakai `--force`.
- Setiap turn agent tetap mencatat prompt log dan memperbarui `docs/Pemetaan-Anggota.md` bila status berubah.

**Definition of done global:** `php artisan migrate:fresh --seed` menghasilkan data demo lengkap; `php artisan route:list` tidak menunjukkan route admin tanpa `auth/role`; `php artisan test` dan `npm run build` hijau; tidak ada `dd()`/`dump()` atau berkas `.env` yang ikut ter-commit.
