# 09: Runbook Operasional

## Pemeriksaan rutin harian

- Periksa endpoint kesehatan `/up` dan akses halaman login.
- Pantau log aplikasi pada `storage/logs/laravel-YYYY-MM-DD.log`; pada Docker, periksa
  juga log Apache lewat `docker compose --env-file .env.docker logs app`.
- Pastikan jadwal backup database dan volume `app_storage` berjalan normal.
- Pantau ukuran direktori `storage/app/private/pengajuan` (berkas KTP/KTM dan selfie).
- Tinjau tabel `audit_logs` bila ada indikasi akses tidak wajar.

## Operasi database

### SQLite lokal

```bash
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed
./scripts/local/sqlite.sh clear --force   # destruktif: reset seluruh data lokal
```

### MySQL lokal

```bash
./scripts/local/mysql.sh use
./scripts/local/mysql.sh seed
./scripts/local/mysql.sh clear            # meminta konfirmasi; reset seluruh data
```

### Produksi

```bash
# 1. Buat backup sebelum perubahan
./scripts/backup/backup.sh

# 2. Jalankan migrasi sekali saja
php artisan migrate --force --isolated

# 3. Buat akun Admin pertama (interaktif; opsi --password ditolak di produksi)
php artisan admin:create

# 4. Hangatkan cache framework
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Pada profil produksi Docker, `RUN_MIGRATIONS=false` sehingga migrasi dijalankan sebagai
langkah terpisah (`docker compose --env-file .env.docker exec app php artisan migrate --force --isolated`).
Seluruh seeder demo melewati eksekusi secara otomatis saat `APP_ENV=production`.

## Backup dan restore

Skrip backup otomatis tersedia untuk stack Docker:

```bash
./scripts/backup/backup.sh
```

- Skrip menjalankan `mysqldump --single-transaction --routines --triggers` di container
  `db`, mengarsipkan `storage/app/private` dan `storage/app/public`, menerapkan retensi
  14 hari, dan mendukung enkripsi `age` apabila `BACKUP_AGE_RECIPIENT` diisi.
- Contoh unit systemd tersedia pada `deploy/systemd/lost-found-backup.service` dan
  `deploy/systemd/lost-found-backup.timer` (jadwal harian pukul 02:00).
- Simpan salinan backup terenkripsi di lokasi off-host dan lakukan latihan restore minimal
  sebulan sekali.

### Restore (Docker)

```bash
# Hentikan traffic terlebih dahulu, lalu restore database
gunzip -c /var/backups/lost-found/lost-found-db-<stamp>.sql.gz \
  | docker compose --env-file .env.docker exec -T db \
      sh -c 'exec mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'

# Restore berkas storage (private dan public)
docker compose --env-file .env.docker exec -T app \
  tar -C /var/www/html/storage/app -xzf - \
  < /var/backups/lost-found/lost-found-storage-<stamp>.tar.gz
```

Verifikasi login, katalog, pengajuan, viewer identitas, ganti bahasa, dan laporan sebelum
membuka kembali traffic. Backup memuat data pribadi (KTP/KTM dan selfie) sehingga wajib
dienkripsi.

### Backup manual (cadangan)

SQLite:

```bash
sqlite3 database/database.sqlite ".backup 'backup-$(date +%F).sqlite'"
```

MySQL (menggunakan variabel environment container `db`):

```bash
docker compose --env-file .env.docker exec db sh -c \
  'mysqldump --single-transaction --routines --triggers --no-tablespaces \
   -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' \
  > "backup-$(date +%F).sql"
```

## Log dan pemantauan

- Log Laravel (`LOG_STACK=daily`, `LOG_DAILY_DAYS=14`) ditulis ke
  `storage/logs/laravel-YYYY-MM-DD.log`. Pada Docker, berkas ini tersimpan di volume
  `app_storage`, bukan di output `docker compose logs`.
- Log web server berada di log akses/galat Nginx atau Apache
  (`docker compose --env-file .env.docker logs app`).
- Jejak aksi sensitif tersimpan pada tabel `audit_logs`.
- Metrik dasar yang perlu dipantau: respons HTTP 5xx, waktu respons, laju pengajuan per
  jam, pertumbuhan `storage/app/private`, dan kegagalan login.
- Jangan mencatat NIK, email, kode resi, atau isi berkas ke log aplikasi.

## Retensi data pribadi

Penghapusan otomatis berkas identitas belum tersedia. Sebelum operasional penuh, tetapkan
kebijakan berikut:

1. Masa simpan KTP/KTM dan selfie setelah permintaan berstatus `diambil` atau `ditolak`
   (misalnya 30 sampai 90 hari).
2. Metadata transaksi tetap disimpan untuk kebutuhan laporan dan audit.
3. Prosedur pencatatan serta pelaksanaan permintaan penghapusan data dari pemohon.
4. Masa kedaluwarsa salinan backup lama yang memuat PII.
5. Implementasi command pembersihan terjadwal setelah kebijakan disetujui.

## Penanganan insiden

### Akun Admin dicurigai disalahgunakan

1. Nonaktifkan akun melalui panel Admin (jangan hapus baris user).
2. Ubah kata sandi akun terkait agar sesi lain ikut tercabut.
3. Periksa `audit_logs` dan log web server untuk menelusuri aktivitas.
4. Ikuti prosedur penanganan insiden privasi organisasi bila berkas KTP/selfie terdampak.
5. Rotasi `APP_KEY` hanya dengan mekanisme `APP_PREVIOUS_KEYS` bila diperlukan.

### Dugaan kebocoran berkas privat

1. Pastikan tidak ada konfigurasi web server yang membuka `storage/app/private`.
2. Periksa permission direktori (`700`) dan pastikan symlink `public/storage` hanya
   mengarah ke `storage/app/public`.
3. Rotasi kredensial yang berpotensi terdampak dan tinjau `audit_logs`.

### Gangguan database

1. Aktifkan mode maintenance atau hentikan traffic sementara.
2. Restore backup tervalidasi terbaru.
3. Jalankan `php artisan migrate --force` bila diperlukan.
4. Uji login, katalog, pengajuan, dan laporan sebelum membuka traffic kembali.

## Demo dan reset lokal

- Isi data demo: `./scripts/local/sqlite.sh seed` atau `./scripts/local/mysql.sh seed`.
- Reset lokal: `./scripts/local/sqlite.sh clear --force` atau `./scripts/local/mysql.sh clear --force`.
- Reset Docker lokal: `docker compose --env-file .env.docker down -v && docker compose --env-file .env.docker up -d`.
- Jangan menjalankan perintah `clear` atau `down -v` pada lingkungan produksi.

## Pemeliharaan dependensi

```bash
composer audit
npm audit
composer outdated --direct
vendor/bin/pint --test
php artisan test
npm run build
```

Dependabot mingguan aktif melalui `.github/dependabot.yml`. Setiap pembaruan keamanan
dependensi harus melalui pull request dan lulus seluruh pengujian CI.
