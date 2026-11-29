# Pemetaan Anggota Tim dan Progres Pekerjaan

Dokumen ini memetakan kelima anggota tim ke tugas wajib masing-masing, lalu merangkum progres yang sudah dikerjakan. Status fitur dinilai terhadap **syarat minimum pada `Checklist Spesifikasi Proyek`**, bukan terhadap kelengkapan desain final. Gap terhadap desain final dan risiko implementasi dicatat terpisah agar tidak tercampur dengan status checklist.

Dokumen ini sudah difact-check ulang dan diperbarui setelah `origin/dev` (`7a6c561`) disinkronkan ke `devs/hideokojima` pada 29 November 2026.

Sumber yang dipakai:

1. **Prompt log** di `docs/prompt-logs/` (permintaan dan konteks yang ditulis anggota).
2. **Riwayat commit** dan **kode aktual** pada `origin/dev` di `7a6c561` (29 November 2026), yang sudah memuat W5, hardening sesi/login, dan konsistensi layout dari `devs/hideokojima` melalui PR #21.
3. **`Pembagian Tugas.pdf`** untuk penanggung jawab W1–W12.
4. **`Checklist Spesifikasi Proyek.pdf`** dan `Checklist Spesifikasi.xlsx` untuk syarat minimum.
5. **`Use Case dan Struktur Data.pdf`** untuk ERD, relasi, dan transisi status.
6. **`Alur dan Fitur Sistem.pdf`** untuk alur bisnis.
7. **`Laporan Progres Minggu 3 (Final).pdf`**, **`Diagram Use Case (Final).pdf`**, **`Progres 5.pdf`**, dan mockup untuk desain final.
8. **`README.md`** dan kode aplikasi untuk kondisi implementasi sebenarnya.

Catatan rujukan: branch `dev` lokal dan `devs/hideokojima` sudah sama-sama di `7a6c561` (sama dengan `origin/dev`). PR #21 dari `devs/hideokojima` sudah di-merge ke `dev`, sehingga W5, hardening sesi/login, dan konsistensi layout sudah masuk `dev`. `origin/devs/hideokojima` masih di `4ed5dfb`; tidak ada push baru yang dijalankan pada sesi sinkronisasi ini. Working tree saat ini memuat iterasi W9 (nama barang), `DemoBerkasSeeder`, polish UI, dark mode otomatis + toggle, security hardening, audit keamanan lanjutan, branding ikon, helper database lokal, patch keamanan Symfony, production hardening/CSP, upload hardening, dan pembaruan dokumentasi yang belum di-commit.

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
| W9 | **Selesai** — halaman laporan Pengawas per periode, ringkasan status, tabel rincian, kolom nama barang dari `detail_permintaan`, ekspor PDF (DomPDF) dan Excel (Maatwebsite), feature test; tampilan/ekspor sudah menyesuaikan cast enum `StatusPermintaan`. | `9f32662`, `0eb2fe0`, `735d48a`, `LaporanTest` (termasuk test nama barang) |
| W10 | **Selesai** — unggah KTP/KTM dan selfie pada pengajuan publik (disk `local`/private, validasi MIME + maks 2048 KB), unggah foto barang pada CRUD Admin (disk `public`, validasi image/MIME/ukuran/dimensi), serta viewer identitas Admin (UC-15). | KTP/selfie: `63fd943` (Atika); foto barang: `18a2a12`, `c9e07e1`, `13f09d7` (Ibnu); viewer: `ab081cc`, `468bc54`, `BerkasPermintaanController`, `BerkasPermintaanTest` (Ibnu) |

