# 07 — Testing dan QA

## Perintah utama

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build

php artisan test
vendor/bin/pint --test
composer audit
npm audit
```

Test memakai SQLite in-memory (`phpunit.xml`: `DB_CONNECTION=sqlite`,
`DB_DATABASE=:memory:`). Test tidak menyentuh database lokal pengguna.

## Hasil terakhir

- `php artisan test`: **244 passed (1182 assertions)**.
- `vendor/bin/pint --test`: **PASS** (148 file, `bootstrap/cache` dikecualikan).
- `npm run build`: sukses.
- `composer audit`: tidak ada advisory.
- `npm audit`: 0 vulnerability.

## Cakupan test per area

| Area | Contoh test |
| :--- | :--- |
| Auth | `LoginTest`, `PasswordUpdateTest`, `AccessControlTest`, `EnsureUserIsActiveTest`, `CreateAdminCommandTest` |
| Admin master | `KategoriManagementTest`, `BarangManagementTest`, `BarangDeleteGuardTest` |
| Pengguna | `UserManagementTest` |
| Pengajuan publik | `PengajuanTest`, `DetailPermintaanTest`, `KodePermintaanGeneratorTest` |
| Permintaan admin | `PermintaanIndexTest` |
| Status/pemusnahan | `StatusPermintaanTest`, `StatusTransitionTest`, `PemusnahanTest`, `UmurBarangTest` |
| Riwayat/dashboard | `RiwayatPengambilanTest`, `DashboardSummaryTest` |
| Laporan | `LaporanTest` (PDF, Excel, nama barang, sanitasi formula) |
| Data contoh | `DataContohSeederTest` (60 file demo, viewer, dashboard, pemusnahan, riwayat) |
| Keamanan | `SecurityHeadersTest`, `BerkasPermintaanTest`, `AuditLogTest` |
| UI/tema | `BerandaTest`, `CekStatusTest`, `ThemeTest`, `BrandingTest`, `FooterIdentitasTest` |

## QA browser (agent-browser 0.27.0)

Diverifikasi pada server lokal:

- favicon `icon.png`/`favicon.ico`/`apple-touch-icon.png` → HTTP 200, content-type benar;
- brand icon 512×512 tampil di header publik, sidebar panel, dan login;
- dark mode otomatis mengikuti `prefers-color-scheme`;
- toggle manual siklus `sistem → terang → gelap → sistem` dan `localStorage` benar;
- beranda diverifikasi pada tema terang dan gelap; login, dashboard admin, dan tabel
  permintaan diverifikasi pada tema yang tercatat di `docs/qa/`;
- CSP nonce aktif dan tidak ada error console;
- dialog konfirmasi hapus kategori muncul dari `resources/js/app.js` dan bisa dibatalkan
  tanpa menghapus data;
- screenshot QA tersimpan di [`docs/qa/`](./qa/) sebagai bukti manual.

## QA Docker

- `docker compose --env-file .env.docker build`: sukses (PHP 8.4 + Apache, Node assets).
- Image berjalan sebagai `www-data` dengan port internal 8080; stack `app` + MySQL 8.4
  berjalan; halaman publik dan login HTTP 200.
- Entrypoint berhasil: package discovery, `storage:link`, config/route/view cache;
  migrasi hanya dijalankan bila `RUN_MIGRATIONS=true`.
- Seed MySQL: 3 user, 40 barang, 30 permintaan, 30 `consent_at`.
- Viewer identitas 200 dan `audit_logs` terisi setelah akses.
- Healthcheck memakai `/up` dan `HEALTHCHECK_HOST`, bukan hanya port TCP.
- `RUN_SEEDER` default `false`; demo lokal memakai `true` di `.env.docker`.
- `DB_ROOT_PASSWORD` tidak tersedia di environment container app.

## QA konfigurasi produksi

- Dengan `APP_ENV=production`, `TRUSTED_HOSTS=foo.test`, dan `config:cache`, request
  `Host: evil.test` ke `/up` dan `/login` menghasilkan **400**, sedangkan
  `Host: foo.test` menghasilkan **200**.
- `config/trustedproxy.php` dan `config/trustedhosts.php` dibaca setelah `config:cache`;
  nilai `TRUSTED_*` tidak lagi hilang saat bootstrap.
- Route `pengajuan.store` memakai dua bucket throttle berbeda
  (`throttle:5,1,menit` dan `throttle:20,1440,hari`), sehingga batas per menit dan
  per hari tidak saling menimpa.

## QA MySQL vs SQLite

Docker membuktikan migrasi + seed berjalan di MySQL 8.4 dan aplikasi merespons. CI
menjalankan suite PHPUnit pada SQLite in-memory **dan** MySQL 8.4. Race condition dengan
dua proses nyata masih diuji manual; ini residual risk sebelum produksi.

## Checklist manual yang disarankan

### Publik

- [ ] Beranda menampilkan barang `tersedia`, pencarian, filter kategori, pagination.
- [ ] Detail barang `terambil` menampilkan “sudah diambil” tanpa tombol ajukan.
- [ ] Form pengajuan menolak barang tidak tersedia.
- [ ] Upload KTP/selfie valid, terlalu besar, format salah, dan dimensi salah.
- [ ] Checkbox persetujuan wajib.
- [ ] Setelah submit, kode resi tampil dan bisa dicek.
- [ ] Cek resi huruf kecil/spasi tetap diterima.
- [ ] Nama pemohon di cek resi tampil tersamar.
- [ ] Footer identitas tampil tepat satu kali di halaman publik/auth dan tidak muncul di panel admin/pengawas.
- [ ] Halaman error 404 memakai layout aplikasi.

### Admin

- [ ] Login email/username; akun nonaktif ditolak.
- [ ] Dashboard menampilkan angka nyata.
- [ ] CRUD kategori/barang; foto wajib saat tambah; nama penemu opsional; filter lokasi;
      hapus terkait.
- [ ] Daftar permintaan: cari kode/nama/barang, filter status/tanggal, pagination.
- [ ] Viewer KTP/selfie hanya Admin; tamu redirect; Pengawas 403.
- [ ] Setujui/tolak/tandai diambil + riwayat.
- [ ] Tolak tanpa alasan ditolak.
- [ ] Umur barang >3 tahun → ajukan pemusnahan.
- [ ] Audit log tercatat untuk viewer/aksi.

### Pengawas

- [ ] Dashboard dan kandidat pemusnahan.
- [ ] Setujui/tolak usulan + alasan.
- [ ] Riwayat pengambilan.
- [ ] Laporan periode + PDF + Excel; nama barang muncul.
- [ ] Ekspor dibatasi dan tercatat di audit log.

### Keamanan/ops

- [ ] `php artisan route:list` tidak menampilkan admin tanpa `auth/active/role`.
- [ ] Header keamanan dan CSP ada di response.
- [ ] Halaman sensitif `no-store`/`noindex`.
- [ ] Tidak ada `dd/dump/console.log`.
- [ ] Container non-root (`www-data`), healthcheck `/up`, dan cap-drop aktif.
- [ ] Backup otomatis berjalan dan restore drill pernah dilakukan.
- [ ] Error pages 404/419/429/500/503 tampil dengan layout aplikasi.
- [ ] `.env`, `vendor`, `node_modules`, storage sensitif tidak tracked.
- [ ] Docker `down -v` menghapus volume data.

## Yang belum diuji otomatis

- Race condition dengan dua proses nyata di MySQL.
- CSRF eksplisit (form sudah memakai `@csrf`, tetapi belum ada test 419).
- Aksesibilitas (screen reader, keyboard, kontras) secara formal.
- Browser matrix Firefox/Safari/mobile.
- Malware scan/EXIF/re-encode gambar.
- Retensi/penghapusan PII.
- Load test dan DAST/pentest.
