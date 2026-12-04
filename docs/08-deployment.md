# 08 — Deployment dan Release

## Prasyarat

- PHP **8.4.1+** dengan ekstensi: `pdo_mysql`/`pdo_sqlite`, `mbstring`, `gd`, `zip`,
  `intl`, `bcmath`, `dom`, `xml`, `fileinfo`, `openssl`.
- Composer 2.2+.
- Node.js **22.12+** (atau 20.19+) dan npm untuk build aset.
- MySQL 8.x untuk produksi, atau SQLite untuk lokal.
- Web server dengan document root ke folder `public/` (Apache/Nginx).

PHP 8.3 tidak cukup karena lock Symfony 8.1/8.2 mensyaratkan PHP >= 8.4.1.

## Lokal — SQLite (paling cepat)

```bash
composer install
cp .env.example .env
php artisan key:generate

# Opsi A: helper Linux
./scripts/local/sqlite.sh use
./scripts/local/sqlite.sh seed

# Opsi B: manual
touch database/database.sqlite
php artisan migrate --seed

php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Akun demo: lihat [02-features.md](./02-features.md).

Helper `sqlite.sh`:

- `use` — menulis `.env` ke SQLite, membuat file database, backup `.env`, migrasi.
- `seed` — migrasi + seed demo (idempotent).
- `clear` — **reset seluruh data lokal** + hapus `contoh-*.jpg`; butuh konfirmasi
  atau `--force`. Ini bukan operasi produksi.

## Lokal — MySQL

```bash
# Default: lost_and_found / root / password kosong / 127.0.0.1:3306
./scripts/local/mysql.sh use

# Atau tentukan parameter: database username password host port
./scripts/local/mysql.sh use lost_and_found root '' 127.0.0.1 3306
./scripts/local/mysql.sh seed
```

Helper membuat database jika klien `mysql` tersedia, menulis `.env`, migrasi, dan
membackup `.env` ke `storage/app/private/env-backups/`. `clear` juga mereset database
MySQL; konfirmasi diperlukan.

## Docker (app + MySQL)

```bash
cp .env.docker.example .env.docker

# Isi APP_KEY
php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"

# Wajib: isi DB_PASSWORD dan DB_ROOT_PASSWORD di .env.docker
# Opsional demo: RUN_SEEDER=true
docker compose --env-file .env.docker build
docker compose --env-file .env.docker up -d
```

Buka `http://localhost:8000`.

- Default `.env.docker.example` adalah profil **demo lokal** (`APP_ENV=local`,
  `RUN_SEEDER=false`, password DB kosong). Compose menolak build/start sampai
  `DB_PASSWORD` dan `DB_ROOT_PASSWORD` diisi.
- Untuk demo cepat, set `RUN_SEEDER=true`; jangan pakai di produksi.
- Untuk produksi Docker: `cp .env.docker.production.example .env.docker` (compose
  mengunci `env_file` ke `.env.docker`), isi rahasia dan `APP_URL` HTTPS, jalankan di
  belakang reverse proxy TLS, dan pastikan `RUN_SEEDER=false`. Contoh reverse proxy ada di
  [`deploy/nginx-docker.conf.example`](../deploy/nginx-docker.conf.example); isi
  `TRUSTED_PROXIES` dengan CIDR Docker bridge (mis. `172.16.0.0/12`), bukan `*`.
  Setelah container sehat, buat Admin pertama dengan
  `docker compose --env-file .env.docker exec app php artisan admin:create`.
- Port default hanya `127.0.0.1:8000:80` (tidak terbuka ke LAN).
- Reset total: `docker compose --env-file .env.docker down -v`
  (**menghapus database dan volume storage/KTP**).
- Log Apache: `docker compose --env-file .env.docker logs -f app`; log Laravel ada di
  volume `storage/logs/laravel.log`, bukan stdout container.
- Shell: `docker compose --env-file .env.docker exec app php artisan ...`.
- Kesehatan: `curl -fsS -H "Host: ${TRUSTED_HOSTS%%,*}" http://localhost:8000/up`.
  Healthcheck compose memakai endpoint ini dengan Host dari `TRUSTED_HOSTS`; pada
  profil produksi gunakan domain resmi, bukan `127.0.0.1`.

Arsitektur Docker:

```text
Browser -> app (PHP 8.4 + Apache, port 8000:80) -> db (MySQL 8.4, network internal)
                      |
                      +-- volume app_storage: /var/www/html/storage
                      +-- image berisi vendor + public/build
```

Entrypoint menjalankan package discovery, `storage:link`, config/route/view cache,
migrasi, dan seed opsional. `APP_KEY` wajib diisi.