**Catatan penting:**
- W10 adalah hasil gabungan: **Atika** membuat `BerkasPengajuanService` dan validasi KTP/selfie sebagai dependensi W5; **Ibnu** melengkapi unggah foto barang dan viewer identitas Admin (UC-15). TODO di service sudah dibersihkan.
- Validasi `dimensions:min_width=300,min_height=300` hanya berlaku untuk foto barang; KTP/selfie memakai `mimes` + `max`. Foto barang tetap `nullable`.
- Viewer KTP/selfie sudah ada melalui `Admin\BerkasPermintaanController` + route `admin.permintaan.berkas.*`; hanya Admin yang dapat membuka berkas privat. Jika file hilang, halaman menampilkan "Berkas tidak tersedia".
- Path file contoh di `PermintaanSeeder` sudah sesuai (`pengajuan/identitas/...`, `pengajuan/selfie/...`), dan `DemoBerkasSeeder` membuat 60 file JPEG contoh agar viewer dapat diuji.
- Gap W9 sudah ditutup pada 29 Nov 2026: tabel, PDF, dan Excel menampilkan nama barang dari `detail_permintaan` melalui `Permintaan::daftarNamaBarang()`; `composer install` sudah dijalankan dan `LaporanTest` (12 test) lulus.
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
- W11 sudah lengkap: `DatabaseSeeder` memanggil `UserSeeder`, `KategoriSeeder`, `BarangSeeder`, `PermintaanSeeder`, dan `DemoBerkasSeeder`; tidak ada lagi akun legacy `test@example.com`.
- `PermintaanSeeder` membuat 30 transaksi dengan detail/riwayat, tanggal relatif termasuk bulan berjalan, dan path foto `pengajuan/identitas|selfie` yang sesuai viewer.
- `DemoBerkasSeeder` membuat 60 file JPEG contoh (30 identitas + 30 selfie) di disk privat dengan GD, tanpa menyimpan biner di repositori.
- `DataContohSeederTest` memverifikasi akun, kategori/barang, sebaran status, konsistensi status barang, data bulan berjalan, path berkas, keberadaan 60 file demo, viewer identitas, dashboard Admin/Pengawas, pemusnahan, riwayat, dan idempotensi.
- Pekerjaan W6 penuh/W11 masuk `dev` melalui PR #17 (`8bd33b7`).

### Anggota 5 — Hideo Kojima (`devs/hideokojima`)

**Tanggung jawab:** W4 dua data master, W8 dashboard per peran; sekaligus Repository Maintainer.

| Area | Progres | Bukti |
| :--- | :--- | :--- |
| W4 | **Selesai** — migration, model, factory, Form Request validasi Bahasa Indonesia, controller CRUD dengan pencarian/filter/paginasi, route `admin.kategori.*` & `admin.barang.*`, menu sidebar aktif, 6 view Blade, serta feature test `KategoriManagementTest` dan `BarangManagementTest`. `lockForUpdate()` hanya dipakai pada operasi hapus, bukan store/update. | `cb2519e`, `4b3480b`, `KategoriManagementTest`, `BarangManagementTest` |
| W8 | **Selesai** — `DashboardSummaryService` + `DashboardController` menghitung angka nyata dari `barang`, `kategori`, `permintaan`, `users`, `UsulanPemusnahan`, dan `RiwayatPengambilan` untuk dashboard Admin maupun Pengawas. Kartu "Dimusnahkan tahun ini" memakai `UsulanPemusnahan` berstatus disetujui dan `tanggal_keputusan`; panel riwayat memakai `RiwayatPengambilan`. | `088ee68`, `DashboardSummaryService`, `DashboardSummaryTest` |
| Maintainer | **Berjalan** — merge PR #1 (`3f2642e`), integrasi Ratu + penyelesaian konflik rute (`960031e`), PR #3 (`608a65b`), PR #4 (`29b467a`), PR #5 (`4d2dfe8`), PR #6 (`1efca68`), PR #7 (`a9266bd`), PR #10 (`54721eb`), PR #11 (`c777645`), PR #12 (`b47740c`), PR #13 (`b560ede`), PR #14 (`8b60351`), PR #17 (`8bd33b7`), PR #19 (`e4c6eab`), PR #20 (`a398fd9`), PR #21 (`7a6c561`). | Riwayat merge di `dev` |

