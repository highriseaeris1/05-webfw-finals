# 05: Database dan Model Data

## Ringkasan skema

Database mencakup tabel bawaan framework Laravel (`password_reset_tokens`, `sessions`,
`cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`), tabel `users` (dengan kolom
tambahan aplikasi), serta delapan tabel domain berikut:

| Tabel | Fungsi |
| :--- | :--- |
| `users` (dengan kolom tambahan) | Akun Admin dan Pengawas |
| `kategori` | Data master kategori barang |
| `barang` | Data master barang temuan |
| `permintaan` | Header transaksi pengajuan pengambilan |
| `detail_permintaan` | Relasi barang pada setiap permintaan |
| `riwayat_pengambilan` | Arsip penyerahan barang kepada pemilik |
| `usulan_pemusnahan` | Usulan pemusnahan oleh Admin dan keputusan Pengawas |
| `kode_permintaan_sequences` | Sequence nomor permintaan dan kode resi |
| `audit_logs` | Jejak akses dan aksi sensitif |

## Detail kolom

### `users`

Kolom bawaan Laravel: `id`, `name`, `email` (unique), `email_verified_at`, `password`,
`remember_token`, `created_at`, `updated_at`.

Tambahan dari `2026_11_26_000001_add_account_fields_to_users_table`:

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `username` | string | nullable, unique |
| `role` | string | default `pengawas`, index; nilai aplikasi `admin` atau `pengawas` |
| `is_active` | boolean | default `true` |

### `kategori`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `nama_kategori` | string(50) | unique |

### `barang`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `kategori_id` | FK | `kategori.id`, `restrictOnDelete` |
| `nama_barang` | string(100) | wajib |
| `nama_penemu` | string(100) | nullable (penemu boleh anonim; khusus panel Admin) |
| `lokasi_penemuan` | string(150) | nullable di DB; wajib saat tambah, opsional saat edit; khusus panel Admin |
| `tanggal_ditemukan` | date | wajib |
| `deskripsi` | text | wajib |
| `foto` | string(255) | nullable di DB, path disk publik; wajib diisi saat tambah |
| `status` | enum | `tersedia`, `diajukan`, `terambil`, `dimusnahkan`; default `tersedia` |
| `created_at` | datetime | `useCurrent` |

Tabel ini tidak memiliki `updated_at`; model menetapkan `UPDATED_AT = null`.

### `permintaan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `nomor_permintaan` | string(20) | unique, format `REQ-0001` |
| `kode_resi` | string(20) | unique, format `LF-YYYYMMDD-0001` |
| `nama_pemohon` | string(100) | wajib |
| `email` | string(100) | wajib |
| `npm_nik` | string(20) | wajib |
| `foto_identitas` | string(255) | path disk privat |
| `foto_selfie` | string(255) | path disk privat |
| `status` | enum | `diajukan`, `disetujui`, `diambil`, `ditolak`; default `diajukan` |
| `alasan_admin` | text | nullable |
| `tanggal_pengajuan` | datetime | wajib |
| `consent_at` | timestamp | nullable, waktu persetujuan pemrosesan data |
| `diproses_oleh` | FK `users.id` | nullable |
| `tanggal_diproses` | datetime | nullable |

Tabel ini tidak menggunakan kolom `created_at` dan `updated_at`.

### `detail_permintaan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `permintaan_id` | FK | `permintaan.id`, `restrictOnDelete` |
| `barang_id` | FK | `barang.id`, `restrictOnDelete` |
| Indeks unik | unique | `(permintaan_id, barang_id)` |

Tanpa timestamps.

### `riwayat_pengambilan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `permintaan_id` | FK | `permintaan.id`, `restrictOnDelete` |
| `barang_id` | FK | `barang.id`, `restrictOnDelete` |
| `admin_id` | FK `users.id` | `restrictOnDelete` |
| `tanggal_diambil` | datetime | wajib |

Tanpa timestamps.

### `usulan_pemusnahan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `barang_id` | FK | `barang.id`, `restrictOnDelete` |
| `diajukan_oleh` | FK `users.id` | `restrictOnDelete` |
| `disetujui_oleh` | FK `users.id` | nullable, `restrictOnDelete` |
| `status` | enum | `diajukan`, `disetujui`, `ditolak`; default `diajukan` |
| `alasan` | text | nullable |
| `alasan_pengawas` | text | nullable |
| `tanggal_pengajuan` | datetime | wajib |
| `tanggal_keputusan` | datetime | nullable |

Tanpa timestamps.

### `kode_permintaan_sequences`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `scope` | string(40) | unique (`resi:YYYYMMDD` atau `nomor`) |
| `urutan` | unsigned bigint | default 0 |

### `audit_logs`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `user_id` | FK `users.id` | nullable, `nullOnDelete` |
| `action` | string(100) | nama aksi, contoh `identitas.view` |
| `subject_type` | string | nullable, morph |
| `subject_id` | bigint | nullable, morph |
| `metadata` | json | nullable; berisi route/periode, tanpa nama, NIK, email, atau isi berkas |
| `ip_address` | string(45) | nullable |
| `user_agent` | string(255) | nullable |
| `created_at` | timestamp | nullable, index |

