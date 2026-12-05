# 09 — Runbook Operasional

## Rutin harian

- Cek `/up` dan halaman login.
- Cek log aplikasi: `storage/logs/laravel.log`; untuk Apache di Docker:
  `docker compose --env-file .env.docker logs app`.
- Pastikan backup database dan volume `app_storage` berjalan.
- Pantau ukuran `storage/app/private/pengajuan` (KTP/selfie).
- Periksa `audit_logs` untuk akses/aksi sensitif jika ada dugaan penyalahgunaan.

## Database

### SQLite lokal

```bash
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed
./scripts/local/sqlite.sh clear --force   # destruktif, reset seluruh data lokal
```

### MySQL lokal/Docker

```bash
./scripts/local/mysql.sh use
./scripts/local/mysql.sh seed
./scripts/local/mysql.sh clear           # konfirmasi; reset seluruh data
```

### Produksi

```bash
# 1. Backup dulu
./scripts/backup/backup.sh

# 2. Migrasi rilis sekali saja
php artisan migrate --force --isolated

# 3. Admin pertama (interaktif; --password ditolak di produksi)
php artisan admin:create

# 4. Cache rilis
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Di Docker, `RUN_MIGRATIONS=false` untuk produksi; jalankan migrasi lewat langkah rilis
(contoh: `docker compose --env-file .env.docker exec app php artisan migrate --force --isolated`).
Semua seeder demo (`User`, `Kategori`, `Barang`, `Permintaan`, `DemoBerkas`) punya guard
`APP_ENV=production`; jangan tetap menjalankannya di produksi.

Akun Admin produksi dibuat lewat `admin:create`, bukan dari data demo.

## Backup dan restore

Backup otomatis untuk stack Docker:

```bash
./scripts/backup/backup.sh
```

- Script menjalankan `mysqldump --single-transaction --routines --triggers` di container
  `db`, mengarsipkan `storage/app/private`, retensi 14 hari, dan enkripsi `age` bila
  `BACKUP_AGE_RECIPIENT` diisi.
- Contoh systemd: `deploy/systemd/lost-found-backup.service` dan `.timer` (harian 02:00).
- Simpan salinan terenkripsi di lokasi off-host; jangan hanya mengandalkan volume host.
- Drill restore minimal sebulan sekali.

### Restore (Docker)

```bash
# Hentikan traffic, lalu restore database
gunzip -c /var/backups/lost-found/lost-found-db-<stamp>.sql.gz \
  | docker compose --env-file .env.docker exec -T db \
      sh -c 'exec mysql -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"'

# Restore berkas privat
docker compose --env-file .env.docker exec -T app \
  tar -C /var/www/html/storage/app -xzf - \
  < /var/backups/lost-found/lost-found-storage-<stamp>.tar.gz
```

Verifikasi login, katalog, pengajuan, viewer identitas, dan laporan sebelum membuka
traffic. Backup berisi KTP/selfie dan metadata PII; wajib dienkripsi.

### Manual (cadangan)

SQLite:
```bash
sqlite3 database/database.sqlite ".backup 'backup-$(date +%F).sqlite'"
```

MySQL (memakai env container db, bukan variabel shell kosong):
```bash
docker compose --env-file .env.docker exec db sh -c \
  'mysqldump --single-transaction --routines --triggers --no-tablespaces \
   -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' \
  > "backup-$(date +%F).sql"
```

## Log dan monitoring

- Log Laravel: `LOG_STACK=daily` (retensi `LOG_DAILY_DAYS=14`) menulis
  `storage/logs/laravel-YYYY-MM-DD.log`; di Docker file berada di volume `app_storage`,
  **bukan** di `docker compose logs`. Compose juga membatasi log Docker
  (`max-size=10m`, `max-file=3`).
- Log web server: akses/error Apache/Nginx
  (`docker compose --env-file .env.docker logs app` untuk Apache).
- Audit trail aplikasi: tabel `audit_logs` (bukan pengganti SIEM).
- Metrik minimum yang perlu dipantau: HTTP 5xx, waktu respons, jumlah pengajuan/jam,
  ukuran storage privat, kegagalan login, dan antrean job (jika nanti dipakai).
- Jangan mencatat NIK, email, kode resi, atau isi berkas ke log aplikasi.

## Retensi data pribadi

Belum ada scheduler penghapusan. Rekomendasi kebijakan sebelum produksi:

1. KTP/selfie dihapus 30–90 hari setelah permintaan `diambil`/`ditolak`, kecuali ada
   kewajiban arsip.
2. Metadata transaksi tetap disimpan untuk laporan.
3. Permintaan penghapusan dari pemohon dicatat dan diproses oleh Admin.
4. Backup lama ikut kedaluwarsa sesuai kebijakan retensi.
5. Buat command `pengajuan:purge-berkas` + scheduler setelah kebijakan disetujui.

## Insiden

### Akun Admin dicurigai disalahgunakan

1. Nonaktifkan akun lewat panel Admin (bukan hapus).
2. Ganti password akun terkait dan logout semua sesi.
3. Periksa `audit_logs` (akses viewer/ekspor/aksi) dan log web server.
4. Jika KTP/selfie terdampak, ikuti prosedur privasi organisasi; jangan menyebarkan
   data ke publik.
5. Rotasi `APP_KEY` hanya dengan prosedur `APP_PREVIOUS_KEYS`; sesi akan terpengaruh.

### Kebocoran berkas privat

1. Pastikan URL publik tidak mengarah ke `storage/app/private`.
2. Periksa permission dan symlink `public/storage` (harus hanya ke `storage/app/public`).
3. Rotasi kredensial yang mungkin terekspos dan tinjau audit log.

### Database bermasalah

1. Hentikan traffic atau aktifkan maintenance.
2. Restore backup terakhir yang tervalidasi.
3. Jalankan `php artisan migrate --force` jika perlu.
4. Verifikasi login, katalog, pengajuan, dan laporan sebelum membuka traffic.

## Demo dan reset

- Demo lokal: `sqlite.sh seed` / `mysql.sh seed`.
- Reset total: `sqlite.sh clear --force` / `mysql.sh clear --force`.
- Docker: `docker compose --env-file .env.docker down -v` lalu
  `docker compose --env-file .env.docker up -d`.
- Jangan menjalankan `clear` pada database produksi.

## Dependency dan rilis

```bash
composer audit
npm audit
composer outdated --direct
vendor/bin/pint --test
php artisan test
npm run build
```

- Dependabot mingguan aktif di `.github/dependabot.yml`.
- CI menjalankan test/audit/build pada SQLite dan MySQL 8.4 serta build/smoke test image
  Docker di setiap push/PR.
- Patch keamanan dependency harus melalui PR dan test ulang.
- Tag rilis dilakukan setelah `main` menerima merge `dev` dan checklist
  [08-deployment.md](./08-deployment.md) selesai.
