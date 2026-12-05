# 10 — Pemetaan Tim dan Tugas

## Lima anggota resmi

| Anggota | Nama | Branch | OS | Peran | W wajib |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Anggota 1 | **Atika** | `devs/atika` | Windows | Kontributor | W5, W7 |
| Anggota 2 | **Ratu** | `devs/ratu` | Windows | Kontributor | W1, W2, W3 |
| Anggota 3 | **Ibnu** | `devs/ibnu` | Windows | Kontributor | W9, W10 |
| Anggota 4 | **Dean** | `devs/dean` | Windows | Kontributor | W6, W11 |
| Anggota 5 | **Hideo Kojima** | `devs/hideokojima` | Linux | **Repository Maintainer** | W4, W8 |

W12 (repositori, README, dokumentasi) adalah tanggung jawab bersama; pada rilis ini
diselesaikan oleh Hideo dengan dokumentasi aktif dan README.

## Kontribusi per anggota

Seluruh berkas prompt log di bawah berada di `docs/prompt-logs/`; tidak ada prompt log
yang disimpan di `docs/archive/`.

### Atika — W5/W7

- Tabel `permintaan` + `detail_permintaan`, relasi barang, factory, generator kode.
- Form pengajuan publik, upload KTP/selfie awal (`BerkasPengajuanService`), cek resi.
- Daftar permintaan Admin: pencarian kode/nama/nama barang, filter status/tanggal,
  pagination, proteksi route Admin.
- Beranda publik, detail barang, UI pengelolaan permintaan, viewer identitas integrasi.
- Prompt log: `docs/prompt-logs/20261125_142935_atika_room-b451619d.md`.
- Commit/PR utama: `e1f75e5`, `5682670`, `63fd943`, `16232a2`, `97a92d8`, PR #1/#13/#20.

#### Checklist permintaan pihak TU (Desember 2026)

Checklist ini berasal dari permintaan pihak Tata Usaha (TU), bukan revisi dosen.

| No | Item | Status | Implementasi/bukti |
| :--- | :--- | :--- | :--- |
| 1 | Nama anggota, NPM, dan nama kelompok pada footer website | Selesai — 4 anggota (Atika, Ratu, Ibnu, Deandra). **Hideo Kojima sengaja tidak dicantumkan**; daftar 4 anggota dipertahankan sesuai keputusan maintainer. | `resources/views/partials/footer.blade.php`; `tests/Feature/FooterIdentitasTest.php` |
| 2 | Foto barang wajib saat admin menambah barang | Selesai — wajib saat tambah; wajib saat edit hanya bila barang belum punya foto; kolom basis data tetap nullable. | `StoreBarangRequest`, `UpdateBarangRequest`, `BarangController`; `BarangManagementTest` |
| 3 | Nama penemu opsional | Selesai — nullable di basis data dan form; tampil `-` bila kosong. | Migration `2026_12_04_000001_...`; `StoreBarangRequest`, `UpdateBarangRequest`; `BarangManagementTest` |
| 4 | Nama penemu disembunyikan dari pengunjung | Selesai — tidak dipakai di view/pencarian publik dan disembunyikan dari serialisasi. | `Barang::$hidden`; test privasi `BarangManagementTest` |
| 5 | Filter lokasi penemuan untuk admin, tidak tampil ke pengunjung | Selesai — filter dan datalist khusus admin; rute admin-only. | `IndexBarangRequest`, `BarangController@index`, `admin/barang/index.blade.php`; `BarangManagementTest` |

Commit terkait: `5837087` (revisi modul barang), `7c8a4ee` (footer identitas),
`8ba942b` (perbaikan nama pada footer).

### Ratu — W1/W2/W3

- Login email/username, logout, ubah password, session regeneration.
- Middleware `role` + `active`, halaman 403, dashboard/menu per peran.
- CRUD pengguna: daftar, tambah, edit, aktif/nonaktif, minimal satu Admin aktif.
- Prompt log: `20261126_144739_ratu_room-3f8a2c71.md`,
  `20261126_160253_ratu_room-966a43be.md`.
- Commit/PR: `4cfc44b`, `42c2e66`, `be0df1b`, `fd5997e`, `4e8482d`, `b6858a4`,
  `67c7ddc`, `e12327a`, integrasi `960031e`, PR #3.

### Ibnu — W9/W10

- Laporan Pengawas per periode, PDF (DomPDF), Excel (Maatwebsite), test.
- Upload foto barang pada CRUD Admin, viewer KTP/selfie Admin (UC-15),
  validasi dan penyimpanan privat.
- Koreksi atribusi W2/W7 dan dokumentasi keputusan dua peran.
- Prompt log: `20261127_142756_ibnu_097926d8.md`.
- Commit/PR: `9f32662`, `0eb2fe0`, `735d48a`, `18a2a12`, `c9e07e1`, `13f09d7`,
  `ab081cc`, `468bc54`, PR #4/#10/#12/#19.

### Dean — W6/W11

