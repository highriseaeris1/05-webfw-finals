# 08: Deployment dan Release

Panduan ini bersifat generik untuk lingkungan pengembangan, Docker, maupun server
produksi. Ganti seluruh nilai placeholder seperti `<domain-resmi>` dan `<password>`
dengan konfigurasi lingkungan masing-masing.

## Prasyarat

- PHP **8.4.1+** dengan ekstensi: `pdo_mysql` atau `pdo_sqlite`, `mbstring`, `gd`, `zip`,
  `intl`, `bcmath`, `dom`, `xml`, `fileinfo`, `openssl`.
- Composer 2.2+.
- Node.js **22.12+** (atau 20.19+) dan npm untuk build aset Vite serta font self-hosted.
- MySQL 8.x atau MariaDB untuk produksi, atau SQLite untuk lokal.
- Web server (Nginx atau Apache) dengan document root diarahkan ke direktori `public/`.

PHP 8.3 tidak mencukupi karena dependensi Symfony 8.x pada `composer.lock` mensyaratkan
PHP 8.4.1 ke atas.

## Pengembangan lokal: SQLite

```bash
composer install
cp .env.example .env
php artisan key:generate

# Opsi A: helper Linux
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed

# Opsi B: manual (Linux/Windows)
touch database/database.sqlite
php artisan migrate --seed

php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Daftar akun demo ada di [02-features.md](./02-features.md).

Subperintah `scripts/local/sqlite.sh`:

- `use`: mengatur `.env` ke SQLite, membackup `.env` lama, membuat berkas database, dan
  menjalankan migrasi.
- `seed`: menjalankan migrasi lalu mengisi data demo secara idempotent.
- `clear`: mereset seluruh data lokal dan menghapus berkas contoh (`contoh-*.jpg`); meminta
  konfirmasi atau `--force`. Jangan jalankan di produksi.

## Pengembangan lokal: MySQL

```bash
# Default: lost_and_found / root / password kosong / 127.0.0.1:3306
./scripts/local/mysql.sh use

# Atau tentukan parameter: database username password host port
./scripts/local/mysql.sh use lost_and_found root '' 127.0.0.1 3306
./scripts/local/mysql.sh seed
```

Helper membuat database bila klien `mysql` tersedia, menulis `.env`, menjalankan migrasi,
dan menyimpan salinan `.env` sebelumnya ke `storage/app/private/env-backups/`.

## Deployment dengan Docker (app + MySQL)

```bash
cp .env.docker.example .env.docker

# Buat APP_KEY
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"

# Wajib isi DB_PASSWORD dan DB_ROOT_PASSWORD di .env.docker
# Opsional demo lokal: RUN_SEEDER=true
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
```

Buka `http://localhost:8000`.

Catatan profil Docker:

- `.env.docker.example` adalah profil demo lokal (`APP_ENV=local`, `RUN_SEEDER=false`,
  `RUN_MIGRATIONS=true`). Compose menolak berjalan sebelum `DB_PASSWORD` dan
  `DB_ROOT_PASSWORD` diisi.
- Untuk profil produksi Docker, salin `.env.docker.production.example` menjadi
  `.env.docker`, isi seluruh rahasia dan `APP_URL` HTTPS, tempatkan di belakang reverse
  proxy TLS, pastikan `RUN_SEEDER=false`, dan biarkan `RUN_MIGRATIONS=false` agar migrasi
  dijalankan terpisah.
- Template produksi Docker menetapkan `TRUSTED_PROXIES=172.16.0.0/12` dan
  `HEALTHCHECK_HOST=<domain-resmi>`. Sesuaikan CIDR dengan topologi jaringan Anda; jangan
  memakai `*`.
- Container aplikasi berjalan sebagai `www-data` pada port internal 8080 dan dipetakan ke
  `127.0.0.1:8000:8080` (tidak terbuka langsung ke jaringan publik).
- Setelah container sehat, jalankan migrasi rilis dan buat akun Admin pertama:

```bash
docker compose --env-file .env.docker exec app php artisan migrate --force --isolated
docker compose --env-file .env.docker exec app php artisan admin:create
```

- Uji kesehatan container:
  `curl -fsS -H "Host: <domain-resmi>" http://localhost:8000/up`.
- Log Apache tersedia lewat `docker compose --env-file .env.docker logs -f app`; log
  Laravel ditulis ke volume `storage/logs/laravel-YYYY-MM-DD.log`.
- Reset total volume (menghapus database dan berkas KTP/selfie):
  `docker compose --env-file .env.docker down -v`.

Arsitektur stack Docker:

```text
Browser -> Reverse Proxy TLS -> app (PHP 8.4 + Apache, www-data, 8000:8080) -> db (MySQL 8.4, internal)
                                 |
                                 +-- volume app_storage: /var/www/html/storage
                                 +-- image memuat vendor/ dan public/build/
```

## Deployment produksi non-Docker

1. Clone repositori ke direktori aplikasi Anda dan checkout branch atau tag rilis.
2. Siapkan direktori `storage/app/private` serta kepemilikan dan permission sebelum
   menjalankan perintah Laravel.
3. Pasang dependensi produksi:
   `composer install --no-dev --optimize-autoloader`.
4. Salin `.env.production.example` menjadi `.env`, lalu isi `APP_KEY`, `APP_URL`,
   kredensial database, `TRUSTED_PROXIES`, dan `TRUSTED_HOSTS`.
5. Bangun aset frontend (atau salin hasil `public/build` dari pipeline CI):
   `npm ci && npm run build`.
