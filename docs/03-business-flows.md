# 03 — Alur Bisnis

## 1. Alur publik: melihat dan mengajukan pengambilan

1. Pengunjung membuka `/` tanpa login.
2. Sistem hanya menampilkan barang berstatus `tersedia` di katalog utama.
3. Pengunjung dapat mencari (`q`) dan memfilter kategori; pagination 9 per halaman.
4. Membuka `/barang/{barang}` untuk melihat detail. Barang `dimusnahkan` → 404;
   barang `terambil` boleh dilihat tetapi tidak memiliki tombol ajukan.
5. Menekan “Ajukan pengambilan” → `/barang/{barang}/ajukan`.
6. Mengisi nama, email, NPM/NIK, mengunggah KTP/KTM dan selfie, lalu mencentang
   persetujuan pemrosesan data identitas.
7. Validasi server:
   - nama/email/NPM wajib;
   - berkas wajib gambar JPG/JPEG/PNG, maksimal 2048 KB, dimensi 300–4000 px;
   - checkbox persetujuan wajib.
8. `PengajuanService` membuka transaksi:
   - mengunci baris barang dengan `lockForUpdate()`;
   - menolak jika status barang bukan `tersedia`;
   - menolak jika sudah ada permintaan aktif (`diajukan`/`disetujui`) untuk barang itu;
   - membuat kode resi dan nomor permintaan melalui `KodePermintaanGenerator`;
   - menyimpan KTP/KTM dan selfie ke disk privat;
   - membuat header `permintaan`, detail `detail_permintaan`, dan mengubah status
     barang menjadi `diajukan`.
9. Jika terjadi error, transaksi rollback dan berkas yang sudah tersimpan dihapus.
10. Setelah sukses, pengunjung diarahkan ke halaman berhasil yang menampilkan kode resi.
    Kode juga disimpan di `localStorage` untuk riwayat browser (bukan akun).
11. Halaman cek status menampilkan nama pemohon tersamar; alasan admin tidak ditampilkan
    mentah di halaman publik.

## 2. Alur Admin: verifikasi dan keputusan

1. Admin login dan membuka `/admin/permintaan`.
2. Daftar menampilkan kode resi, nomor, pemohon, barang, tanggal, status, dan pemroses.
3. Filter: pencarian kode resi/nama pemohon/nama barang, status, rentang tanggal,
   pagination 10.
4. “Periksa identitas” membuka viewer privat. Hanya Admin; berkas disajikan dari disk
   privat dengan `Cache-Control: no-store`.
5. Untuk status `diajukan`:
   - **Setujui** → status permintaan `disetujui`, mencatat `diproses_oleh` dan
     `tanggal_diproses`.
   - **Tolak** → wajib alasan; status `ditolak`; barang kembali `tersedia`.
6. Untuk status `disetujui`, Admin menekan **Tandai diambil**:
   - status permintaan `diambil`;
   - barang menjadi `terambil`;
   - dibuat baris `riwayat_pengambilan`.
7. Transisi ilegal ditolak dengan pesan; tidak ada perubahan data diam-diam.
8. Aksi yang terdaftar di `AuditSensitiveAccess` dicatat ke `audit_logs`; metadata tidak
   berisi nama/NIK/email/isi berkas (IP dan user-agent tetap disimpan untuk audit).

## 3. Diagram status permintaan

```text
diajukan ──setujui──> disetujui ──tandai diambil──> diambil (terminal)
    │
    └──tolak──> ditolak (terminal)
```

Aturan:

- Hanya `diajukan` yang dapat disetujui/ditolak.
- Hanya `disetujui` yang dapat ditandai diambil.
- `diambil` dan `ditolak` tidak dapat diubah lagi.

## 4. Diagram status barang

```text
tersedia ──pengajuan publik──> diajukan
diajukan ──ditolak──> tersedia
diajukan ──setujui──> disetujui ──tandai diambil──> terambil
tersedia ──pemusnahan disetujui──> dimusnahkan
```

Barang yang sudah memiliki detail permintaan, riwayat pengambilan, atau usulan
pemusnahan tidak dapat dihapus. Barang `dimusnahkan` tetap tersimpan sebagai arsip.

## 5. Alur umur barang dan pemusnahan

