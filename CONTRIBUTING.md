# Contributing

Panduan ini merangkum alur kerja lima anggota dan aturan kontribusi. Detail historis
ada di [`docs/10-team-and-task-mapping.md`](docs/10-team-and-task-mapping.md) dan
[`docs/archive/Workflow.md`](docs/archive/Workflow.md).

## Branch

- `main` — rilis/demo akhir; hanya maintainer (Hideo Kojima).
- `dev` — integrasi; pull request dari branch anggota.
- `devs/<nama>` — branch kerja pribadi.
- `archive/*` — read-only.

Jangan push langsung ke `main`/`dev`, jangan `--force`, dan jangan mengubah migration
yang sudah masuk `dev`; buat migration baru.

## Alur kerja

```bash
git switch devs/<nama>
git fetch origin
git merge origin/dev
```

Kerjakan satu unit kecil, lalu:

```bash
php artisan test
vendor/bin/pint --test
composer audit
npm audit
npm run build
```

Commit memakai Conventional Commits Bahasa Indonesia tanpa scope, mis.
`feat: tambah ...`, `fix: perbaiki ...`, `chore: ...`, `docs: ...`.
Buka PR ke `dev` dan minta maintainer meninjau/menggabungkan.

## Dokumentasi

- Dokumentasi aktif: [`docs/README.md`](docs/README.md).
- Arsip prompt log historis: [`docs/archive/prompt-logs/`](docs/archive/prompt-logs/) (pencatatan prompt log baru sudah dihentikan).
- Dokumen historis: [`docs/archive/`](docs/archive/README.md).
- Jangan mengubah arsip kecuali untuk koreksi yang disetujui.

## Keamanan

Lihat [`SECURITY.md`](SECURITY.md). Jangan commit data pribadi, `.env`, KTP/selfie,
database lokal, atau backup.
