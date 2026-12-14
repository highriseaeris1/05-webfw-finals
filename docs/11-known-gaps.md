# 11: Gap dan Residual Risk

Dokumen ini mencatat kekurangan yang masih terbuka agar batas kemampuan rilis tetap
transparan. Status "Rilis Final" menandakan aplikasi siap didemonstrasikan dan digunakan
sebagai hasil akhir akademik, bukan jaminan bahwa seluruh risiko operasional telah hilang.

Pembaruan terakhir: 14 Desember 2026.

## Gap fungsional dan ruang lingkup

### 1. W2/W11: dua peran berakun dibanding spesifikasi tiga peran

- **Kondisi:** Aplikasi menggunakan dua peran berakun (Admin dan Pengawas; 3 akun contoh:
  2 Admin dan 1 Pengawas) serta Pengunjung tanpa akun. Spesifikasi awal menulis tiga peran
  berakun dengan satu akun per peran.
- **Dampak:** Peninjau yang hanya membaca spesifikasi awal dapat menanyakan perbedaan jumlah
  peran berakun.
- **Tindakan:** Jelaskan keputusan desain pengunjung tanpa akun pada saat presentasi;
  jangan mengubah struktur peran tanpa kesepakatan tim.

### 2. Pengajuan multi-barang

- Formulir klaim melayani satu barang per pengajuan sesuai desain antarmuka akhir.
- Tabel `detail_permintaan` sudah mendukung relasi satu-ke-banyak bila formulir multi-barang
  ingin ditambahkan di masa depan.

### 3. Laporan pada level header dan nama barang

- Laporan Pengawas menampilkan ringkasan status dan nama barang dari `detail_permintaan`.
- Tidak ada kolom jumlah unit karena setiap barang temuan dicatat sebagai satu entitas.

## Gap keamanan dan privasi

### 4. Enumerasi kode resi publik

- Format kode resi `LF-YYYYMMDD-NNNN` bersifat berurutan. Halaman cek resi menyamarkan
  nama pemohon dan tidak menampilkan alasan admin, tetapi status serta nama barang tetap
  ditampilkan.
- Throttle 10/menit, validasi regex, dan `noindex` mengurangi penyalahgunaan, tetapi bukan
  pengganti verifikasi identitas.
- Mitigasi lanjutan: ganti kode dengan token acak atau tambahkan verifikasi email/4 digit NIK.

### 5. KTP/KTM dan selfie belum dienkripsi at-rest

- Berkas disimpan pada disk privat dan hanya disajikan melalui controller Admin.
- Belum ada enkripsi tingkat aplikasi atau volume secara bawaan; wajib diatasi dengan
  enkripsi disk/volume dan backup terenkripsi bila dipakai untuk data sungguhan.

### 6. Retensi PII belum otomatis

- Belum ada scheduler penghapusan berkas KTP/KTM dan selfie setelah klaim selesai.
- Volume storage privat dan backup-nya wajib diperlakukan sebagai data sensitif.

### 7. Audit log belum immutable

- `audit_logs` mencatat akses dan aksi sensitif tanpa nama, NIK, email, atau isi berkas di
  `metadata`, tetapi tetap menyimpan IP dan user-agent serta masih dapat diubah oleh
  administrator database.
- Mitigasi lanjutan: kirim salinan log ke penyimpanan append-only atau SIEM.

### 8. Kebijakan CSP `style-src` masih memuat `'unsafe-inline'`

- Seluruh view layar sudah bebas blok `<style>` dan atribut `style=` inline (hanya
  template cetak PDF DomPDF `pengawas/laporan/pdf.blade.php` yang memakai `<style>`).
- Header `ContentSecurityPolicy` masih mempertahankan `style-src 'self' 'unsafe-inline'`
  dan belum menyertakan `upgrade-insecure-requests` atau pelaporan CSP.

### 9. Autentikasi belum mendukung MFA dan lockout per akun

- Login mengandalkan throttle berbasis IP (`5/menit`). Brute force terdistribusi dan
  jaringan NAT bersama tetap menjadi risiko.

### 10. Proteksi spam pengajuan publik

- Throttle `5/menit` dan `20/hari` per IP membatasi spam, tetapi belum ada captcha atau
  honeypot untuk mencegah penguncian status barang menjadi `diajukan`.

### 11. Pipeline pemrosesan gambar unggahan

- Validasi `image`, tipe MIME, ukuran 2 MB, dan dimensi 300 sampai 4000 px sudah aktif.
- Belum ada re-encode gambar, penghapusan metadata EXIF, atau pemindaian malware.

### 12. Rate limit dan dependensi

- Rate limit masih berbasis IP; `TRUSTED_PROXIES` wajib disesuaikan dengan topologi proxy
  nyata (jangan `*`).
- `composer audit` mencatat beberapa advisory rendah/menengah pada lockfile
  (`guzzlehttp/guzzle`, `laravel/framework`, `league/commonmark`, `nesbot/carbon`) yang
  perlu diperbarui secara rutin melalui `composer update` dan Dependabot.

## Gap operasional dan pengujian

### 13. Hardening Docker lanjutan

- Container sudah berjalan sebagai `www-data`, port internal 8080, `cap_drop: ALL`,
  `no-new-privileges`, rotasi log, dan migrasi terpisah (`RUN_MIGRATIONS=false`).
- Residual: root filesystem container belum `read_only`, batas CPU/RAM belum ditentukan,
  dan pembaruan digest image dilakukan berkala lewat PR Dependabot.

### 14. Backup, pemantauan, dan pentest

- Skrip `scripts/backup/backup.sh` dan unit systemd contoh tersedia, tetapi salinan
  off-host dan latihan restore tetap perlu dijalankan secara berkala.
- Belum ada APM, SIEM, atau alert otomatis untuk lonjakan 5xx dan kapasitas storage.
- Belum ada uji beban, uji race condition multi-proses nyata di MySQL, atau pentest/DAST
  pihak ketiga.

## Perbaikan yang sudah ditutup pada rilis ini

Seluruh pembaruan fungsional, antarmuka, lokalisasi, panduan pengunjung, dan penguatan
keamanan yang telah diselesaikan pada rilis 14 Desember 2026 dirangkum pada
[12-release-notes.md](./12-release-notes.md) dan daftar fitur aktif di
[02-features.md](./02-features.md).