## Enum aplikasi

- `UserRole`: `admin`, `pengawas`.
- `StatusBarang`: `tersedia`, `diajukan`, `terambil`, `dimusnahkan`.
- `StatusPermintaan`: `diajukan`, `disetujui`, `diambil`, `ditolak`.
- `StatusUsulanPemusnahan`: `diajukan`, `disetujui`, `ditolak`.

Transisi sah ditegakkan di enum dan service. Label tampilan setiap enum membaca kamus
`lang/{id,en}/enums.php` sesuai bahasa aktif.

## Relasi Eloquent

```text
Kategori hasMany Barang
Barang belongsTo Kategori
Barang hasMany DetailPermintaan
Barang hasMany RiwayatPengambilan
Barang hasMany UsulanPemusnahan
Permintaan belongsTo User (pemroses)
Permintaan hasMany DetailPermintaan
Permintaan hasMany RiwayatPengambilan
DetailPermintaan belongsTo Permintaan
DetailPermintaan belongsTo Barang
RiwayatPengambilan belongsTo Permintaan, Barang, User (admin)
UsulanPemusnahan belongsTo Barang, User (diajukan_oleh, disetujui_oleh)
AuditLog belongsTo User; morphTo subject
```

## Aturan integritas

- `kode_resi` dan `nomor_permintaan` bersifat unik.
- Pasangan `(permintaan_id, barang_id)` bersifat unik.
- Foreign key memakai `restrictOnDelete` untuk menjaga arsip; aplikasi menolak
  penghapusan barang atau kategori yang masih memiliki relasi.
- Service menyinkronkan `barang.status` pada setiap pengajuan, penolakan, pengambilan,
  dan persetujuan pemusnahan.
- Satu barang hanya boleh memiliki satu permintaan aktif, dijaga melalui transaksi,
  `lockForUpdate()`, dan pengecekan relasi.
- `audit_logs.user_id` boleh null agar catatan audit tetap tersimpan meski akun dihapus
  (aplikasi sendiri hanya menonaktifkan akun).

## Urutan migration

1. `0001_01_01_000000_create_users_table`
2. `0001_01_01_000001_create_cache_table`
3. `0001_01_01_000002_create_jobs_table`
4. `2026_11_26_000001_add_account_fields_to_users_table`
5. `2026_11_26_155908_create_permintaan_table`
6. `2026_11_27_000001_create_kategori_table`
7. `2026_11_27_000002_create_barang_table`
8. `2026_11_27_000003_create_detail_permintaan_table`
9. `2026_11_27_000004_create_riwayat_pengambilan_table`
10. `2026_11_27_000005_create_usulan_pemusnahan_table`
11. `2026_11_29_000006_create_kode_permintaan_sequences_table`
12. `2026_11_29_000007_add_consent_to_permintaan_table`
13. `2026_11_29_000008_create_audit_logs_table`
14. `2026_12_04_000001_add_lokasi_penemuan_and_make_nama_penemu_nullable_to_barang_table`

Jangan mengubah migration yang sudah masuk ke `dev`; buat migration baru untuk setiap
perubahan skema.

Rollback migration `2026_12_04_000001` bersifat destruktif: kolom `lokasi_penemuan`
dihapus dan nilai NULL pada `nama_penemu` diganti menjadi string kosong sebelum kolom
dikembalikan ke NOT NULL. Jalankan rollback hanya pada lingkungan pengembangan.

## Seeder dan data demo

`DatabaseSeeder` memanggil lima seeder secara idempotent:

- `UserSeeder`: 3 akun (2 Admin, 1 Pengawas; satu Admin nonaktif).
- `KategoriSeeder`: 5 kategori.
- `BarangSeeder`: 40 barang dengan variasi umur; `lokasi_penemuan` belum diisi sehingga
  daftar filter lokasi terisi setelah data ditambah atau diedit di panel Admin.
- `PermintaanSeeder`: 30 transaksi beserta detail dan riwayat dengan data deterministik
  tanpa bergantung pada Faker.
- `DemoBerkasSeeder`: 60 berkas JPEG contoh (30 KTP/KTM dan 30 selfie) di disk privat.

Seluruh seeder demo dilewati otomatis saat `APP_ENV=production`.

## Perbedaan dengan ERD awal

- Tabel `admin` diganti menjadi tabel `users` dengan kolom `role`.
- Kolom `permintaan.nama` menjadi `nama_pemohon`.
- Referensi `admin_id` dan `user_id` diselaraskan ke foreign key `users`.
- Ditambahkan tabel `usulan_pemusnahan`, `kode_permintaan_sequences`, `audit_logs`, serta
  kolom `consent_at`.
- `barang.status` menambahkan nilai `dimusnahkan`.
- `barang` menambahkan kolom `lokasi_penemuan` (string 150, nullable) dan melonggarkan
  `nama_penemu` menjadi nullable.
