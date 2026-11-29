#!/usr/bin/env bash

# Fungsi bersama untuk helper database lokal.
set -euo pipefail

SCRIPT_DIR="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(cd -- "$SCRIPT_DIR/../.." && pwd)"
ENV_FILE="$ROOT_DIR/.env"
ENV_EXAMPLE="$ROOT_DIR/.env.example"
BACKUP_DIR="$ROOT_DIR/storage/app/private/env-backups"

info() {
    printf '\n[%s] %s\n' "$1" "$2"
}

fail() {
    printf 'Error: %s\n' "$1" >&2
    exit 1
}

require_php() {
    command -v php >/dev/null 2>&1 || fail "PHP tidak ditemukan di PATH."
    [[ -f "$ROOT_DIR/artisan" ]] || fail "artisan tidak ditemukan. Jalankan helper dari repositori Laravel."
}

ensure_env() {
    if [[ ! -f "$ENV_FILE" ]]; then
        [[ -f "$ENV_EXAMPLE" ]] || fail ".env dan .env.example tidak ditemukan."
        cp "$ENV_EXAMPLE" "$ENV_FILE"
        info "ENV" ".env dibuat dari .env.example"
    fi
}

backup_env() {
    mkdir -p "$BACKUP_DIR"
    local backup
    backup="$BACKUP_DIR/env-$(date +%Y%m%d-%H%M%S)"
    cp "$ENV_FILE" "$backup"
    chmod 600 "$backup" 2>/dev/null || true
    info "ENV" "Backup .env: ${backup#"$ROOT_DIR"/}"
}

update_env() {
    # Nilai dikirim sebagai pasangan KEY VALUE agar password/path berspasi aman.
    php "$SCRIPT_DIR/update-env.php" "$ENV_FILE" "$@"
    chmod 600 "$ENV_FILE" 2>/dev/null || true
}

artisan() {
    (cd "$ROOT_DIR" && php artisan "$@")
}

current_db_connection() {
    local value
    value="$(grep -E '^DB_CONNECTION=' "$ENV_FILE" 2>/dev/null | tail -n 1 | cut -d= -f2- | tr -d '"' | tr -d "'" || true)"
    printf '%s' "${value:-}"
}

assert_connection() {
    local expected="$1"
    local current
    current="$(current_db_connection)"

    [[ "$current" == "$expected" ]] || fail "DB_CONNECTION saat ini '${current:-kosong}', bukan '$expected'. Jalankan aksi 'use' terlebih dahulu."
}

confirm_or_force() {
    local force="${1:-}"
    local prompt="$2"

    if [[ "$force" == "--force" ]]; then
        return 0
    fi

    if [[ ! -t 0 ]]; then
        fail "Aksi ini membutuhkan konfirmasi. Gunakan --force untuk lingkungan non-interaktif."
    fi

    read -r -p "$prompt [y/N] " jawaban

    [[ "$jawaban" =~ ^[Yy]$ ]] || {
        info "BATAL" "Tidak ada perubahan."
        exit 0
    }
}

clear_demo_files() {
    local base="$ROOT_DIR/storage/app/private/pengajuan"
    local jumlah=0

    shopt -s nullglob
    local files=("$base"/identitas/contoh-*.jpg "$base"/selfie/contoh-*.jpg)
    if (( ${#files[@]} > 0 )); then
        rm -f -- "${files[@]}"
        jumlah=${#files[@]}
    fi
    shopt -u nullglob

    info "BERKAS" "Menghapus $jumlah berkas contoh (jika ada)."
}

seed_demo() {
    artisan config:clear
    artisan migrate --force
    artisan db:seed --force
}
