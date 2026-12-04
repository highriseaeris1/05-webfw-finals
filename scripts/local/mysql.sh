#!/usr/bin/env bash

# Helper database MySQL/MariaDB untuk Linux.
set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
# shellcheck disable=SC1091
source "$SCRIPT_DIR/common.sh"

aksi="${1:-help}"

db_name="${LF_DB_DATABASE:-lost_and_found}"
db_user="${LF_DB_USERNAME:-root}"
db_pass="${LF_DB_PASSWORD-}"
db_host="${LF_DB_HOST:-127.0.0.1}"
db_port="${LF_DB_PORT:-3306}"

if [[ "$aksi" == "use" ]]; then
    db_name="${2:-$db_name}"
    db_user="${3:-$db_user}"
    db_pass="${4-$db_pass}"
    db_host="${5:-$db_host}"
    db_port="${6:-$db_port}"
fi

validasi_mysql() {
    [[ "$db_name" =~ ^[A-Za-z0-9_]+$ ]] || fail "Nama database hanya boleh berisi huruf, angka, dan garis bawah."
    [[ "$db_port" =~ ^[0-9]+$ ]] || fail "Port MySQL harus berupa angka."
}

buat_database() {
    if ! command -v mysql >/dev/null 2>&1; then
        info "MYSQL" "Klien mysql tidak ditemukan; lewati pembuatan database."
        info "MYSQL" "Pastikan database '$db_name' sudah dibuat manual."
        return 0
    fi

    info "MYSQL" "Membuat database '$db_name' jika belum ada."

    if [[ -n "$db_pass" ]]; then
        MYSQL_PWD="$db_pass" mysql --protocol=TCP -h "$db_host" -P "$db_port" -u "$db_user" \
            -e "CREATE DATABASE IF NOT EXISTS \`$db_name\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    else
        mysql --protocol=TCP -h "$db_host" -P "$db_port" -u "$db_user" \
            -e "CREATE DATABASE IF NOT EXISTS \`$db_name\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    fi
}

case "$aksi" in
    use)
        require_php
        ensure_env
        validasi_mysql
        buat_database
        backup_env

        update_env \
            DB_CONNECTION mysql \
            DB_HOST "$db_host" \
            DB_PORT "$db_port" \
            DB_DATABASE "$db_name" \
            DB_USERNAME "$db_user" \
            DB_PASSWORD "$db_pass"

        info "DB" "MySQL: $db_user@$db_host:$db_port/$db_name"
        artisan config:clear
        artisan migrate --force
        info "SELESAI" "Database MySQL siap digunakan."
        ;;

    seed)
        require_php
        ensure_env
        assert_connection mysql
        seed_demo
        info "SELESAI" "Data contoh MySQL dibuat atau dilengkapi."
        ;;

    clear)
        require_php
        ensure_env
        assert_connection mysql
        confirm_or_force "${2:-}" "Hapus SELURUH data lokal MySQL dan berkas contoh?"
        artisan config:clear
        artisan migrate:fresh --force
        clear_demo_files
        info "SELESAI" "Database MySQL direset dan data contoh dihapus."
        ;;

    help|--help|-h)
        cat <<'EOF'
Penggunaan: scripts/local/mysql.sh <aksi> [database] [username] [password] [host] [port]

Aksi:
  use       Set .env ke MySQL, buat database jika perlu, lalu migrasi
  seed      Migrasi lalu isi data contoh (idempotent)
  clear     Hapus seluruh data lokal dan berkas contoh (butuh konfirmasi)
  help      Tampilkan bantuan

Default dapat diubah lewat environment:
  LF_DB_DATABASE (lost_and_found), LF_DB_USERNAME (root),
  LF_DB_PASSWORD (kosong), LF_DB_HOST (127.0.0.1), LF_DB_PORT (3306)

Contoh:
  ./scripts/local/mysql.sh use
  ./scripts/local/mysql.sh use lost_and_found root '' 127.0.0.1 3306
  ./scripts/local/mysql.sh seed
  ./scripts/local/mysql.sh clear --force
EOF
        ;;

    *)
        fail "Aksi tidak dikenal: $aksi. Jalankan 'help' untuk daftar aksi."
        ;;
esac
