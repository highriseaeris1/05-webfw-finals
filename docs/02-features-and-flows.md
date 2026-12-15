# 02: Fitur dan Alur Penggunaan

## 1. Alur Pengunjung (Publik)

Pengunjung tidak perlu membuat akun atau login untuk menggunakan layanan:

1. **Pencarian Katalog (`/`)**: Katalog utama menampilkan barang temuan berstatus `tersedia` dengan pencarian kata kunci, filter kategori, dan paginasi 9 item per halaman. Bagian terpisah menampilkan 5 barang terbaru yang sudah diambil pemiliknya sebagai arsip keterbukaan.
2. **Panduan Pengunjung dan Tanya Jawab (`/faq`)**: Tombol **Panduan** di header membuka dialog 4 langkah pengajuan beserta contoh tampilan. Halaman `/faq` menyediakan jawaban atas pertanyaan umum mengenai penemuan barang, pengajuan, status, nomor WhatsApp opsional, dan pengambilan.
3. **Detail Barang (`/barang/{barang}`)**: Menampilkan foto barang, kategori, tanggal ditemukan, dan ciri-ciri barang. Halaman ini mengembalikan 404 untuk barang yang sedang diklaim (`diajukan`) atau sudah dimusnahkan (`dimusnahkan`). Setiap foto barang di katalog publik, halaman detail, ringkasan pengajuan, cek status, dan panel Admin dapat diklik untuk membuka pratinjau gambar ukuran penuh (lightbox modal).
4. **Pengajuan Klaim (`/barang/{barang}/ajukan`)**:
   - Pengunjung mengisi nama lengkap, email, nomor WhatsApp aktif (opsional, untuk keperluan kontak verifikasi oleh Tata Usaha bila diperlukan), serta NPM atau NIP.
   - Pengunjung mengunggah foto KTP/KTM asli dan swafoto memegang KTP/KTM (JPG/JPEG/PNG, maksimal 2 MB, dimensi 300 sampai 4000 px per sisi), lalu mencentang persetujuan pemrosesan data identitas.
   - `PengajuanService` mengunci baris barang di dalam transaksi database, memeriksa tidak adanya klaim aktif atau usulan pemusnahan aktif, menyimpan berkas ke disk privat, membuat `kode_resi` (`LF-YYYYMMDD-NNNN`) dan `nomor_permintaan` (`REQ-NNNN`), lalu mengubah status barang menjadi `diajukan`.
5. **Kode Resi dan Riwayat Browser (`/pengajuan/berhasil`)**: Setelah berhasil, pengunjung menerima kode resi unik. Riwayat resi disimpan secara lokal hanya pada `localStorage` browser perangkat tersebut (`lf_riwayat`, maksimal 10 kode unik) untuk memudahkan pengecekan ulang dari halaman beranda.
6. **Cek Status (`/cek-status`)**: Pengunjung memasukkan kode resi (validasi pola `^LF-[0-9]{8}-[0-9]{4}$`) untuk melihat status terkini (`Diajukan`, `Disetujui`, `Diambil`, atau `Ditolak`), keterangan tindak lanjut status, rincian barang, dan nama pemohon tersamar. Alasan penolakan Admin tidak ditampilkan di halaman publik.

## 2. Alur Admin (Tata Usaha)

Seluruh fitur Admin membutuhkan login aktif (`role: admin`):

1. **Dashboard Admin (`/admin/dashboard`)**: Menampilkan KPI barang tersedia, permintaan menunggu pemeriksaan, pengambilan bulan berjalan, barang berumur lebih dari 1 tahun, ringkasan transaksi per status, antrean verifikasi terbaru, serta daftar barang lama.
2. **Manajemen Kategori dan Barang (`/admin/kategori`, `/admin/barang`)**:
   - Admin menambah, mengedit, dan menghapus kategori yang belum terpakai.
   - Admin mencatat barang temuan beserta foto (JPG/PNG/WEBP, maksimal 2 MB), kategori, nama penemu (opsional), lokasi penemuan (hanya terlihat di panel Admin), tanggal ditemukan, dan deskripsi.
   - Penghapusan barang ditolak apabila statusnya tidak `tersedia` atau sudah memiliki relasi permintaan, riwayat pengambilan, maupun usulan pemusnahan.
