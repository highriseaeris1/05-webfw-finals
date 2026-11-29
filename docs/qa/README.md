# Bukti QA Browser

Screenshot diambil dengan `agent-browser 0.27.0` pada server lokal
`http://127.0.0.1:8000`, 29 November 2026. Data yang tampil adalah data demo.

| Berkas | Halaman | Tema |
| :--- | :--- | :--- |
| `beranda-terang.png` | Beranda pengunjung | Terang |
| `beranda-gelap.png` | Beranda pengunjung | Gelap |
| `login-gelap.png` | Login staf | Gelap |
| `dashboard-admin-terang.png` | Dashboard Admin | Terang |
| `kelola-permintaan-gelap.png` | Kelola Permintaan Admin | Gelap |

Yang diverifikasi pada sesi tersebut:

- favicon/ikon termuat (HTTP 200);
- brand icon 512×512 tampil;
- dark mode otomatis dan toggle manual;
- CSP nonce tidak memblokir tema/JS;
- dialog konfirmasi aksi tampil dan bisa dibatalkan tanpa menghapus data;
- console browser tanpa error.

Screenshot adalah bukti manual; bukan pengganti test otomatis atau pentest.
