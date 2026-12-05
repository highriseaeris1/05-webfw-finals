#!/bin/sh

set -eu

cd /var/www/html

if [ -z "${APP_KEY:-}" ]; then
    echo "APP_KEY belum diisi. Salin .env.docker.example ke .env.docker lalu isi APP_KEY." >&2
    exit 1
fi

# Tolak APP_KEY yang formatnya salah sebelum config di-cache.
if ! php -r '$key = (string) getenv("APP_KEY"); if (str_starts_with($key, "base64:")) { $raw = base64_decode(substr($key, 7), true); exit($raw !== false && strlen($raw) === 32 ? 0 : 1); } exit(strlen($key) === 32 ? 0 : 1);'; then
    echo "APP_KEY tidak valid. Gunakan php artisan key:generate --show." >&2
    exit 1
fi

# Kontainer berjalan sebagai www-data; volume baru mewarisi ownership dari image.
mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache \
    storage/app/public \
    storage/app/private \
    storage/logs \
    bootstrap/cache

php artisan package:discover --ansi

if [ ! -L public/storage ]; then
    php artisan storage:link
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

# Migrasi otomatis hanya untuk lokal/demo; produksi memakai langkah rilis terpisah.
if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEEDER:-false}" = "true" ]; then
    php artisan db:seed --force
fi

exec "$@"
