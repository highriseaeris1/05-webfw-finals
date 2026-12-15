# 06: Deployment dan Operasional

## 1. Persiapan Environment Produksi

Salin `.env.production.example` menjadi `.env` (non-Docker) atau `.env.docker.production.example` menjadi `.env.docker` (Docker), lalu pastikan nilai berikut diisi sesuai server produksi:

| Variabel | Aturan Produksi |
| :--- | :--- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | Dihasilkan via `php artisan key:generate --show` (base64 32 byte) |
| `APP_URL` | URL HTTPS resmi aplikasi, misalnya `https://fasilkom-lostfound.my.id` |
| `APP_TIMEZONE` | `Asia/Jakarta` |
| `DB_CONNECTION` | `mysql` bersama kredensial host, database, user, dan password |
| `SESSION_ENCRYPT` | `true` |
| `SESSION_SECURE_COOKIE` | `true` |
| `TRUSTED_PROXIES` | IP/CIDR reverse proxy nyata (misalnya `127.0.0.1` atau CIDR Cloudflare/Docker, jangan `*`) |
| `TRUSTED_HOSTS` | Domain resmi produksi |
| `LOG_STACK` | `daily` (`LOG_DAILY_DAYS=14`, `LOG_LEVEL=warning`) |

## 2. Deployment Docker Compose

```bash
cp .env.docker.production.example .env.docker
# Isi APP_KEY, kredensial DB_PASSWORD/DB_ROOT_PASSWORD, APP_URL, TRUSTED_PROXIES, TRUSTED_HOSTS
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
docker compose --env-file .env.docker exec app php artisan migrate --force --isolated
docker compose --env-file .env.docker exec app php artisan admin:create
```

Container berjalan sebagai `www-data` pada port internal `8080` (terikat ke `127.0.0.1:8000`) di balik reverse proxy TLS (`deploy/nginx-docker.conf.example`). Cek kesehatan container dengan:

```bash
curl -fsS -H "Host: <domain-resmi>" http://127.0.0.1:8000/up
```

## 3. Deployment Server VPS (Nginx + PHP-FPM)

Pada server produksi tanpa Node.js, bangun aset frontend (`npm run build`) terlebih dahulu di mesin build/CI sebelum disinkronkan ke server:

```bash
# Di server produksi (/var/www/lost-found)
git fetch origin main
git reset --hard origin/main
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader

# Sinkronkan hasil public/build/ dari mesin lokal/CI menggunakan rsync --delete
php artisan storage:link
php artisan migrate --force --isolated
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R 750 storage bootstrap/cache
chmod -R 700 storage/app/private
chmod 600 .env

systemctl reload php8.4-fpm nginx
```

Buat akun Admin perdana secara interaktif dengan `php artisan admin:create` (opsi `--password` ditolak di lingkungan produksi agar kredensial tidak tercatat di riwayat shell). Contoh konfigurasi Nginx TLS tersedia di `deploy/nginx.conf.example`.

## 4. Backup, Pemulihan, dan Pemeliharaan

- **Backup Otomatis Harian**: Skrip `scripts/backup/backup.sh` (disertai contoh unit systemd `deploy/systemd/lost-found-backup.service` dan `.timer`) mencadangkan database MySQL serta direktori `storage/app/private` dan `storage/app/public` dengan retensi 14 hari dan enkripsi `age` jika `BACKUP_AGE_RECIPIENT` diatur.
- **Pemulihan Cepat lewat Arsip ZIP**: Admin dapat mengekspor arsip ZIP terenkripsi (`arsip.lock`) secara berkala melalui `/admin/arsip` dan memulihkannya ke lingkungan baru melalui panel Impor Data.
- **Pemantauan Harian**: Pastikan `/up` merespons HTTP 200, pantau `storage/logs/laravel-YYYY-MM-DD.log`, tinjau `audit_logs` bila ada lonjakan kegagalan login atau akses berkas sensitif, dan periksa jadwal backup.
- **Penanganan Akun Terkompromi**: Nonaktifkan akun lewat panel `/admin/users` atau mulai reset kata sandi dari akun Admin lain agar sesi dan `remember_token` akun terkait segera tercabut.

## 5. Pemecahan Masalah Umum

| Gejala | Penyebab Umum | Penanganan |
| :--- | :--- | :--- |
| 404 di semua rute | Document root tidak mengarah ke `public/` | Arahkan `root` Nginx/Apache ke `/var/www/.../public` |
| Foto barang tidak tampil | Symlink `public/storage` belum dibuat | Jalankan `php artisan storage:link` |
| Login terus berulang di HTTPS | `TRUSTED_PROXIES` atau cookie secure belum cocok | Verifikasi `APP_URL=https://...`, `SESSION_SECURE_COOKIE=true`, dan CIDR proxy |
| CSS/JS atau font gagal termuat | `public/build` belum dibangun atau tersinkron | Jalankan `npm run build` lalu sinkronkan `public/build/` |
| Error 500 saat upload berkas | Kepemilikan `storage/app/private` salah | Pastikan pemiliknya `www-data:www-data` dan permission `700` |
