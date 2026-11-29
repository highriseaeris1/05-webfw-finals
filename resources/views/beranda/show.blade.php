<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $barang->nama_barang }} - Lost and Found Fasilkom</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f4f6fa;
            color: #1b2430;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; }
        .container { width: min(980px, calc(100% - 40px)); margin: 0 auto; }
        header { background: #ffffff; border-bottom: 1px solid #dde3ec; }
        .header-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 0;
        }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-mark {
            display: flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #1f3a5f;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
        }
        .brand-title { font-size: 15px; font-weight: 700; }
        .brand-subtitle { margin-top: 1px; color: #6b7685; font-size: 11px; }
        .nav { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
        .nav a { font-size: 13px; font-weight: 600; color: #1f3a5f; text-decoration: none; }
        .nav a:hover { text-decoration: underline; }
        .nav .staff { padding: 8px 12px; border: 1px solid #1f3a5f; border-radius: 8px; }
        .back {
            display: inline-block;
            margin: 24px 0 16px;
            color: #1f3a5f;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .back:hover { text-decoration: underline; }
        .layout { display: grid; gap: 22px; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); padding-bottom: 40px; }
        @media (max-width: 760px) { .layout { grid-template-columns: 1fr; } }
        .photo {
            display: flex;
            min-height: 280px;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #dde3ec;
            border-radius: 14px;
            background: #eef2f7;
            color: #6b7685;
            font-size: 13px;
        }
        .photo img { width: 100%; height: 100%; max-height: 520px; object-fit: contain; background: #eef2f7; }
        .card {
            padding: 22px;
            border: 1px solid #dde3ec;
            border-radius: 14px;
            background: #ffffff;
        }
        .badge {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            border-radius: 6px;
            padding: 3px 9px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-success { background: #e3f4ea; color: #1e7b45; }
        .badge-neutral { background: #f4f6fa; color: #6b7685; }
        h1 { margin: 12px 0 6px; font-size: clamp(24px, 3vw, 34px); line-height: 1.15; }
        .meta { color: #5b6778; font-size: 13px; line-height: 1.6; }
        dl { display: grid; gap: 14px; margin: 20px 0 0; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); }
        dt { color: #6b7685; font-size: 12px; }
        dd { margin: 3px 0 0; font-size: 14px; }
        .description { margin-top: 20px; padding-top: 18px; border-top: 1px solid #dde3ec; }
        .description h2 { margin: 0 0 8px; font-size: 15px; }
        .description p { margin: 0; color: #334155; font-size: 14px; line-height: 1.7; white-space: pre-line; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 22px; }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 15px;
            border: 1px solid #1f3a5f;
            border-radius: 8px;
            background: #1f3a5f;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .button.secondary { background: #ffffff; color: #1f3a5f; }
        .notice { margin-top: 16px; padding: 12px 14px; border-radius: 10px; background: #fff1d6; color: #8a5a00; font-size: 13px; line-height: 1.6; }
        .note { margin-top: 16px; padding: 12px 14px; border-radius: 10px; background: #eef2f7; color: #334155; font-size: 13px; line-height: 1.6; }
        footer { padding: 24px 0 36px; color: #6b7685; font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <header>
        <div class="container header-inner">
            <a class="brand" href="{{ route('beranda') }}">
                <span class="brand-mark">LF</span>
                <span>
                    <span class="brand-title">Lost and Found Fasilkom</span>
                    <span class="brand-subtitle">Sistem Informasi Barang Temuan</span>
                </span>
            </a>

            <nav class="nav" aria-label="Navigasi publik">
                <a href="{{ route('pengajuan.cek-status') }}">Cek status</a>
                <a class="staff" href="{{ route('login') }}">Masuk staf</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <a class="back" href="{{ route('beranda') }}">&larr; Kembali ke beranda</a>

        <div class="layout">
            <div class="photo">
                @if ($barang->foto)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                        alt="Foto {{ $barang->nama_barang }}"
                    >
                @else
                    Foto belum tersedia
                @endif
            </div>

            <article class="card">
                <span class="badge {{ $barang->status->badgeVariant() === 'success' ? 'badge-success' : 'badge-neutral' }}">
                    {{ $barang->status->label() }}
                </span>

                <h1>{{ $barang->nama_barang }}</h1>
                <p class="meta">Detail barang temuan di lemari Tata Usaha Fasilkom.</p>

                <dl>
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $barang->kategori?->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal ditemukan</dt>
                        <dd>{{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Status</dt>
                        <dd>{{ $barang->status->label() }}</dd>
                    </div>
                </dl>

                <div class="description">
                    <h2>Ciri-ciri barang</h2>
                    <p>{{ $barang->deskripsi }}</p>
                </div>

                @if ($barang->status === \App\Enums\StatusBarang::Tersedia)
                    <div class="actions">
                        <a class="button" href="{{ route('pengajuan.create', $barang) }}">Ajukan pengambilan</a>
                        <a class="button secondary" href="{{ route('pengajuan.cek-status') }}">Cek status</a>
                    </div>
                @else
                    <div class="notice">
                        Barang ini sudah diambil. Jika kamu merasa ini barangmu, hubungi Tata Usaha
                        dengan membawa bukti kepemilikan.
                    </div>
                @endif

                <div class="note">
                    Data penemu dan pengambil hanya ditampilkan kepada admin. Berkas KTP/KTM dan selfie
                    tidak pernah ditampilkan di halaman publik.
                </div>
            </article>
        </div>
    </main>

    <footer class="container">
        Lost and Found Fasilkom UNSIKA &middot; Barang temuan dikelola Tata Usaha.
    </footer>
</body>
</html>
