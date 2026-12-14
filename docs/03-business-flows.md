# 03: Alur Bisnis

## 1. Alur publik: melihat katalog dan mengajukan pengambilan

1. Pengunjung membuka `/` tanpa akun atau login.
2. Pengunjung dapat membuka dialog **Panduan Pengunjung** (`#visitor-guide-dialog`) lewat
   tombol `Panduan` / `Guide` di header untuk melihat empat langkah klaim dan catatan privasi.
3. Katalog utama hanya menampilkan barang berstatus `tersedia` dengan pencarian (`q`),
   filter kategori, dan paginasi 9 per halaman.
4. Pengunjung membuka `/barang/{barang}` untuk melihat detail. Halaman ini hanya
   menampilkan barang berstatus `tersedia` dan `terambil` (barang `terambil` tampil tanpa
   tombol ajukan); barang berstatus `diajukan` maupun `dimusnahkan` mengembalikan 404.
5. Menekan "Ajukan pengambilan" membuka `/barang/{barang}/ajukan`. Ringkasan formulir
   menampilkan pengingat bahwa pengunjung tidak memakai login dan perlu segera mencatat
   atau mengambil screenshot kode resi setelah dikirim.
6. Pengunjung mengisi nama, email, NPM/NIK, mengunggah foto KTP/KTM dan selfie, lalu
   mencentang persetujuan pemrosesan data identitas.
7. Server memvalidasi masukan:
   - nama, email, dan NPM/NIK wajib diisi;
   - foto KTP/KTM dan selfie wajib gambar JPG/JPEG/PNG, maksimal 2048 KB, dimensi
     300 sampai 4000 px per sisi;
   - checkbox persetujuan wajib dicentang.
8. `PengajuanService` menjalankan transaksi database:
   - mengunci baris barang memakai `lockForUpdate()`;
   - menolak bila status barang bukan `tersedia`;
   - menolak bila barang sudah memiliki permintaan aktif (`diajukan` atau `disetujui`);
   - membuat kode resi (`LF-YYYYMMDD-NNNN`) dan nomor permintaan (`REQ-NNNN`) melalui
     `KodePermintaanGenerator`;
   - menyimpan foto KTP/KTM dan selfie ke disk privat;
   - mencatat header `permintaan`, detail `detail_permintaan`, dan mengubah status barang
     menjadi `diajukan`.
9. Bila terjadi galat di tengah proses, transaksi di-rollback dan berkas privat yang sudah
   diunggah langsung dihapus.
10. Setelah berhasil, pengunjung diarahkan ke `/pengajuan/berhasil` yang menampilkan kode
    resi, tombol salin kode, serta anjuran mengambil screenshot atau mencatat kode dan
    memakai perangkat pribadi di luar mode penyamaran (incognito).
11. Skrip `resources/js/app.js` menyimpan kode resi hanya ke `localStorage` browser
    (`lf_riwayat`, maksimal 10 kode unik) untuk ditampilkan pada bagian riwayat di beranda.
12. Halaman `/cek-status` menampilkan progres permintaan dengan nama pemohon tersamar;
    alasan penolakan admin tidak ditampilkan mentah di halaman publik.

## 2. Alur ganti bahasa (ID / EN)

1. Bahasa bawaan aplikasi adalah Bahasa Indonesia (`id`).
2. Pengguna menekan tombol bahasa pada header publik, halaman autentikasi, atau sidebar
   panel untuk mengirim `POST /locale` (`route('locale.update')`, throttle 60/menit).
3. `LocaleController` memvalidasi nilai `locale` (`in:id,en`), menyimpannya ke sesi dan
   cookie `lf_locale` (masa berlaku 1 tahun, `SameSite=Lax`, `Secure` di produksi), lalu
   mengarahkan kembali ke halaman referer bila host-nya cocok dengan host aplikasi (jika
   tidak, diarahkan ke beranda untuk mencegah open redirect).
4. Middleware `SetLocale` membaca bahasa dari sesi, lalu cookie `lf_locale`, lalu default
   `id`, kemudian menerapkan `App::setLocale()` dan `Carbon::setLocale()`.

## 3. Alur Admin: verifikasi dan keputusan

1. Admin login dan membuka `/admin/permintaan`.
2. Daftar memuat kode resi, nomor permintaan, pemohon, nama barang, tanggal, status, dan
   pemroses. Admin dapat mencari kode resi, nama pemohon, atau nama barang, memfilter
   status serta rentang tanggal, dengan paginasi 10 baris.
3. Tombol "Periksa identitas" membuka viewer privat (`/admin/permintaan/{permintaan}/berkas`).
   Hanya Admin yang diizinkan; berkas disajikan dari disk privat dengan header
   `Cache-Control: no-store`.
4. Untuk status `diajukan`:
   - **Setujui:** status permintaan berubah ke `disetujui`, lalu `diproses_oleh` dan
     `tanggal_diproses` dicatat.
   - **Tolak:** wajib menyertakan alasan; status permintaan berubah ke `ditolak` dan status
     barang kembali menjadi `tersedia`.
5. Untuk status `disetujui`, Admin menekan **Tandai diambil**:
   - status permintaan berubah ke `diambil`;
   - status barang berubah ke `terambil`;
   - baris baru dicatat di tabel `riwayat_pengambilan`.
6. Transisi status yang tidak sah ditolak dengan pesan galat tanpa mengubah data.
7. Aksi sensitif yang terdaftar pada `AuditSensitiveAccess` dicatat ke `audit_logs` tanpa
   menyimpan nama, NIK, email, atau isi berkas pada kolom `metadata` (IP dan user-agent
   tetap tercatat untuk kebutuhan audit).