1. Admin membuka `/admin/umur-barang` dan memilih rentang >1, >2, atau >3 tahun.
2. Hanya barang `tersedia` yang ditampilkan.
3. Admin mengajukan pemusnahan untuk barang yang sudah **lebih dari 3 tahun**.
4. Server memeriksa status barang dan umur; usulan ganda ditolak.
5. Pengawas membuka `/pengawas/pemusnahan`:
   - **Setujui** → usulan `disetujui`, barang `dimusnahkan`;
   - **Tolak** → usulan `ditolak` + alasan pengawas, barang tetap `tersedia`.
6. Aksi dicatat pada `audit_logs`.

## 6. Alur laporan

1. Pengawas membuka `/pengawas/laporan`.
2. Memilih tanggal awal/akhir (default awal bulan berjalan sampai hari ini).
3. Sistem menghitung ringkasan per status dan daftar permintaan.
4. Tabel memuat nama barang dari `detail_permintaan`.
5. Ekspor PDF/Excel memakai periode yang sama.
6. Nilai buatan pengguna disanitasi agar tidak menjadi formula Excel.
7. Ekspor dibatasi throttle 10/menit dan dicatat ke `audit_logs`.

## 7. Alur autentikasi dan akun

- Login memakai email **atau** username + password.
- Akun nonaktif ditolak dan sesi yang sudah ada diputus middleware `active`.
- Session ID diregenerasi setelah login; logout menghapus sesi dan token CSRF.
- Ubah kata sandi memerlukan password lama, minimal 8 karakter, dan konfirmasi;
  setelah berhasil, sesi lain dicabut.
- Admin dapat menambah/mengedit/mengaktifkan/menonaktifkan pengguna.
- Admin tidak bisa menonaktifkan dirinya sendiri; minimal satu Admin aktif harus ada.

## 8. Edge case yang sudah ditangani

- Dua pengajuan bersamaan untuk barang yang sama: transaksi + row lock + pengecekan
  permintaan aktif. Unique index hanya menjaga pasangan `(permintaan_id, barang_id)`.
- Barang tidak tersedia saat form dibuka: route create mengembalikan 404.
- Barang berubah status sebelum submit: service memeriksa ulang di dalam transaksi.
- Dua kode resi pada tanggal yang sama: sequence table + lock.
- Penolakan tanpa alasan: validasi Form Request menolak.
- Penghapusan barang yang masih terkait: dicek `detail_permintaan`,
  `riwayat_pengambilan`, dan `usulan_pemusnahan`.
- Usulan pemusnahan ganda: service menolak usulan aktif kedua.
- File upload gagal di tengah transaksi: rollback + pembersihan file.
- Permintaan ditolak: barang dikembalikan ke `tersedia`.
- Status barang/permintaan tidak sinkron: dijaga service dan test.
- Kode resi berformat salah: regex menolak sebelum query.
- Akses berkas privat oleh tamu/Pengawas: redirect/403.
- Akun nonaktif dengan sesi berjalan: diputus dan diarahkan login.

## 9. Alur Admin: mencatat barang temuan

1. Admin membuka `/admin/barang` lalu menekan **Tambah Barang**.
2. Form mewajibkan kategori, nama barang, **lokasi penemuan**, tanggal ditemukan,
   deskripsi, dan **foto** (JPG/PNG/WEBP, maks 2 MB, 300–4000 px).
3. Nama penemu **opsional** untuk penyerahan anonim.
4. Server menyimpan foto ke disk publik (`storage/app/public/barang`) dan membuat barang
   dengan status `tersedia`.
5. Saat edit, foto wajib diunggah ulang hanya bila barang belum punya foto atau berkas
   lama hilang; data lain dapat diperbarui tanpa mengubah status.
6. `nama_penemu` dan `lokasi_penemuan` hanya tampil di panel admin; pengunjung tidak
   melihatnya, dan lokasi tersedia sebagai filter admin.

## 10. Hal yang belum menjadi alur final

- Pengajuan multi-barang dalam satu form.
- Batas waktu pengambilan otomatis setelah persetujuan.
- Notifikasi email/WhatsApp.
- Penghapusan/retensi otomatis KTP/selfie.
- Captcha/honeypot pada pengajuan publik.
