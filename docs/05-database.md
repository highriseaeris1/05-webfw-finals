# 05 — Database dan Model Data

## Ringkasan skema

Database final memiliki tabel framework Laravel (`users`, `password_reset_tokens`,
`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`) dan tabel domain:

| Tabel | Fungsi |
| :--- | :--- |
| `users` + kolom tambahan | akun Admin/Pengawas |
| `kategori` | master kategori barang |
| `barang` | master barang temuan |
| `permintaan` | header transaksi pengambilan |
| `detail_permintaan` | relasi banyak barang per permintaan |
| `riwayat_pengambilan` | arsip penyerahan barang |
| `usulan_pemusnahan` | usulan Admin + keputusan Pengawas |
| `kode_permintaan_sequences` | sequence kode resi/nomor |
| `audit_logs` | jejak akses/aksi sensitif |

## Detail kolom

### `users`

Kolom bawaan Laravel: `id`, `name`, `email` (unique), `email_verified_at`, `password`,
`remember_token`, `created_at`, `updated_at`.

Tambahan dari `2026_11_26_000001_add_account_fields_to_users_table`:

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `username` | string | nullable, unique |
| `role` | string | default `pengawas`, index; nilai aplikasi `admin`/`pengawas` |
| `is_active` | boolean | default true |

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
| `nama_penemu` | string(100) | nullable — penemu boleh anonim/tidak dicatat |
| `lokasi_penemuan` | string(150) | nullable di DB; wajib diisi saat tambah barang, opsional saat edit; hanya panel admin |
| `tanggal_ditemukan` | date | wajib |
| `deskripsi` | text | wajib |
| `foto` | string(255) | nullable, path disk publik |
| `status` | enum | `tersedia`, `diajukan`, `terambil`, `dimusnahkan`; default `tersedia` |
| `created_at` | datetime | useCurrent |

Tidak ada `updated_at`; model menetapkan `UPDATED_AT = null`.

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

Tidak ada `created_at`/`updated_at`.

### `detail_permintaan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `permintaan_id` | FK | `permintaan.id`, restrict |
| `barang_id` | FK | `barang.id`, restrict |
| — | unique | `(permintaan_id, barang_id)` |

Tidak ada timestamps.

### `riwayat_pengambilan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `permintaan_id` | FK | restrict |
| `barang_id` | FK | restrict |
| `admin_id` | FK `users.id` | restrict |
| `tanggal_diambil` | datetime | wajib |

Tidak ada timestamps.

### `usulan_pemusnahan`

| Kolom | Tipe | Aturan |
| :--- | :--- | :--- |
| `id` | bigint | PK |
| `barang_id` | FK | restrict |
| `diajukan_oleh` | FK `users.id` | restrict |
| `disetujui_oleh` | FK `users.id` | nullable, restrict |
| `status` | enum | `diajukan`, `disetujui`, `ditolak`; default `diajukan` |
| `alasan` | text | nullable |
| `alasan_pengawas` | text | nullable |
| `tanggal_pengajuan` | datetime | wajib |
| `tanggal_keputusan` | datetime | nullable |

Tidak ada timestamps.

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
| `user_id` | FK `users.id` | nullable, nullOnDelete |
| `action` | string(100) | nama aksi, mis. `identitas.view` |
| `subject_type` | string | nullable, morph |
| `subject_id` | bigint | nullable, morph |
| `metadata` | json | nullable; route/tanggal, tanpa nama/NIK/email/isi berkas |
| `ip_address` | string(45) | nullable |
| `user_agent` | string(255) | nullable |
| `created_at` | timestamp | nullable, index |

## Enum aplikasi

- `UserRole`: `admin`, `pengawas`.
- `StatusBarang`: `tersedia`, `diajukan`, `terambil`, `dimusnahkan`.
- `StatusPermintaan`: `diajukan`, `disetujui`, `diambil`, `ditolak`.
- `StatusUsulanPemusnahan`: `diajukan`, `disetujui`, `ditolak`.