**Catatan penting:**
- W4 dan W8 sudah memenuhi checklist dan masuk `dev` melalui PR #7; W8 dilengkapi lagi setelah W6/W11 lewat PR #17.
- W4 sudah masuk `dev`; W11 dan W6 penuh menyusul lewat PR #17. W10 viewer dan UI publik/Admin menyusul lewat PR #19/#20.
- Sisa pekerjaan Hideo saat ini adalah **README W12** dan verifikasi akhir sebelum `main`; W5, hardening, dan UI sudah masuk `dev` melalui PR #21.
- Pada 29 Nov 2026, Hideo menutup gap W9 (nama barang di tabel/PDF/Excel), menambahkan `DemoBerkasSeeder` untuk viewer identitas, dan menyelaraskan tampilan publik serta tabel Kelola Permintaan dengan mockup.
- Dark mode ditambahkan dengan mode otomatis `prefers-color-scheme` dan toggle manual tiga status (sistem/terang/gelap) yang disimpan di `localStorage`; skrip awal mencegah kedipan tema.
- Security hardening: security headers, cache `no-store` untuk berkas identitas privat, sanitasi formula Excel, validasi gambar dan format kode resi, guard hapus barang atas usulan pemusnahan, validasi status/umur pada pengajuan pemusnahan, serta throttle ekspor laporan.
- Audit keamanan lanjutan: respons sensitif memakai `no-store` + `X-Robots-Tag` noindex, halaman publik diberi rate limit, input pencarian admin dibatasi 100 karakter dan aman dari query array, serta header `Cross-Origin-Resource-Policy` dan `X-Download-Options` ditambahkan.
- Branding: `icon.png` dipindah ke `public/icon.png` (512px), dibuat `favicon.ico` dan `apple-touch-icon.png`, lalu ikon dipakai sebagai favicon, apple touch icon, dan brand mark di publik/panel/auth.
- Tooling lokal: `scripts/local/sqlite.sh` dan `scripts/local/mysql.sh` menyediakan aksi `use`, `seed`, dan `clear` dengan backup `.env`, konfirmasi reset, dan pembersihan berkas contoh.
- QA browser dengan `agent-browser`: favicon/ikon proyek termuat, brand icon 512×512 tampil di publik/panel/auth, toggle tema otomatis dan manual berfungsi, serta halaman publik, login, dashboard, dan tabel permintaan terbaca pada mode terang maupun gelap.
- Audit dependensi: 5 advisory Symfony ditemukan (`http-kernel`, `mailer`, `routing`), lalu paket diperbarui ke patch aman; `composer audit` dan `npm audit` kembali bersih.
- Production hardening: `.env.production.example` ditambahkan (`APP_DEBUG=false`, session encryption/secure cookie, log level warning), `TrustProxies` dapat dikonfigurasi via `TRUSTED_PROXIES`, dan URL dipaksa HTTPS saat produksi.
- CSP berbasis nonce diterapkan; script inline memakai nonce, inline `onsubmit` diganti listener `resources/js/app.js`, sedangkan `style-src 'unsafe-inline'` masih dipertahankan karena style attribute. Unggahan KTP/selfie/barang dibatasi 300–4000 piksel per sisi. Suite akhir **226 passed (1079 assertions)**.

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
| W9 | Laporan | Anggota 3 (Ibnu) | **Selesai** | Rekap periode + PDF + Excel; tabel dan ekspor sudah memuat nama barang dari `detail_permintaan`; test laporan 12 passed |
| W10 | Unggah berkas | Anggota 3 (Ibnu) + Atika | **Selesai** | KTP/selfie private + viewer identitas (Atika/Ibnu) + foto barang public (Ibnu); validasi MIME/ukuran/dimensi; test |
| W11 | Data contoh | Anggota 4 (Dean) | **Selesai** | 3 akun resmi, kategori/barang, 30 transaksi + detail/riwayat, tanggal relatif, path berkas benar; test seeder |
| W12 | Repositori dan README | Seluruh anggota | **Belum memenuhi** | Riwayat Git bertahap; README masih default Laravel, belum memuat instalasi + akun uji |

