# Dokumentasi Lost and Found Fasilkom UNSIKA

Panduan lengkap penggunaan, arsitektur, keamanan, pengembangan, dan deployment aplikasi **Lost and Found Fasilkom UNSIKA**.

| Dokumen | Fokus Bahasan |
| :--- | :--- |
| [01: Gambaran Umum](01-overview.md) | Tujuan sistem, peran pengguna, stack teknologi, dan akun demo lokal |
| [02: Fitur dan Alur Penggunaan](02-features-and-flows.md) | Alur pengunjung, Admin Tata Usaha, Pengawas, arsip ZIP, dan diagram status |
| [03: Arsitektur dan Database](03-architecture-and-database.md) | Lapisan kode, struktur berkas, skema 9 tabel, relasi Eloquent, dan migrasi |
| [04: Keamanan dan Privasi](04-security-and-privacy.md) | Kontrol akses, sesi tunggal, enkripsi arsip `arsip.lock`, CSP nonce, dan rate limit |
| [05: Pengembangan dan Pengujian](05-development-and-testing.md) | Setup lokal (SQLite/MySQL), alur Git, perintah pemeriksaan, dan cakupan tes |
| [06: Deployment dan Operasional](06-deployment-and-operations.md) | Setup Docker & VPS produksi, migrasi, pembuatan Admin, backup, dan pemulihan |

## Dokumen Terkait di Root

- [README](../README.md): ringkasan proyek dan langkah menjalankan aplikasi.
- [CONTRIBUTING](../CONTRIBUTING.md): panduan kontribusi dan alur branch.
- [SECURITY](../SECURITY.md): prosedur pelaporan kerentanan dan konfigurasi aman.
- [CHANGELOG](../CHANGELOG.md): catatan perubahan rilis aplikasi.