Transisi sah dijaga di enum/service, bukan hanya di UI.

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
RiwayatPengambilan belongsTo Permintaan/Barang/User(admin)
UsulanPemusnahan belongsTo Barang/User(diajukan_oleh, disetujui_oleh)
AuditLog belongsTo User; morphTo subject
```

## Aturan integritas

- `kode_resi` dan `nomor_permintaan` unik.
- `(permintaan_id, barang_id)` unik.
- FK memakai `restrictOnDelete` untuk menjaga arsip; penghapusan barang/kategori yang
  masih terkait ditolak di aplikasi.
- `barang.status` disinkronkan oleh service saat pengajuan, penolakan, pengambilan,
  dan pemusnahan.
- Satu barang hanya boleh punya satu permintaan aktif; dijaga transaksi + lock +
  pengecekan relasi.
- `audit_logs.user_id` boleh null agar riwayat aksi tetap ada bila user dihapus
  (aplikasi tidak menghapus user, hanya menonaktifkan).

## Migration

Urutan:

1. `0001_01_01_*` — tabel framework Laravel.
2. `2026_11_26_000001_add_account_fields_to_users_table`
3. `2026_11_26_155908_create_permintaan_table`
4. `2026_11_27_000001_create_kategori_table`
5. `2026_11_27_000002_create_barang_table`
6. `2026_11_27_000003_create_detail_permintaan_table`
7. `2026_11_27_000004_create_riwayat_pengambilan_table`
8. `2026_11_27_000005_create_usulan_pemusnahan_table`
9. `2026_11_29_000006_create_kode_permintaan_sequences_table`
10. `2026_11_29_000007_add_consent_to_permintaan_table`
11. `2026_11_29_000008_create_audit_logs_table`
12. `2026_12_04_000001_add_lokasi_penemuan_and_make_nama_penemu_nullable_to_barang_table`

Jangan mengubah migration yang sudah masuk `dev`; buat migration baru untuk perubahan.

Rollback migration `2026_12_04_000001` bersifat destruktif: `lokasi_penemuan` dihapus dan
`nama_penemu` NULL diubah menjadi `''` sebelum kolom dikembalikan ke NOT NULL. Kode yang
masih memakai `lokasi_penemuan` harus ikut di-revert; rollback hanya untuk lingkungan dev,
bukan produksi.

## Seeder dan data demo

`DatabaseSeeder` memanggil:

- `UserSeeder` — 3 akun (2 Admin + 1 Pengawas; satu Admin nonaktif).
- `KategoriSeeder` — 5 kategori.
- `BarangSeeder` — 40 barang dengan variasi umur; **belum mengisi `lokasi_penemuan`**,
  jadi filter/datalist lokasi kosong sampai data diedit lewat panel admin.
- `PermintaanSeeder` — 30 transaksi + detail + riwayat; data deterministik
  (tidak memakai Faker agar image produksi tanpa dev-dependency tetap bisa seed).
- `DemoBerkasSeeder` — 60 JPEG contoh (30 KTP/KTM + 30 selfie) di disk privat.

`DatabaseSeeder` menolak berjalan saat `APP_ENV=production`. Data demo hanya untuk
lokal/demo, bukan produksi.

## Perbedaan dengan ERD lama

- ERD lama memakai tabel `admin`; implementasi memakai `users` + `role`.
- `permintaan.nama` menjadi `nama_pemohon`.
- `admin_id`/`user_id` diselaraskan ke FK `users`.
- Ditambah `usulan_pemusnahan`, `kode_permintaan_sequences`, `audit_logs`, dan
  `consent_at`.
- `barang.status` mendapat status `dimusnahkan`.
- `barang` mendapat `lokasi_penemuan` (string 150, nullable) di luar kamus data awal,
  dan `nama_penemu` dilonggarkan menjadi nullable.