3. **Verifikasi Pengaju dan Keputusan Klaim (`/admin/permintaan` dan `/admin/permintaan/{permintaan}/berkas`)**:
   - Pada daftar permintaan berstatus `Diajukan`, tombol aksi mengarahkan Admin ke halaman pemeriksaan pengaju agar Admin membaca identitas pemohon (nama, email, nomor WhatsApp, NPM/NIP), meninjau foto KTP/KTM dan swafoto privat, serta mencocokkannya dengan foto barang temuan.
   - Tombol **Setujui** dan **Tolak** hanya tersedia di dalam halaman pemeriksaan pengaju tersebut.
   - **Setujui**: mengubah status permintaan ke `disetujui`, mencatat `diproses_oleh` dan `tanggal_diproses`; status barang tetap `diajukan` hingga penyerahan fisik di Tata Usaha.
   - **Tolak**: mewajibkan alasan minimal 5 karakter, mengubah status permintaan ke `ditolak`, dan mengembalikan status barang ke `tersedia`.
   - **Tandai diambil**: tersedia setelah permintaan berstatus `disetujui` saat pemilik datang membawa KTP/KTM asli dan kode resi. Status permintaan menjadi `diambil`, status barang menjadi `terambil`, dan satu entri baru dicatat pada tabel `riwayat_pengambilan`.
4. **Umur Barang dan Usulan Pemusnahan (`/admin/umur-barang`)**: Menampilkan barang berstatus `tersedia` dengan filter umur lebih dari 1 tahun, 2 tahun, dan 3 tahun. Barang berumur lebih dari 3 tahun dapat diusulkan untuk dimusnahkan agar diputuskan Pengawas.
5. **Manajemen Pengguna dan Reset Kata Sandi (`/admin/users`)**:
   - Admin dapat menambah akun Admin/Pengawas baru, memperbarui profil dan peran, mengaktifkan atau menonaktifkan akun, dan memulai **Reset Kata Sandi** untuk akun staf lain.
   - Sistem menjaga agar minimal selalu ada satu Admin aktif dan melarang Admin menonaktifkan akun sendiri atau menurunkan peran sendiri. Perubahan peran atau penonaktifan langsung mencabut sesi aktif dan cookie ingat saya akun terkait.
   - Saat reset kata sandi dimulai, sistem menghasilkan sandi sementara acak 12 karakter (ditampilkan sekali kepada Admin), mencabut sesi lama, dan membuka jendela ganti kata sandi wajib selama **30 menit**.
6. **Ekspor dan Impor Arsip Data (`/admin/arsip`)**:
   - Admin dapat mengunduh arsip ZIP terstruktur (`manifest.json`, `kategori.json`, `barang.json`, foto barang, serta secara opsional `permintaan.json` dan berkas KTP/selfie) dengan atau tanpa enkripsi kata sandi (`arsip.lock`).
   - Saat mengunggah berkas ZIP untuk impor, skrip frontend memeriksa header Central Directory pada ekor berkas untuk mendeteksi arsip terenkripsi secara otomatis dan memunculkan dialog kata sandi. Admin memilih mode **Abaikan yang sudah ada** atau **Timpa berdasarkan ID lama**.

## 3. Alur Pengawas

Seluruh fitur Pengawas membutuhkan login aktif (`role: pengawas`):

1. **Dashboard Pengawas (`/pengawas/dashboard`)**: Menampilkan ringkasan status permintaan, jumlah barang kandidat pemusnahan, dan daftar usulan pemusnahan terbaru.
2. **Persetujuan Pemusnahan (`/pengawas/pemusnahan`)**: Pengawas meninjau usulan dari Admin lalu memilih **Setujui** (status usulan `disetujui`, status barang menjadi terminal `dimusnahkan`) atau **Tolak** dengan alasan wajib (status usulan `ditolak`, barang kembali bebas diklaim dengan status `tersedia`).
3. **Riwayat Pengambilan (`/pengawas/riwayat`)**: Menampilkan daftar barang yang sudah diserahkan beserta pencarian kode resi, pemohon, dan nama barang.
4. **Laporan Rekap (`/pengawas/laporan`)**: Menyaring permintaan berdasarkan rentang tanggal dan mengekspor laporan dalam format PDF (DomPDF, A4 landscape) atau Excel (`.xlsx` dengan sanitasi sel anti-formula-injection).

## 4. Diagram Transisi Status

### Status Permintaan (`StatusPermintaan`)

```text
diajukan --setujui--> disetujui --tandai diambil--> diambil (terminal)
    |
    +--tolak--> ditolak (terminal)
```

### Status Barang (`StatusBarang`)

```text
tersedia --pengajuan publik--> diajukan
diajukan --permintaan ditolak--> tersedia
diajukan --permintaan disetujui lalu tandai diambil--> terambil (terminal)
tersedia --usulan pemusnahan disetujui Pengawas--> dimusnahkan (terminal)
```

### Status Usulan Pemusnahan (`StatusUsulanPemusnahan`)

```text
diajukan --setujui Pengawas--> disetujui (terminal)
    |
    +--tolak Pengawas--> ditolak (terminal)
```
