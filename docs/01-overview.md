# 01: Gambaran Umum Sistem

**Lost and Found Fasilkom UNSIKA** adalah aplikasi web pengelolaan barang hilang dan temuan di lingkungan Fakultas Ilmu Komputer Universitas Singaperbangsa Karawang. Sistem ini menghubungkan pemilik barang yang tertinggal dengan Tata Usaha fakultas melalui pencatatan katalog terstruktur, verifikasi klaim berbasis identitas, pemantauan masa simpan, dan pelaporan berkala.

## Peran Pengguna

| Peran | Autentikasi | Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Pengunjung / Pemilik Barang** | Tanpa akun | Mencari barang di katalog, membaca panduan dan FAQ, mengajukan klaim dengan unggahan KTP/KTM dan swafoto, serta melacak status lewat kode resi |
| **Admin (Tata Usaha)** | Wajib login (`role: admin`) | Mencatat dan memperbarui barang serta kategori, memverifikasi berkas pengaju sebelum menyetujui atau menolak klaim, menandai pengambilan, mengajukan pemusnahan barang berumur di atas 3 tahun, mengelola akun staf beserta reset kata sandi 30 menit, serta mengekspor dan mengimpor arsip ZIP |
| **Pengawas** | Wajib login (`role: pengawas`) | Memantau ringkasan statistik dan riwayat pengambilan, memutuskan usulan pemusnahan barang dari Admin, serta mengekspor laporan rekap dalam format PDF dan Excel |

## Stack Teknologi

- **Backend**: PHP 8.4+, Laravel 13.
- **Database**: MySQL 8.4 (produksi dan Docker) atau SQLite (pengembangan lokal dan pengujian otomatis).
- **Frontend**: Laravel Blade, Tailwind CSS 4, Vite 8 dengan font self-hosted IBM Plex Sans dan IBM Plex Mono.
- **Ekspor dan Enkripsi**: DomPDF (`dompdf/dompdf`), Maatwebsite Excel (`maatwebsite/excel`), ekstensi PHP ZipArchive, dan libsodium (`Argon2id` + `XChaCha20-Poly1305`).
- **Pengujian dan Kualitas Kode**: PHPUnit 12, Laravel Pint, GitHub Actions CI, dan Dependabot.

## Bahasa dan Tampilan

Aplikasi mendukung dua bahasa secara penuh: **Bahasa Indonesia** (bawaan) dan **Bahasa Inggris**. Pengunjung dan staf dapat berganti bahasa kapan saja dari tombol pemilih bahasa (`POST /locale`) dan berganti tema antara mengikuti sistem, terang (**Ink Navy**), atau gelap (**Midnight Ink**).

Halaman publik dan autentikasi menyertakan footer informasi fakultas (`Fasilkom Universitas Singaperbangsa Karawang`), daftar navigasi utama, halaman **Tanya Jawab**, dan halaman **Tim Pengembang** (dikembangkan oleh mahasiswa Program Studi Informatika Angkatan 2024 dan kini dipelihara oleh Fasilkom UNSIKA). Panel Admin dan Pengawas memakai tata letak sidebar yang dapat dilipat serta indikator foto profil pengguna.

## Akun Demo Lokal

Ketika `APP_ENV=local` dan seeder dijalankan (`php artisan migrate --seed`), tiga akun demo berikut tersedia untuk pengujian lokal (kata sandi seluruh akun demo: `password`):

| Email | Username | Peran | Status |
| :--- | :--- | :--- | :--- |
| `admin@contoh.id` | `admin.tu` | Admin | Aktif |
| `pengawas@contoh.id` | `pengawas` | Pengawas | Aktif |
| `admin2@contoh.id` | `admin2` | Admin | Nonaktif |

Di lingkungan `APP_ENV=production`, seluruh seeder demo dilewati secara otomatis. Buat akun Admin pertama di produksi dengan perintah interaktif `php artisan admin:create`.
