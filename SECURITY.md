# Security Policy

## Versi yang didukung

Keamanan kode dipantau pada branch aktif pengembangan (`dev` dan branch
`devs/*`). Branch `main` baru dianggap rilis setelah maintainer melakukan merge dan
verifikasi ulang.

## Melaporkan kerentanan

Jangan membuka issue publik yang memuat data pribadi, kredensial, kode resi, atau
KTP/selfie. Laporkan secara privat kepada **Hideo Kojima (Repository Maintainer)**
melalui kanal tim yang disepakati, dengan:

- ringkasan dampak;
- langkah reproduksi;
- versi/commit;
- saran mitigasi bila ada.

Tim akan mengonfirmasi laporan, menilai dampak, dan menyiapkan perbaikan sebelum
memublikasikan detail.

## Ruang lingkup

Termasuk: autentikasi/sesi, otorisasi Admin/Pengawas, unggahan dan akses berkas
identitas, pengajuan publik, cek resi, laporan/ekspor, dan konfigurasi deployment.

Di luar jaminan saat ini: MFA, enkripsi at-rest KTP, malware scanning, retensi PII
otomatis, WAF/DDoS, dan pentest pihak ketiga. Lihat
[docs/06-security-privacy.md](docs/06-security-privacy.md) dan
[docs/11-known-gaps.md](docs/11-known-gaps.md).

## Praktik yang wajib

- Jangan commit `.env`, kredensial, KTP/selfie, database lokal, atau backup.
- Gunakan HTTPS dan cookie `Secure` di produksi.
- Isi `TRUSTED_PROXIES` dan `TRUSTED_HOSTS` dengan nilai nyata, bukan asal `*`.
- Jalankan seeder demo hanya di lokal; produksi memakai akun yang dibuat terkontrol.
- Audit dependency sebelum rilis: `composer audit`, `npm audit`.
