# 01: Overview Proyek

## Identitas

- **Nama produk:** Sistem Informasi Lost and Found Fasilkom UNSIKA.
- **Konteks:** Tugas akhir mata kuliah Framework Pemrograman Web.
- **Mitra proses:** Tata Usaha (TU) Fasilkom UNSIKA.
- **Status:** Rilis Final (pembaruan 14 Desember 2026).
- **Teknologi:** Aplikasi web Laravel 13 dengan Blade, Tailwind CSS 4, dan Vite 8.

## Masalah yang diselesaikan

Sebelum aplikasi ini tersedia, barang temuan di lingkungan Fasilkom diumumkan melalui
grup pesan instan atau langsung diserahkan ke Tata Usaha. Proses manual ini menimbulkan
lima kendala utama:

1. Informasi barang temuan cepat tenggelam dan tidak terpusat.
2. Barang menumpuk di ruang TU karena pemilik tidak mengetahui keberadaannya.
3. Pencatatan pengambilan dilakukan di kertas beserta fotokopi KTP.
4. Riwayat pengambilan sulit dicari dan diaudit.
5. Verifikasi kepemilikan tidak terdokumentasi secara rapi.

Aplikasi ini menyatukan katalog barang temuan, pengajuan klaim, verifikasi identitas, dan
riwayat pengambilan dalam satu sistem web. Penemu barang tidak membutuhkan akun; barang
cukup diserahkan ke Tata Usaha lalu dicatat oleh Admin.

## Aktor final

| Aktor | Akun | Tugas utama |
| :--- | :--- | :--- |
| **Pengunjung** | Tanpa akun atau login | Melihat katalog, mencari dan memfilter barang, membaca panduan klaim, mengajukan pengambilan dengan KTP/KTM dan selfie, serta melacak status memakai kode resi |
| **Admin / Tata Usaha** | Login | Mengelola barang, kategori, pengguna, dan permintaan; memverifikasi identitas; menandai barang diambil; memantau umur barang; melihat riwayat |
| **Pengawas** | Login | Memantau ringkasan dashboard, menyetujui atau menolak usulan pemusnahan, melihat riwayat, serta menyusun dan mengekspor laporan rekap |

## Ruang lingkup final (20 use case)

| Kelompok | Use case |
| :--- | :--- |
| Pengunjung | UC-01 lihat daftar, UC-02 cari/filter, UC-03 detail, UC-04 ajukan pengambilan, UC-05 unggah KTP/KTM dan selfie (include UC-04), UC-06 lacak status |
| Autentikasi | UC-07 login, UC-08 logout, UC-09 ubah kata sandi |
| Admin | UC-10 dashboard, UC-11 kelola pengguna, UC-12 kelola barang, UC-13 kelola kategori, UC-14 kelola permintaan, UC-15 verifikasi identitas (include UC-14), UC-16 tandai diambil (extend UC-14), UC-17 pantau umur barang, UC-18 riwayat pengambilan |
| Pengawas | UC-19 setujui pemusnahan, UC-20 laporan rekap |

## Di luar ruang lingkup

Fitur berikut sengaja tidak masuk ke rilis ini:

- Pelaporan barang hilang oleh mahasiswa.
- Pengelolaan stok atau multi-unit barang.
- Kolom khusus unit kerja atau gedung.
- Integrasi API akademik atau notifikasi WhatsApp/email.
- Peran supervisor terpisah di luar Admin dan Pengawas.
- Pengajuan multi-barang dalam satu formulir (skema `detail_permintaan` mendukung relasi
  banyak barang, tetapi formulir aktif melayani satu barang per pengajuan).

## Prinsip produk

- **Pengunjung tanpa akun:** Pengunjung mengakses katalog dan mengajukan klaim tanpa
  registrasi atau login. Riwayat kode resi disimpan hanya di `localStorage` browser
  perangkat (`lf_riwayat`, maksimal 10 kode).
- **Satu barang satu klaim aktif:** Sistem membungkus pengajuan dalam transaksi database
  dengan `lockForUpdate()`.
- **Verifikasi identitas privat:** Foto KTP/KTM dan selfie disimpan pada disk privat dan
  hanya dapat dibuka oleh Admin terautentikasi.
- **Pelacakan berbasis resi:** Pemohon melacak progres dengan kode `LF-YYYYMMDD-NNNN`,
  dengan nama pemohon tersamar pada halaman publik.
- **Riwayat tetap utuh:** Barang dan permintaan yang sudah bertransaksi tidak dihapus;
  perubahan siklus hidup dicatat lewat status dan pemusnahan.
- **Pemisahan peran:** Route dan menu Admin serta Pengawas dipisahkan dengan middleware peran.
- **Dwibahasa ID/EN:** Bahasa Indonesia menjadi bawaan dan pengguna dapat beralih ke Bahasa
  Inggris kapan saja lewat tombol bahasa.

## Status rilis singkat

Seluruh modul W1 sampai W12 selesai diimplementasikan dan terverifikasi. Untuk W2 dan W11,
desain akhir menggunakan dua peran berakun (Admin dan Pengawas; 3 akun contoh: 2 Admin dan
1 Pengawas) ditambah Pengunjung tanpa akun. Rincian keterbatasan dan risiko yang masih
terbuka tercatat di [11-known-gaps.md](./11-known-gaps.md).