## Produksi non-Docker

1. Clone repo dan checkout commit rilis.
2. `composer install --no-dev --optimize-autoloader`.
3. `cp .env.production.example .env`; isi `APP_KEY`, `APP_URL`, kredensial DB,
   `TRUSTED_PROXIES`, `TRUSTED_HOSTS`.
4. `npm ci && npm run build` (atau bangun aset di CI lalu bawa `public/build`).
5. `php artisan storage:link`.
6. `php artisan migrate --force` — **jangan** seed demo di produksi.
7. `php artisan admin:create` untuk membuat Admin pertama secara interaktif.
8. `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
9. Arahkan web server ke `public/`.
10. Aktifkan HTTPS, redirect HTTP→HTTPS, HSTS, dan cookie secure.
11. Pastikan test/Pint/audit sudah hijau di CI sebelum deploy; jangan menjalankan
    `php artisan test` di server produksi (`--no-dev` tidak memuat PHPUnit).

Contoh Nginx with TLS ada di [`deploy/nginx.conf.example`](../deploy/nginx.conf.example).
Untuk Apache, gunakan pola `docker/apache/000-default.conf`: `DocumentRoot` ke `public`,
`AllowOverride All`, `Options -Indexes`, dan mod_rewrite.

### Permission

```bash
chown -R www-data:www-data storage bootstrap/cache
chmod -R 750 storage bootstrap/cache
chmod -R 700 storage/app/private
chmod 600 .env .env.docker .env.docker.production
```

`.env` sebaiknya `600`. `storage/app/private` berisi KTP/selfie sehingga tidak boleh
memberi akses grup. Jangan menaruh `storage/`, `.env`, atau `vendor/` di document root.

## Environment produksi

Wajib:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY=` (hasil `php artisan key:generate --show`)
- `APP_URL=https://domain-resmi`
- `APP_TIMEZONE=Asia/Jakarta`
- `DB_CONNECTION=mysql` + kredensial kuat
- `SESSION_ENCRYPT=true`
- `SESSION_SECURE_COOKIE=true`
- `TRUSTED_PROXIES=` IP/CIDR proxy (jangan `*` bila tidak yakin)
- `TRUSTED_HOSTS=domain-resmi`
- `LOG_LEVEL=warning`
- `MAIL_MAILER` sesuai layanan email bila fitur email diaktifkan; saat ini tidak ada
  notifikasi email.

## Release checklist

- [ ] Branch rilis sudah berisi commit yang disetujui.
- [ ] `composer install --no-dev` sukses.
- [ ] `npm ci && npm run build` sukses.
- [ ] `php artisan test`, Pint, `composer audit`, `npm audit`.
- [ ] `php artisan migrate --force` (tanpa seed demo).
- [ ] `php artisan admin:create` — Admin pertama tersedia.
- [ ] `route:list` memastikan route admin/pengawas ber-middleware.
- [ ] Health check `/up` 200.
- [ ] Login Admin/Pengawas, buka dashboard, viewer identitas, dan ekspor laporan.
- [ ] HTTPS/HSTS/cookie secure aktif.
- [ ] Backup database + volume storage (KTP) terenkripsi.
- [ ] `main` menerima merge dari `dev` ( dilakukan maintainer, bukan agent).
- [ ] Tag rilis dan catatan rilis disimpan.

## Troubleshooting

| Gejala | Penyebab umum | Solusi |
| :--- | :--- | :--- |
| 404 di semua halaman | DocumentRoot bukan `public/` | Arahkan ke `public`, restart web server |
| 500 setelah deploy | `APP_KEY` kosong/permission storage | Isi key, `chown storage bootstrap/cache` |
| Aset tidak muncul | `public/build` tidak dibawa | `npm run build` atau copy dari CI |
| Gambar upload tidak tampil | `storage:link` belum | `php artisan storage:link` |
| Login gagal setelah HTTPS | cookie secure/domain | Periksa `SESSION_SECURE_COOKIE`, `SESSION_DOMAIN`, HTTPS proxy |
| Throttle memblokir semua staf | `TRUSTED_PROXIES` kosong | Isi IP proxy nyata |
| Seed produksi tidak membuat data | guard `APP_ENV=production` melewati seeder demo dengan warning (exit 0), bukan error | Buat Admin dengan `php artisan admin:create`; jangan seed demo |
| Docker app restart | password DB kosong / APP_KEY kosong | Isi `.env.docker` |
| Migrasi MySQL lambat | MySQL belum sehat | Tunggu healthcheck/`depends_on` |