---

## 5. Yang Masih Kurang: Gap dan Risiko

Status checklist di atas tidak sama dengan kelengkapan produk akhir. Ringkasan yang masih kurang:

| # | Area | Yang kurang | Dampak | PIC |
| :--- | :--- | :--- | :--- | :--- |
| 1 | W12 | README masih default Laravel | Checklist W12 belum memenuhi | Hideo/All |
| 2 | Dokumentasi peran | Checklist resmi masih 3 peran; keputusan dosen 2 peran baru berupa arahan di prompt log | Perlu bukti pendukung saat presentasi | Hideo/All |

Rincian gap dan risiko ada di bawah ini.

### Gap terhadap Desain Final

Gap W9 (nama barang), berkas contoh viewer identitas, dan polish visual sudah ditutup pada 29 November 2026. Yang tersisa:

1. **README W12** masih templat Laravel; belum ada panduan instalasi proyek dan daftar akun uji.
2. **Pengajuan multi-barang bukan gap desain final.** Mockup final menampilkan satu pilihan barang; kemampuan multi-barang hanya muncul di `Use Case dan Struktur Data` versi lama. Struktur `detail_permintaan` sudah mendukung one-to-many, tetapi form multi-barang belum dibuat dan sifatnya opsional.
3. **Dokumentasi peran.** Checklist resmi masih menulis tiga peran; keputusan dosen dua peran baru berupa arahan di prompt log, belum menjadi dokumen resmi di repo.

### Risiko Implementasi dan Keamanan

1. **Ekspor laporan.** `Dompdf` dan `Maatwebsite\Excel` sudah terpasang melalui `composer install`; test PDF dan Excel lulus. Di mesin anggota lain, dependensi tetap harus dipasang dengan `composer install`.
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
| 29 Nov 2026 | PR #21 (Hideo) di-merge (`7a6c561`): W5 404/race, hardening sesi/login, dan layout publik/Admin masuk `dev` |
| 29 Nov 2026 | `dev`, `devs/hideokojima`, dan `origin/dev` disinkronkan di `7a6c561`; `origin/devs/hideokojima` masih di `4ed5dfb` |
| 29 Nov 2026 | Iterasi Hideo: nama barang di laporan W9, `DemoBerkasSeeder` 60 file, dan polish UI publik/tabel permintaan; suite 211 passed (999 assertions) |
| 29 Nov 2026 | Dark mode otomatis + toggle manual dan security hardening (header keamanan, cache berkas privat, sanitasi Excel, validasi resi/gambar, guard pemusnahan/hapus barang, throttle ekspor); suite 221 passed (1045 assertions) |
| 29 Nov 2026 | Audit keamanan lanjutan: no-store/noindex halaman sensitif, rate limit publik, cap input pencarian, header CORP/X-Download-Options; suite 222 passed (1059 assertions) |
| 29 Nov 2026 | Branding ikon proyek, helper database SQLite/MySQL, dan pembaruan patch keamanan Symfony; `composer audit`/`npm audit` bersih; suite 224 passed (1070 assertions) |
| 29 Nov 2026 | Production hardening, CSP nonce, konfirmasi aksi via JS eksternal, dan batas dimensi unggahan; suite 226 passed (1079 assertions) |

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
| `README.md` + kode aktual | Kondisi implementasi | README masih default Laravel; `7a6c561` + perubahan lokal memuat W1–W11, W9 nama barang, demo berkas, hardening, dan polish UI |

**Keputusan yang sudah diambil:**

