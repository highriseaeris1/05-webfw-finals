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
php artisan migrate --force
php artisan admin:create      # buat Admin pertama secara interaktif
# php artisan db:seed --force  # JANGAN; di production seeder demo dilewati dengan warning (exit 0)
```

Akun Admin produksi dibuat lewat `admin:create`, bukan dari data demo.

## Backup dan restore

### SQLite

```bash
sqlite3 database/database.sqlite ".backup 'backup-$(date +%F).sqlite'"
```

### MySQL

```bash
mysqldump --single-transaction --routines --triggers --no-tablespaces \
  --default-character-set=utf8mb4 \
  -u "$DB_USERNAME" -p "$DB_DATABASE" > "backup-$(date +%F).sql"
```

### Berkas privat

```bash
# Kecualikan env-backups yang berisi APP_KEY/kredensial.
tar --exclude='storage/app/private/env-backups' \
  -czf "storage-$(date +%F).tar.gz" storage/app/private storage/app/public
```

### Docker

```bash
# Database
docker compose --env-file .env.docker exec db sh -c \
  'mysqldump --single-transaction --routines --triggers --no-tablespaces -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' \
  > "backup-$(date +%F).sql"

# Volume storage (KTP/selfie)
docker run --rm \
  -v lost-found_app_storage:/data:ro \
  -v "$PWD":/backup \
  alpine tar -czf "/backup/storage-$(date +%F).tar.gz" -C /data .
```

- Backup `storage/app/private` berisi KTP/selfie → **wajib dienkripsi** dan aksesnya dibatasi.
- `storage/app/private/env-backups` berisi salinan `.env`/APP_KEY; jangan ikutkan ke backup
  yang tidak terenkripsi.
- Uji restore di lingkungan terpisah minimal sekali sebelum demo/rilis.
- Jangan menyimpan backup di dalam `public/` atau folder yang disajikan web server.

## Log dan monitoring

- Log Laravel: `storage/logs/laravel.log`; rotasi dengan logrotate.
  Di Docker, file ini berada di volume `app_storage`, **bukan** di `docker compose logs`.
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
- CI menjalankan test/audit/build di setiap push/PR.
- Patch keamanan dependency harus melalui PR dan test ulang.
- Tag rilis dilakukan setelah `main` menerima merge `dev` dan checklist
  [08-deployment.md](./08-deployment.md) selesai.