6. Buat symlink storage publik: `php artisan storage:link`.
7. Lakukan backup database dan berkas privat terlebih dahulu, lalu jalankan migrasi:
   `php artisan migrate --force --isolated` (jangan menjalankan seeder demo di produksi).
8. Buat akun Admin pertama secara interaktif: `php artisan admin:create` (opsi
   `--password` ditolak di produksi).
9. Hangatkan cache framework:
   `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
10. Arahkan document root web server ke `public/`, aktifkan HTTPS beserta redirect
    HTTP ke HTTPS, HSTS, dan cookie secure.
11. Jalankan pengujian dan audit di lingkungan CI sebelum deploy, bukan di server produksi
    (`composer install --no-dev` tidak menyertakan PHPUnit).

Contoh konfigurasi Nginx TLS tersedia di [`deploy/nginx.conf.example`](../deploy/nginx.conf.example)
dan contoh reverse proxy Docker di [`deploy/nginx-docker.conf.example`](../deploy/nginx-docker.conf.example).
Untuk Apache, ikuti pola `docker/apache/000-default.conf` (`DocumentRoot` ke `public`,
`AllowOverride All`, `Options -Indexes`, dan `mod_rewrite`).

### Permission direktori

```bash
mkdir -p storage/app/private
chown -R <web-user>:<web-group> storage bootstrap/cache
chmod -R 750 storage bootstrap/cache
chmod -R 700 storage/app/private
chmod 600 .env
```

Jangan menempatkan direktori `storage/`, `vendor/`, atau berkas `.env` di dalam document
root web server.

## Variabel environment produksi

| Variabel | Nilai contoh / aturan |
| :--- | :--- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Hasil `php artisan key:generate --show` (base64 32 byte) |
| `APP_URL` | `https://<domain-resmi>` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `APP_LOCALE` | `id` |
| `APP_FALLBACK_LOCALE` | `id` |
| `DB_CONNECTION` | `mysql` beserta `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_SECURE_COOKIE` | `true` |
| `TRUSTED_PROXIES` | IP/CIDR reverse proxy nyata (`127.0.0.1` non-Docker, `172.16.0.0/12` Docker; jangan `*`) |
| `TRUSTED_HOSTS` | `<domain-resmi>` |
| `LOG_CHANNEL` / `LOG_STACK` | `stack` / `daily` (`LOG_DAILY_DAYS=14`, `LOG_LEVEL=warning`) |
| `QUEUE_CONNECTION` | `sync` sampai queue worker disiapkan |

## Checklist rilis

- [ ] Commit rilis lulus `php artisan test`, `vendor/bin/pint --test`, `npm run build`, dan audit dependensi di CI.
- [ ] `composer install --no-dev --optimize-autoloader` dan `npm ci && npm run build` berhasil.
- [ ] `php artisan storage:link` serta `config:cache`, `route:cache`, dan `view:cache` sudah dijalankan.
- [ ] Backup terenkripsi database dan storage privat selesai sebelum migrasi.
- [ ] `php artisan migrate --force --isolated` selesai tanpa seeder demo; `RUN_MIGRATIONS=false` pada container produksi.
- [ ] Akun Admin pertama dibuat melalui `php artisan admin:create`.
- [ ] `php artisan route:list` memastikan seluruh route Admin dan Pengawas terlindungi middleware.
- [ ] Endpoint `/up` merespons HTTP 200 dengan header host yang sah.
- [ ] Container berjalan sebagai `www-data` dengan `cap_drop` dan `no-new-privileges`.
- [ ] Login Admin/Pengawas, dashboard, viewer berkas privat, ganti bahasa ID/EN, dan ekspor laporan terverifikasi.
- [ ] HTTPS, HSTS, dan cookie secure aktif.
- [ ] Branch rilis digabung ke `main` dan catatan rilis diperbarui.

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
| :--- | :--- | :--- |
| 404 di seluruh halaman | Document root belum mengarah ke `public/` | Arahkan ke `public/` lalu muat ulang web server |
| 500 setelah deploy | `APP_KEY` kosong atau permission storage salah | Isi `APP_KEY` dan perbaiki kepemilikan `storage` serta `bootstrap/cache` |
| CSS/JS atau font tidak termuat | `public/build` belum dibuat atau belum disalin | Jalankan `npm run build` atau bawa artefak build dari CI |
| Foto barang tidak tampil | Symlink storage belum dibuat | Jalankan `php artisan storage:link` |
| Login berulang setelah HTTPS | Cookie secure atau domain sesi tidak sesuai | Periksa `SESSION_SECURE_COOKIE`, `SESSION_DOMAIN`, dan header proxy HTTPS |
| Rate limit memblokir seluruh staf | `TRUSTED_PROXIES` belum sesuai topologi proxy | Isi IP/CIDR proxy nyata; jangan memakai `*` |
| Seeder produksi tidak membuat data | Guard `APP_ENV=production` melewati seeder demo | Buat Admin lewat `php artisan admin:create` |
| Container app terus restart | Password DB kosong, `APP_KEY` tidak valid, atau migrasi gagal | Lengkapi `.env.docker`, validasi `APP_KEY`, dan periksa log container |
| Healthcheck unhealthy | `HEALTHCHECK_HOST` berbeda dari `TRUSTED_HOSTS` | Samakan keduanya dengan `<domain-resmi>` |
| Permission denied pada volume storage | Volume lama dimiliki user root | Perbaiki kepemilikan volume ke `www-data:www-data` untuk `storage` dan `bootstrap/cache` |