- **Jumlah peran:** tim memakai **dua peran berakun** (Admin + Pengawas); Pengunjung tanpa akun. Arahan dosen tercatat di prompt log Ibnu Turn 8, tetapi belum ada bukti primer di repo dan checklist resmi masih menulis tiga peran. W11 memakai 3 akun resmi (2 Admin + 1 Pengawas).

**Kontradiksi/ketidaklengkapan yang masih terbuka:**

1. **README:** checklist W12 mewajibkan README berisi instalasi dan akun uji; README repo masih bawaan Laravel.
2. **Struktur tabel:** ERD lama memakai tabel `admin` dan kolom `permintaan.nama`; implementasi memakai `users` dengan kolom `role` dan `permintaan.nama_pemohon`.
3. **Jumlah peran:** checklist resmi 3 peran vs implementasi 2 peran berakun; keputusan dosen baru tercatat sebagai arahan di prompt log, belum sebagai dokumen resmi.

---

## 8. Catatan Verifikasi Sweep

- `php artisan test` setelah dark mode, hardening, branding, helper database, CSP, dan upload hardening: **226 passed (1079 assertions)**; seluruh suite hijau.
- CSP nonce diuji: `script-src` tidak memakai `unsafe-inline`, inline script memakai nonce, dan konfirmasi hapus/aktifkan berjalan lewat `resources/js/app.js`.
- Unggahan KTP/selfie/barang menolak gambar di luar 300–4000 piksel; `.env.production.example` memakai `APP_DEBUG=false`, session encryption, dan secure cookie.
- `composer audit` dan `npm audit`: **tidak ada advisory** setelah patch Symfony dan pengecekan ulang.
- `bash -n` untuk `scripts/local/common.sh`, `sqlite.sh`, dan `mysql.sh`: **PASS**; helper SQLite `use`/`seed` sudah diuji dan menghasilkan 3 user, 40 barang, 30 permintaan.
- QA browser `agent-browser` 0.27.0: `icon.png` 512×512, `favicon.ico`, dan `apple-touch-icon.png` mengembalikan HTTP 200; brand icon termuat di publik/panel/auth; toggle tema siklus sistem → terang → gelap → sistem dan respons `prefers-color-scheme` berfungsi; halaman publik, login, dashboard, dan tabel permintaan terbaca di kedua tema; console browser tanpa error.
- `composer install` sudah dijalankan sehingga `Dompdf` dan `Maatwebsite\Excel` tersedia; test PDF dan Excel lulus.
- `php artisan route:list --path=admin/permintaan -v` menunjukkan `GET admin/permintaan` memakai `web`, `auth`, `active`, dan `role:admin`. `POST /login` memakai `web`, `guest`, dan `throttle:5,1`; ekspor laporan PDF/Excel memakai `throttle:10,1`.
- Rate limit publik: beranda/detail `120/menit`, form pengajuan/berhasil/login `30/menit`, cek resi `10/menit`, dan POST pengajuan/login `5/menit`.
- Respons halaman sensitif (admin, pengawas, auth, cek resi, halaman berhasil) memakai `Cache-Control: no-store`, `Pragma: no-cache`, dan `X-Robots-Tag: noindex, nofollow, noarchive`.
- Test baru: `KodePermintaanGeneratorTest` (sequence kode), `PengajuanTest` (404 barang tidak tersedia), `EnsureUserIsActiveTest`, `LoginTest` (throttle 429), `PasswordUpdateTest` (sesi lama diputus), `LaporanTest` (nama barang dan sanitasi formula), dan `DataContohSeederTest` (60 berkas demo, viewer, dashboard, pemusnahan, riwayat).
- Test hardening tambahan: `SecurityHeadersTest`, `ThemeTest`, `BrandingTest`, `BarangDeleteGuardTest` (usulan pemusnahan), `UmurBarangTest` (barang muda/tidak tersedia), `CekStatusTest` (format resi), dan `BerkasPermintaanTest` (cache `no-store`).
- Route publik `/` sekarang `beranda` (`BerandaController@index`), ditambah `/barang/{barang}`, `/cek-status`, dan route pemusnahan/umur/riwayat.
- `PermintaanIndexTest` sudah memakai `actingAs` Admin serta menguji guest redirect dan Pengawas 403.
- `BarangDeleteGuardTest`, `BerandaTest`, `CekStatusTest`, `BerkasPermintaanTest`, `UmurBarangTest`, `RiwayatPengambilanTest`, dan `PemusnahanTest` sudah tersedia.
- `vendor/bin/pint --test` untuk 17 berkas PHP yang diubah pada iterasi ini: **PASS**.
- `npm run build`: **sukses** (aset Vite dan font Instrument Sans terkompilasi).

