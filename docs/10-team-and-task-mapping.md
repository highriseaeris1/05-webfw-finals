# 10: Pemetaan Tim dan Tugas

## Daftar lima anggota tim

| Anggota | Identitas | Branch | OS | Peran repositori | Ruang lingkup |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Hideo Kojima** | [github.com/highriseaeris1](https://github.com/highriseaeris1) | `devs/hideokojima` | Linux | Repository Maintainer | W4, W8, W12, rilis |
| **Atika Sari Ramadhani** | `2410631170013` | `devs/atika` | Windows | Kontributor | W5, W7 |
| **Ratu Bilqis Febriyani** | `2410631170044` | `devs/ratu` | Windows | Kontributor | W1, W2, W3 |
| **Ibnu Rahman Mulmuflihun** | `2410631170075` | `devs/ibnu` | Windows | Kontributor | W9, W10 |
| **Deandra Putra Yuriansyah** | `2410631170133` | `devs/dean` | Windows | Kontributor | W6, W11 |

Daftar identitas yang sama ditampilkan pada halaman `Tim Pengembang` / `Development Team`
(`/tim-pengembang`, baris kohort `Angkatan 2024` / `Class of 2024`) yang ditautkan dari
footer halaman publik dan autentikasi: baris pertama adalah pemelihara Repository Maintainer
dengan nama tampilan dan avatar GitHub live berlabel `Link GitHub` / `GitHub link`
(tautan menuju `github.com/highriseaeris1`), diikuti empat kontributor beserta NPM
masing-masing; avatar dan tautan semuanya diambil dinamis dari GitHub API.

## Ringkasan kontribusi fungsional

### Hideo Kojima (W4, W8, W12, pemeliharaan dan rilis)

- Modul CRUD data master kategori dan barang temuan (W4).
- Dashboard ringkasan data nyata per peran (W8).
- Pemeliharaan integrasi repositori, hardening keamanan dan CSP, tema terang/gelap,
  sistem tipografi self-hosted, lokalisasi ID/EN, panduan pengunjung, Docker, CI, serta
  dokumentasi rilis (W12).

### Atika Sari Ramadhani (W5, W7)

- Skema `permintaan` dan `detail_permintaan`, generator kode resi, dan formulir pengajuan
  publik tanpa akun beserta unggah berkas awal.
- Halaman beranda katalog, detail barang, dan cek status publik.
- Daftar permintaan Admin dengan pencarian, filter status/tanggal, dan paginasi.
- Penyesuaian modul barang sesuai kebutuhan Tata Usaha (foto wajib saat tambah, nama
  penemu opsional, filter lokasi penemuan khusus Admin) dan fondasi footer identitas.

### Ratu Bilqis Febriyani (W1, W2, W3)

- Autentikasi login memakai email atau username, logout, ubah kata sandi, dan regenerasi sesi.
- Middleware `role` dan `active`, halaman 403, serta pemisahan akses Admin dan Pengawas.
- Modul kelola pengguna Admin (daftar, tambah, edit, aktif/nonaktif, proteksi Admin aktif
  terakhir).

### Ibnu Rahman Mulmuflihun (W9, W10)

- Modul laporan rekap Pengawas per periode beserta ekspor PDF (DomPDF) dan Excel
  (Maatwebsite Excel).
- Pengelolaan unggah foto barang di panel Admin dan viewer berkas identitas privat (UC-15).

### Deandra Putra Yuriansyah (W6, W11)

- Enum status dan state machine `StatusPermintaanService` dengan transaksi serta row lock.
- Sinkronisasi status barang, riwayat pengambilan, pemantauan umur barang, dan alur
  pemusnahan.
- Penyusunan seeder data contoh (akun, kategori, barang, permintaan, detail, dan riwayat).

## Pemetaan W1 sampai W12 ke Use Case

| Kode | Fitur | Use Case terkait | Status |
| :--- | :--- | :--- | :--- |
| W1 | Login dan logout | UC-07, UC-08, UC-09 | Selesai |
| W2 | Peran pengguna | UC-07, UC-10, proteksi route | Selesai (2 peran berakun) |
| W3 | Kelola pengguna | UC-11 | Selesai |
| W4 | Data master | UC-12, UC-13 | Selesai |
| W5 | Transaksi berelasi | UC-04, UC-05, UC-06 | Selesai |
| W6 | Status alur | UC-14, UC-16, UC-18, UC-19 | Selesai |
| W7 | Cari, filter, paginasi | UC-02, UC-14 | Selesai |
| W8 | Dashboard per peran | UC-10 | Selesai |
| W9 | Laporan | UC-20 | Selesai |
| W10 | Unggah berkas | UC-05, UC-15 | Selesai |
| W11 | Data contoh | Demo seluruh alur | Selesai (3 akun, 2 peran berakun) |
| W12 | Repositori dan dokumentasi | Seluruh modul | Selesai |

## Penyesuaian desain peran

Daftar cek awal mencantumkan tiga peran berakun, sedangkan implementasi final memakai dua
peran berakun (**Admin** dan **Pengawas**) ditambah **Pengunjung** tanpa akun agar
mahasiswa dan tamu dapat mencari serta mengajukan klaim barang temuan tanpa registrasi.

## Arsip historis

Catatan pemetaan tugas awal dan panduan alur kerja sebelumnya tersimpan sebagai arsip
read-only di [`docs/archive/Pemetaan-Anggota.md`](./archive/Pemetaan-Anggota.md) dan
[`docs/archive/Workflow.md`](./archive/Workflow.md).
