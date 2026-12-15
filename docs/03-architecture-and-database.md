# 03: Arsitektur dan Database

## Pola Arsitektur

Aplikasi memakai arsitektur berlapis Laravel agar logika bisnis tidak menumpuk di controller atau tampilan:

1. **Routing dan Middleware (`routes/web.php`, `bootstrap/app.php`)**: Memisahkan rute publik, tamu (`guest`), panel terautentikasi (`auth`, `active`, `password.changed`), khusus Admin (`role:admin`), dan khusus Pengawas (`role:pengawas`). Middleware global `ContentSecurityPolicy`, `SecurityHeaders`, `SetLocale`, `EnsureSingleSession`, dan `AuditSensitiveAccess` melindungi seluruh permintaan termasuk halaman galat.
2. **Form Request (`app/Http/Requests/`)**: Menvalidasi masukan, membersihkan spasi/format nomor WhatsApp dan teks sebelum validasi, serta memanfaatkan pesan validasi terlokalisasi di `lang/{id,en}/validation.php`.
3. **Controller (`app/Http/Controllers/`)**: Menjaga alur tetap ringkas dengan memanggil Service untuk mutasi lintas tabel dan `App\Support\SqlLike` untuk pencarian `LIKE` portabel yang aman dari injeksi wildcard `%` dan `_`.
4. **Service dan Ekspor (`app/Services/`, `app/Exports/`)**: Menangani aturan transaksi (`DB::transaction`, `lockForUpdate`), pembangkitan kode resi (`KodePermintaanGenerator`), pengajuan (`PengajuanService`), transisi status (`StatusPermintaanService`), pemusnahan (`PemusnahanService`), arsip ZIP (`ArsipDataService`), avatar staf (`UserAvatarService`), laporan (`LaporanPermintaanService`, `LaporanPermintaanExport`), dan audit (`AuditLogger`).
5. **Model dan Enum (`app/Models/`, `app/Enums/`)**: Mendefinisikan `$fillable` dan `$hidden` secara eksplisit serta menegakkan aturan transisi status pada enum `StatusBarang`, `StatusPermintaan`, dan `StatusUsulanPemusnahan`.

## Struktur Direktori Utama

| Direktori / Berkas | Fungsi |
| :--- | :--- |
| `app/Enums/` | `UserRole`, `StatusBarang`, `StatusPermintaan`, `StatusUsulanPemusnahan` |
| `app/Http/Controllers/` | Controller publik, auth, profil/avatar panel, modul `Admin/`, dan `Pengawas/` |
| `app/Http/Middleware/` | `ContentSecurityPolicy`, `SecurityHeaders`, `SensitiveResponseHeaders`, `EnsureSingleSession`, `EnsureUserIsActive`, `EnsurePasswordChanged`, `EnsureUserHasRole`, `AuditSensitiveAccess`, `SetLocale` |
| `app/Services/` | Logika transaksi bisnis, arsip ZIP terenkripsi, avatar, audit, dan kode resi |
| `app/Support/` | Helper pencarian aman (`SqlLike`) |
| `database/migrations/` | Skema tabel aplikasi |
| `resources/views/` | Layout `public`, `panel`, `auth`, komponen Blade, modal panduan/tentang, dan error pages |
| `resources/css/app.css` & `resources/js/app.js` | Token tema Ink Navy / Midnight Ink, CSS komponen `.lf-*`, logika sidebar, dialog, riwayat `localStorage`, deteksi ZIP, dan pengalih panel auth |
| `lang/id/` & `lang/en/` | Kamus penuh antarmuka, enum, pesan aplikasi, dan validasi |

## Skema Database (9 Tabel Domain)

Di luar tabel bawaan Laravel (`cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `sessions`, `password_reset_tokens`), terdapat sembilan tabel utama:

### 1. `users`
- Kolom inti: `id`, `name`, `username` (unik, nullable), `email` (unik), `password` (cast `hashed`), `role` (`admin` / `pengawas`), `is_active` (boolean).
- Keamanan sesi & reset: `password_reset_started_at` (timestamp nullable, masa berlaku 30 menit), `active_session_id` (string 100 nullable, penanda sesi tunggal aktif), `remember_token`.

### 2. `kategori`
- `id`, `nama_kategori` (unik, maks 50 karakter).

### 3. `barang`
- `id`, `kategori_id` (FK `kategori.id`, `restrictOnDelete`), `nama_barang` (100), `nama_penemu` (nullable, disembunyikan lewat `$hidden` dari serialisasi publik), `lokasi_penemuan` (150 nullable, disembunyikan dari publik), `tanggal_ditemukan` (date), `deskripsi` (text), `foto` (path pada disk publik `barang/...`), `status` (`tersedia`, `diajukan`, `terambil`, `dimusnahkan`), `created_at` (`UPDATED_AT = null`).

### 4. `permintaan`
- `id`, `nomor_permintaan` (unik `REQ-NNNN`), `kode_resi` (unik `LF-YYYYMMDD-NNNN`), `nama_pemohon` (100), `email` (100), `nomor_whatsapp` (20 nullable), `npm_nik` (20), `foto_identitas` (path pada disk privat `pengajuan/identitas/...`), `foto_selfie` (path pada disk privat `pengajuan/selfie/...`), `status` (`diajukan`, `disetujui`, `diambil`, `ditolak`), `alasan_admin` (text nullable), `tanggal_pengajuan` (datetime), `consent_at` (timestamp nullable), `diproses_oleh` (FK `users.id` nullable), `tanggal_diproses` (datetime nullable).

### 5. `detail_permintaan`
- `id`, `permintaan_id` (FK `permintaan.id`, `restrictOnDelete`), `barang_id` (FK `barang.id`, `restrictOnDelete`), indeks unik `(permintaan_id, barang_id)`.

### 6. `riwayat_pengambilan`
- `id`, `permintaan_id` (FK), `barang_id` (FK), `admin_id` (FK `users.id`), `tanggal_diambil` (datetime).

### 7. `usulan_pemusnahan`
- `id`, `barang_id` (FK), `diajukan_oleh` (FK `users.id`), `disetujui_oleh` (FK `users.id` nullable), `status` (`diajukan`, `disetujui`, `ditolak`), `alasan` (text nullable), `alasan_pengawas` (text nullable), `tanggal_pengajuan`, `tanggal_keputusan`.

### 8. `kode_permintaan_sequences`
- `id`, `scope` (`resi:YYYYMMDD` atau `nomor`, unik), `urutan` (unsigned bigint). Dikunci dengan `lockForUpdate()` saat pembangkitan resi dan disinkronkan menggunakan panjang karakter (`LENGTH`) agar `REQ-10000` tetap terurut setelah `REQ-9999`.

### 9. `audit_logs`
- `id`, `user_id` (FK `users.id`, `nullOnDelete`), `action` (100), `subject_type`, `subject_id`, `metadata` (JSON bebas PII pemohon), `ip_address` (45), `user_agent` (255), `created_at`.

## Aturan Integritas

- **Foreign key konservatif**: seluruh relasi arsip barang dan transaksi memakai `restrictOnDelete()` agar jejak historis tidak terhapus tidak sengaja.
- **Konkurensi aman**: pengajuan klaim, persetujuan/penolakan klaim, usulan pemusnahan, perubahan peran Admin aktif, dan penonaktifan akun membungkus pemeriksaan dan pembaruan dalam `DB::transaction()` dengan `lockForUpdate()` berurutan.
- **Aturan migrasi**: migrasi yang telah digabung ke `dev` bersifat tetap; perubahan skema dilakukan melalui berkas migrasi baru.
