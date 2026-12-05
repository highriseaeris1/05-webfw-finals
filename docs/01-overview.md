# 01 — Overview Proyek

## Identitas

- **Nama produk:** Sistem Informasi Lost and Found Fasilkom UNSIKA.
- **Konteks:** Tugas akhir mata kuliah Framework Pemrograman Web.
- **Mitra proses:** Tata Usaha (TU) Fasilkom UNSIKA.
- **Status:** Final Release, revisi 5 Desember 2026 — live di
  https://fasilkom-lostfound.my.id (PR #22/#23 merged; code freeze).
- **Bentuk:** aplikasi web Laravel 13 dengan Blade, Tailwind CSS, dan Vite.

## Masalah yang diselesaikan

Sebelum sistem ini dibuat, barang temuan di Fasilkom dilaporkan lewat grup WhatsApp,
pesan ke petugas, atau diserahkan langsung ke Tata Usaha. Akibatnya:

1. Informasi barang temuan cepat tenggelam dan tidak terpusat.
2. Barang menumpuk di lemari TU karena pemilik tidak tahu barangnya ada.
3. Pencatatan pengambilan dilakukan manual di kertas, termasuk fotokopi KTP.
4. Tidak ada riwayat pengambilan yang mudah dicari dan diaudit.
5. Verifikasi pemilik bergantung pada ingatan atau bukti yang tidak terdokumentasi.

Sistem ini memindahkan katalog barang temuan, pengajuan klaim, verifikasi identitas, dan
riwayat pengambilan ke satu aplikasi web. Penemu **bukan** pengguna sistem: barang cukup
diserahkan ke Tata Usaha dan dicatat oleh Admin.

## Aktor final

| Aktor | Akun | Tugas utama |
| :--- | :--- | :--- |
| **Pengunjung** | Tidak punya akun | Melihat katalog, mencari/filter, membuka detail, mengajukan pengambilan, mengunggah KTP/KTM + selfie, mengecek status dengan kode resi |
| **Admin / Tata Usaha** | Login | Mengelola barang, kategori, pengguna, permintaan, verifikasi identitas, menandai pengambilan, memantau umur barang, melihat riwayat |
| **Pengawas** | Login | Dashboard pemantauan, menyetujui/menolak usulan pemusnahan, melihat riwayat, membuat laporan rekap |

## Ruang lingkup final (20 use case)

| Kelompok | Use case |
| :--- | :--- |
| Pengunjung | UC-01 lihat daftar, UC-02 cari/filter, UC-03 detail, UC-04 ajukan pengambilan, UC-05 unggah KTP/KTM + selfie (include UC-04), UC-06 lacak status |
| Autentikasi | UC-07 login, UC-08 logout, UC-09 ubah kata sandi |
| Admin | UC-10 dashboard, UC-11 kelola pengguna, UC-12 kelola barang, UC-13 kelola kategori, UC-14 kelola permintaan, UC-15 verifikasi identitas (include UC-14), UC-16 tandai diambil (extend UC-14), UC-17 pantau umur barang, UC-18 riwayat pengambilan |
| Pengawas | UC-19 setujui pemusnahan, UC-20 laporan rekap |

## Di luar ruang lingkup

Hal berikut tidak diklaim sebagai fitur rilis:

- Pelaporan barang hilang oleh mahasiswa.
- Stok, jumlah unit, atau multi-unit barang.
- Kolom unit kerja/gedung.
- Integrasi API akademik atau WhatsApp.
- Peran supervisor sebagai entitas terpisah di luar Admin/Pengawas.
- Pengajuan multi-barang dalam satu formulir (struktur `detail_permintaan` siap,
  tetapi formulir final memakai satu barang per pengajuan).

## Prinsip produk

- **Publik tanpa login:** pengunjung tidak perlu registrasi.
- **Satu barang satu klaim aktif:** dicek dengan transaksi dan row lock.
- **Verifikasi identitas:** KTP/KTM dan selfie disimpan privat dan hanya dibuka Admin.
- **Kode resi:** pemohon memakai kode untuk cek status.
- **Riwayat tidak dihapus:** barang/permintaan yang sudah bertransaksi tidak dihapus;
  gunakan status atau pemusnahan.
- **Admin dan Pengawas dipisah:** route dan menu dibatasi middleware peran.

## Status singkat

- W1–W11 memenuhi syarat minimum checklist, dengan catatan **W2/W11 dijalankan sebagai
  2 peran berakun** (Admin + Pengawas; 3 akun = 2 Admin + 1 Pengawas) berdasarkan arahan
  dosen yang tercatat di prompt log.
- W12 (README dan dokumentasi repositori) selesai melalui README final dan dokumentasi
  ini.
- Integrasi rilis selesai: PR #22 (`devs/hideokojima → dev`) dan PR #23 (`dev → main`)
  sudah merged; instance produksi live di https://fasilkom-lostfound.my.id. Code freeze
  aktif setelahnya.
- Detail gap dan residual risk ada di [11-known-gaps.md](./11-known-gaps.md).