---

## 9. Urutan Kerja Berikutnya (Kronologis)

Bagian ini adalah urutan eksekusi yang disarankan. Satu langkah diselesaikan dan di-review sebelum langkah berikutnya dimulai, kecuali ditandai "bisa paralel".

### 9.1 Ringkasan eksekusi

1. **Hideo** — tulis README W12 (instalasi, `.env.example`, `migrate --seed`, akun uji). **Review:** seluruh anggota.
2. **Hideo** — verifikasi akhir: `composer install`, `php artisan test`, `npm run build`, `php artisan route:list`, dan `php artisan migrate:fresh --seed`. **Review:** seluruh anggota.
3. **Hideo** — setelah README dan verifikasi selesai, merge `dev` ke `main` dan perbarui `origin/devs/hideokojima`.

### 9.2 PIC per anggota

| Anggota | Pekerjaan berikutnya | Output yang diharapkan |
| :--- | :--- | :--- |
| **Atika** | — (polish visual selesai) | Tampilan publik/panel konsisten dengan mockup |
| **Ratu** | — (hardening sesi/login selesai) | Sesi nonaktif berhenti; sesi lain tercabut; login terlindungi |
| **Ibnu** | — (W9 nama barang selesai) | Laporan dan ekspor memuat barang; test lulus |
| **Dean** | — (data demo dan QA selesai) | 60 berkas demo tersedia; alur dashboard/pemusnahan/riwayat teruji |
| **Hideo Kojima** | README W12, review/merge PR, verifikasi akhir `dev`/`main` | W12 memenuhi checklist; branch stabil |

### 9.3 Detail pekerjaan tersisa

| Urutan | Pekerjaan | PIC | Reviewer/Merge | Prasyarat | Selesai bila |
| :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | README W12: instalasi, `.env.example`, `migrate --seed`, akun uji, catatan `composer install` | Hideo | Seluruh anggota | — | README lengkap; akun uji sesuai seeder |
| 2 | Verifikasi akhir: `composer install`, `php artisan test`, `npm run build`, `route:list`, `migrate:fresh --seed` | Hideo | Seluruh anggota | README selesai | Suite 211 test hijau; build sukses; data demo dan 60 berkas lengkap |

### 9.4 Aturan branch dan merge

- Setiap anggota bekerja di branch pribadi `devs/<nama>` dan mengajukan PR ke `dev`.
- Hanya **Hideo Kojima** yang melakukan merge ke `dev` dan `main`.
- Sebelum PR: jalankan `php artisan test`, `vendor/bin/pint --test`, `php artisan route:list`, dan `npm run build`.
- Jangan push langsung ke `dev`/`main` dan jangan memakai `--force`.
- Setiap turn agent tetap mencatat prompt log dan memperbarui `docs/Pemetaan-Anggota.md` bila status berubah.

**Definition of done global:** `php artisan migrate:fresh --seed` menghasilkan data demo lengkap; `php artisan route:list` tidak menunjukkan route admin tanpa `auth/role`; `php artisan test` dan `npm run build` hijau; tidak ada `dd()`/`dump()` atau berkas `.env` yang ikut ter-commit.
