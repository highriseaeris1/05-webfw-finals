# Kebijakan Keamanan

## Versi yang Didukung

Pembaruan keamanan dipelihara pada branch rilis `main` dan branch integrasi `dev`.

## Melaporkan Kerentanan

Jangan membuka issue publik yang memuat data pribadi, kredensial, kode resi, atau salinan berkas KTP/selfie. Laporkan temuan keamanan secara privat kepada pengelola repositori (`highriseaeris1`) melalui kanal komunikasi resmi tim atau Fakultas Ilmu Komputer UNSIKA dengan menyertakan:

- ringkasan dampak dan komponen yang terpengaruh;
- langkah reproduksi secara singkat;
- referensi commit atau tag versi;
- usulan perbaikan bila tersedia.

Laporan akan dikonfirmasi, dievaluasi, dan ditangani sebelum rinciannya dipublikasikan.

## Ruang Lingkup Pengamanan

Ruang lingkup pengamanan aplikasi mencakup autentikasi staf, pembatasan satu sesi aktif per pengguna, otorisasi peran Admin/Pengawas, unggahan dan akses berkas identitas privat, alur pengajuan klaim dan cek status publik, ekspor/impor arsip ZIP terenkripsi (`arsip.lock`), ekspor laporan PDF/Excel, serta konfigurasi deployment produksi. Detail teknis kontrol aktif tersedia di [`docs/04-security-and-privacy.md`](docs/04-security-and-privacy.md).

## Praktik Wajib Konfigurasi Produksi

- Simpan `.env`, kunci enkripsi (`APP_KEY`), dan hasil backup terpisah di luar repositori.
- Terapkan HTTPS dengan `SESSION_ENCRYPT=true` dan `SESSION_SECURE_COOKIE=true`.
- Tetapkan `TRUSTED_PROXIES` dan `TRUSTED_HOSTS` sesuai topologi jaringan nyata, bukan `*`.
- Pastikan hak akses direktori `storage/app/private` dibatasi hanya untuk akun proses web server (`chmod 700`).
- Jalankan `composer audit` dan `npm audit --audit-level=high` sebelum rilis.
