#!/usr/bin/env bash

set -euo pipefail

# Backup database dan berkas privat Lost and Found dari stack Docker.
# Jalankan di host setelah stack aktif; simpan hasilnya di lokasi off-host.

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT_DIR"

COMPOSE_FILE="${COMPOSE_FILE:-docker-compose.yml}"
ENV_FILE="${ENV_FILE:-.env.docker}"
BACKUP_DIR="${BACKUP_DIR:-/var/backups/lost-found}"
RETENTION_DAYS="${RETENTION_DAYS:-14}"
STAMP="$(date +%Y%m%d_%H%M%S)"

mkdir -p "$BACKUP_DIR"

COMPOSE=(docker compose --env-file "$ENV_FILE" -f "$COMPOSE_FILE")

DB_FILE="$BACKUP_DIR/lost-found-db-$STAMP.sql.gz"
STORAGE_FILE="$BACKUP_DIR/lost-found-storage-$STAMP.tar.gz"

echo "[backup] Database -> $DB_FILE"
"${COMPOSE[@]}" exec -T db sh -c 'exec mysqldump --single-transaction --routines --triggers --no-tablespaces -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$DB_FILE"

echo "[backup] Berkas privat dan publik -> $STORAGE_FILE"
"${COMPOSE[@]}" exec -T app tar -C /var/www/html/storage/app -czf - private public > "$STORAGE_FILE"

chmod 600 "$DB_FILE" "$STORAGE_FILE"

# Enkripsi opsional dengan age bila resepien disediakan.
if [ -n "${BACKUP_AGE_RECIPIENT:-}" ]; then
    if command -v age >/dev/null 2>&1; then
        age -r "$BACKUP_AGE_RECIPIENT" -o "$DB_FILE.age" "$DB_FILE"
        age -r "$BACKUP_AGE_RECIPIENT" -o "$STORAGE_FILE.age" "$STORAGE_FILE"
        rm -f "$DB_FILE" "$STORAGE_FILE"
    else
        echo "[backup] age tidak tersedia; berkas dibiarkan tidak terenkripsi." >&2
    fi
fi

find "$BACKUP_DIR" -type f -name 'lost-found-*' -mtime +"$RETENTION_DAYS" -delete

echo "[backup] Selesai. Simpan salinan terenkripsi di lokasi off-host."