- Enum status, state machine, `StatusPermintaanService` dengan transaksi + lock.
- Sinkronisasi status barang, riwayat pengambilan, pemusnahan, umur barang.
- Seeder 3 akun, 5 kategori, 40 barang, 30 permintaan, detail, riwayat.
- Prompt log: `20261125_140339_dean_room-38f08569.md`.
- Commit/PR: `cbc8765`, `d59f86f`, `217ded8`, `51d07f7`, PR #5/#11/#17.

### Hideo Kojima — W4/W8 + maintainer + rilis

- CRUD kategori/barang, dashboard angka nyata per peran.
- Merge PR, audit pemetaan, W5 404/race, hardening sesi/login, layout, W9 nama barang,
  `DemoBerkasSeeder`, dark mode, security hardening, CSP, Docker, CI, dokumentasi rilis.
- Prompt log: `20261127_163321_hideokojima_room-c0399aed.md`,
  `20261127_165549_hideokojima_room-6343dad7.md`,
  `20261129_201958_hideokojima_room-9c4e2a.md` (arsip), serta prompt log rilis baru.
- Commit/PR: `cb2519e`, `4b3480b`, `088ee68`, PR #7/#14/#21, dan commit rilis terkini.

## Pemetaan W ke UC

| W | Fitur | UC terkait | Status |
| :--- | :--- | :--- | :--- |
| W1 | Login/logout | UC-07, UC-08, UC-09 | Selesai |
| W2 | Peran | UC-07, UC-10, proteksi route | Selesai (2 peran berakun) |
| W3 | Kelola pengguna | UC-11 | Selesai |
| W4 | Data master | UC-12, UC-13 | Selesai |
| W5 | Transaksi berelasi | UC-04, UC-05, UC-06 | Selesai |
| W6 | Status alur | UC-14, UC-16, UC-18, UC-19 | Selesai |
| W7 | Cari/filter/paginasi | UC-02, UC-14 | Selesai |
| W8 | Dashboard | UC-10 | Selesai |
| W9 | Laporan | UC-20 | Selesai |
| W10 | Unggah berkas | UC-05, UC-15 | Selesai |
| W11 | Data contoh | Demo semua peran | Selesai dengan catatan (3 akun; 2 peran berakun) |
| W12 | Repositori/README | — | Selesai (Final Release) |

## Riwayat integrasi

| Tanggal | Peristiwa |
| :--- | :--- |
| 25 Nov 2026 | Fondasi repo, referensi, AGENTS/Workflow, mockup, log awal |
| 26–27 Nov 2026 | W1–W3, W5/W7, W9, W6/W11 awal, W4/W8 |
| 27 Nov 2026 | PR #1, #3, #4, #5, #6, #7, #10 |
| 28 Nov 2026 | PR #11 dan koreksi atribusi W2 |
| 29 Nov 2026 | PR #12, #13, #14, #17, #19, #20, #21 |
| 29 Nov 2026 | Iterasi W9 nama barang, demo berkas, UI, dark mode, hardening, audit, branding, helper DB, patch Symfony, CSP, upload, Docker/CI, dokumentasi rilis |
| 30 Nov 2026 | PR #22 dan #23 merged; instance produksi live; data demo/uji produksi dibersihkan; code freeze |
| 4 Des 2026 | PR #33 (Atika): revisi modul barang dan footer identitas kelompok |
| 5 Des 2026 | Perbaikan footer/rollback/test, hardening produksi, dan dokumentasi Final Release |

Nomor PR #2, #8, #9, #15, #16, #18 tidak memiliki merge commit di riwayat; jangan
mengklaim seluruh nomor PR berurutan lengkap.

## Integrasi Final Release (selesai)

1. Commit rilis dan perbaikan CI dieksekusi di `devs/hideokojima` (lihat `reqs.txt`).
2. **PR #22:** `devs/hideokojima → dev` — merged (`957c02c`), CI hijau.
3. **PR #23:** `dev → main` — merged (`e7a4bc4`), CI hijau.
4. Commit personal terakhir: `8bbb31a feat: I LOVE YOU I NEED MY SLEEP AND MEDS`.
5. Code freeze aktif; PR dokumentasi pasca-rilis dilakukan terpisah.

Instance produksi live di https://fasilkom-lostfound.my.id (Cloudflare strict + WAF/bot
protection). Riwayat commit tidak memuat `CommandCodeBot`.

## Keputusan peran

Checklist resmi masih menulis 3 peran (Admin, Petugas, Pengguna), sedangkan implementasi
final memakai **2 peran berakun** (Admin, Pengawas) + Pengunjung tanpa akun. Dasar:
arahan dosen yang tercatat di prompt log Ibnu Turn 8, bukan dokumen primer. Saat
presentasi, lampirkan bukti arahan tersebut atau jelaskan sebagai penyesuaian desain final.

## Arsip

Pemetaan historis lengkap ada di
[`docs/archive/Pemetaan-Anggota.md`](./archive/Pemetaan-Anggota.md). Seluruh prompt log
historis ada di [`docs/prompt-logs/`](./prompt-logs/).