## 4. Diagram status permintaan

```text
diajukan --setujui--> disetujui --tandai diambil--> diambil (terminal)
    |
    +--tolak--> ditolak (terminal)
```

Aturan transisi:

- Hanya status `diajukan` yang dapat disetujui atau ditolak.
- Hanya status `disetujui` yang dapat ditandai diambil.
- Status `diambil` dan `ditolak` bersifat terminal dan tidak bisa diubah lagi.

## 5. Diagram status barang

```text
tersedia --pengajuan publik--> diajukan
diajukan --permintaan ditolak--> tersedia
diajukan --permintaan disetujui (tetap diajukan) lalu tandai diambil--> terambil
tersedia --pemusnahan disetujui--> dimusnahkan
```

`StatusBarang` hanya memiliki empat nilai (`tersedia`, `diajukan`, `terambil`,
`dimusnahkan`). Saat permintaan disetujui oleh Admin, status barang tetap `diajukan` dan
baru berubah menjadi `terambil` setelah ditandai diambil.

Barang yang sudah terhubung dengan `detail_permintaan`, `riwayat_pengambilan`, atau
`usulan_pemusnahan` tidak dapat dihapus. Barang `dimusnahkan` tetap dipertahankan sebagai
arsip.

## 6. Alur umur barang dan pemusnahan

1. Admin membuka `/admin/umur-barang` dan memilih rentang >1, >2, atau >3 tahun.
2. Hanya barang berstatus `tersedia` yang masuk daftar.
3. Admin mengajukan pemusnahan untuk barang yang berumur lebih dari 3 tahun.
4. Server memeriksa ulang status dan umur barang; usulan ganda ditolak.
5. Pengawas membuka `/pengawas/pemusnahan`:
   - **Setujui:** status usulan menjadi `disetujui` dan status barang menjadi `dimusnahkan`.
   - **Tolak:** status usulan menjadi `ditolak` beserta alasan pengawas, dan barang tetap
     `tersedia`.
6. Seluruh keputusan dicatat ke `audit_logs`.

## 7. Alur laporan

1. Pengawas membuka `/pengawas/laporan`.
2. Pengawas memilih rentang tanggal (default awal bulan berjalan hingga hari ini).
3. Sistem menghitung ringkasan per status dan daftar permintaan yang memuat nama barang
   dari `detail_permintaan`.
4. Ekspor PDF dan Excel menggunakan periode serta bahasa aktif yang sama.
5. Nilai input pengguna pada ekspor Excel disanitasi untuk mencegah formula injection.
6. Route ekspor dibatasi throttle 10/menit dan dicatat ke `audit_logs`.

## 8. Alur autentikasi dan akun

- Login menerima email atau username beserta kata sandi.
- Akun nonaktif ditolak saat login, dan sesi yang terlanjur aktif diputus oleh middleware
  `active`.
- Session ID diregenerasi setelah login; logout menghapus sesi dan token CSRF.
- Ubah kata sandi memverifikasi kata sandi lama, panjang minimal 8 karakter, dan konfirmasi;
  sesi di perangkat lain ikut dicabut oleh `AuthenticateSession`.
- Admin dapat menambah, mengedit, mengaktifkan, atau menonaktifkan pengguna.
- Admin tidak dapat menonaktifkan dirinya sendiri, menurunkan perannya sendiri, atau
  menonaktifkan Admin aktif terakhir.

## 9. Alur Admin: mencatat barang temuan

1. Admin membuka `/admin/barang` dan menekan tombol tambah barang.
2. Form mewajibkan kategori, nama barang, lokasi penemuan, tanggal ditemukan, deskripsi,
   dan foto (JPG/PNG/WEBP, maksimal 2 MB, dimensi 300 sampai 4000 px).
3. Nama penemu bersifat opsional untuk mengakomodasi penyerahan anonim.
4. Server menyimpan foto ke disk publik (`storage/app/public/barang`) dan mencatat barang
   dengan status `tersedia`.
5. Saat edit, foto wajib diunggah ulang hanya bila barang belum punya foto atau berkas lama
   tidak ditemukan di disk; kolom lain dapat diubah tanpa mengganti status barang.
6. `nama_penemu` dan `lokasi_penemuan` hanya tampil di panel Admin dan disembunyikan dari
   halaman publik.

## 10. Edge case yang ditangani

- Dua pengajuan bersamaan untuk barang yang sama dicegah dengan transaksi, `lockForUpdate()`,
  dan pemeriksaan permintaan aktif.
- Membuka formulir untuk barang non-`tersedia` mengembalikan 404.
- Perubahan status barang sebelum submit diperiksa ulang di dalam transaksi.
- Pembuatan dua kode resi pada tanggal sama dijaga tabel sequence dan row lock.
- Penolakan permintaan atau usulan pemusnahan tanpa alasan ditolak oleh Form Request.
- Penghapusan barang yang memiliki relasi transaksi/riwayat/pemusnahan ditolak.
- Usulan pemusnahan ganda untuk barang sama ditolak oleh service.
- Kegagalan transaksi saat upload langsung menghapus berkas yang sempat tersimpan.
- Format kode resi tidak sah ditolak regex sebelum menyentuh database.
- Akses berkas privat oleh tamu atau Pengawas diblokir (redirect login atau 403).

## 11. Alur yang belum tersedia

- Pengajuan multi-barang dalam satu formulir.
- Batas waktu pengambilan otomatis setelah pengajuan disetujui.
- Notifikasi email atau WhatsApp.
- Retensi dan penghapusan otomatis berkas KTP/selfie.
- Captcha atau honeypot pada formulir pengajuan publik.
