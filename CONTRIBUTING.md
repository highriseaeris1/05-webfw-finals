# Contributing

Panduan ini merangkum alur kerja lima anggota tim dan aturan kontribusi pada repositori.
Detail pemetaan tugas ada di [`docs/10-team-and-task-mapping.md`](docs/10-team-and-task-mapping.md)
dan panduan deployment di [`docs/08-deployment.md`](docs/08-deployment.md).

## Struktur branch

| Branch | Fungsi |
| :--- | :--- |
| `main` | Branch rilis dan demo akhir; dikelola oleh Repository Maintainer (Hideo Kojima) |
| `dev` | Branch integrasi bersama; menerima pull request dari branch anggota |
| `devs/<nama>` | Branch kerja pribadi masing-masing anggota |
| `archive/*` | Arsip historis read-only |

Jangan melakukan push langsung ke `main` atau `dev`, jangan memakai `--force`, dan jangan
mengubah berkas migration yang sudah masuk ke `dev`. Buat migration baru untuk setiap
perubahan skema basis data.

## Alur kerja

```bash
git switch devs/<nama>
git fetch origin
git merge origin/dev
```

Kerjakan perubahan dalam unit kecil, lalu jalankan pemeriksaan berikut sebelum membuka
pull request:

```bash
php artisan test
vendor/bin/pint --test
composer audit
npm audit
npm run build
```

Tulis pesan commit memakai Conventional Commits Bahasa Indonesia tanpa scope, misalnya:
`feat: tambah ...`, `fix: perbaiki ...`, `chore: ...`, `docs: ...`.

Buka pull request menuju `dev` dan minta Repository Maintainer meninjau lalu menggabungkannya.

## Dokumentasi

- Dokumentasi aktif: [`docs/README.md`](docs/README.md).
- Dokumen historis: [`docs/archive/`](docs/archive/README.md). Jangan ubah isi arsip
  kecuali untuk koreksi yang disetujui tim.

## Keamanan

Baca [`SECURITY.md`](SECURITY.md). Jangan pernah meng-commit data pribadi, `.env`,
berkas KTP/selfie, database lokal, atau berkas backup ke repositori.
