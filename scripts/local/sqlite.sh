#!/usr/bin/env bash

# Helper database SQLite untuk Linux.
set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
# shellcheck disable=SC1091
source "$SCRIPT_DIR/common.sh"

aksi="${1:-help}"

ensure_sqlite_file() {
    mkdir -p "$ROOT_DIR/database"
    [[ -f "$ROOT_DIR/database/database.sqlite" ]] || touch "$ROOT_DIR/database/database.sqlite"
}

case "$aksi" in
    use)
        require_php
        ensure_env
        backup_env
        ensure_sqlite_file

        update_env \
            DB_CONNECTION sqlite \
            DB_DATABASE "$ROOT_DIR/database/database.sqlite" \
            DB_HOST "" \
            DB_PORT "" \
            DB_USERNAME "" \
            DB_PASSWORD ""

        info "DB" "SQLite: database/database.sqlite"
        artisan config:clear
        artisan migrate --force
        info "SELESAI" "Database SQLite siap digunakan."
        ;;

    seed)
        require_php
        ensure_env
        assert_connection sqlite
        ensure_sqlite_file
        seed_demo
        info "SELESAI" "Data contoh SQLite dibuat atau dilengkapi."
        ;;

    clear)
        require_php
        ensure_env
        assert_connection sqlite
        ensure_sqlite_file
        confirm_or_force "${2:-}" "Hapus SELURUH data lokal SQLite dan berkas contoh?"
        artisan config:clear
        artisan migrate:fresh --force
        clear_demo_files
        info "SELESAI" "Database SQLite direset dan data contoh dihapus."
        ;;

    help|--help|-h)
        cat <<'EOF'
Penggunaan: scripts/local/sqlite.sh <aksi> [--force]

Aksi:
  use       Set .env ke SQLite, buat database/database.sqlite, lalu migrasi
  seed      Migrasi lalu isi data contoh (idempotent)
  clear     Hapus seluruh data lokal dan berkas contoh (butuh konfirmasi)
  help      Tampilkan bantuan

Contoh:
  ./scripts/local/sqlite.sh use
  ./scripts/local/sqlite.sh seed
  ./scripts/local/sqlite.sh clear
  ./scripts/local/sqlite.sh clear --force
EOF
        ;;

    *)
        fail "Aksi tidak dikenal: $aksi. Jalankan 'help' untuk daftar aksi."
        ;;
esac
