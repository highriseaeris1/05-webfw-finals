# Panduan Kontribusi

Dokumen ini merangkum struktur branch, alur kerja pengembangan, dan standar kode untuk repositori **Lost and Found Fasilkom UNSIKA**.

## Struktur Branch

| Branch | Fungsi |
| :--- | :--- |
| `main` | Branch rilis dan produksi stabil |
| `dev` | Branch integrasi bersama yang menerima pull request dari branch kerja |
| `devs/<nama>` | Branch kerja pribadi masing-masing pengembang |

Jangan melakukan push langsung ke `main` atau `dev` tanpa pull request, dan jangan mengubah berkas migrasi database yang sudah masuk ke `dev`. Buat berkas migrasi baru (`php artisan make:migration`) untuk setiap perubahan skema.

## Alur Kerja Standar

```bash
git switch devs/<nama>
git fetch origin
git merge origin/dev
```

Sebelum membuka pull request menuju `dev`, pastikan seluruh pemeriksaan berikut lolos:

```bash
composer check
composer audit
npm audit --audit-level=high
npm run build
```

Gunakan format Conventional Commits Bahasa Indonesia tanpa kurung scope, misalnya:

- `feat: tambah ...`
- `fix: perbaiki ...`
- `docs: perbarui ...`
- `chore: ...`

## Standar Kode dan Keamanan

- Pisahkan aturan validasi ke dalam Form Request dan logika transaksi ke dalam Service.
- Bungkus mutasi lintas tabel menggunakan `DB::transaction()` dan `lockForUpdate()`.
- Gunakan `App\Support\SqlLike::whereContains()` untuk pencarian `LIKE`.
- Jangan menaruh `<style>` atau event handler JavaScript inline pada template Blade agar CSP strict tetap berlaku.
- Jangan pernah meng-commit `.env`, kredensial, berkas KTP/selfie pengguna, atau database lokal. Baca [`SECURITY.md`](SECURITY.md) dan [`docs/05-development-and-testing.md`](docs/05-development-and-testing.md) sebelum melakukan perubahan.
