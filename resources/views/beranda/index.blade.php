<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lost and Found Fasilkom UNSIKA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #f4f6fa;
            color: #1b2430;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; }
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        header {
            background: #ffffff;
            border-bottom: 1px solid #dde3ec;
        }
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
        .hero { padding: 42px 0 28px; }
        .eyebrow { margin: 0 0 8px; color: #1f3a5f; font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .hero h1 { margin: 0; max-width: 760px; font-size: clamp(28px, 4vw, 42px); line-height: 1.1; letter-spacing: -.02em; }
        .hero p { max-width: 680px; margin: 12px 0 0; color: #5b6778; font-size: 15px; line-height: 1.6; }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: 22px; }
        @media (max-width: 900px) { .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 520px) { .stats { grid-template-columns: 1fr; } }
        .stat { padding: 14px; border: 1px solid #dde3ec; border-radius: 12px; background: #ffffff; }
        .stat-label { color: #6b7685; font-size: 12px; }
        .stat-value { margin-top: 4px; font-size: 24px; font-weight: 700; line-height: 1.1; }
        .stat-link { display: inline-block; margin-top: 8px; color: #1f3a5f; font-size: 12px; font-weight: 600; text-decoration: none; }
        .stat-link:hover { text-decoration: underline; }
        .search {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
            padding: 8px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 12px;
        }
        .search input {
            flex: 1 1 320px;
            padding: 11px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font: inherit;
            color: #1b2430;
            background: #ffffff;
        }
        .search button {
            padding: 11px 18px;
            border: 1px solid #1f3a5f;
            border-radius: 8px;
            background: #1f3a5f;
            color: #ffffff;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
        .chip {
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #ffffff;
            color: #1f3a5f;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }
        .chip.active { border-color: #1f3a5f; background: #1f3a5f; color: #ffffff; }
        .section { padding: 10px 0 40px; }
        .section-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 10px; margin-bottom: 16px; }
        .section-head h2 { margin: 0; font-size: 20px; }
        .section-head p { margin: 4px 0 0; color: #5b6778; font-size: 13px; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        @media (max-width: 900px) { .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .grid { grid-template-columns: 1fr; } }
        .card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 12px;
        }
        .card-photo {
            display: flex;
            aspect-ratio: 16 / 10;
            align-items: center;
            justify-content: center;
            background: #eef2f7;
            color: #6b7685;
            font-size: 12px;
        }
        .card-photo img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { display: flex; flex: 1; flex-direction: column; gap: 8px; padding: 14px; }
        .card-body h3 { margin: 0; font-size: 15px; }
        .meta { color: #5b6778; font-size: 12px; }
        .badge {
            display: inline-flex;
            width: fit-content;
            align-items: center;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-success { background: #e3f4ea; color: #1e7b45; }
        .badge-warning { background: #fff1d6; color: #8a5a00; }
        .badge-neutral { background: #f4f6fa; color: #6b7685; }
        .card-actions { margin-top: auto; display: flex; gap: 8px; }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border: 1px solid #1f3a5f;
            border-radius: 8px;
            background: #1f3a5f;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }
        .button.secondary { background: #ffffff; color: #1f3a5f; }
        .button.small { padding: 7px 10px; }
        .empty {
            padding: 24px;
            border: 1px solid #dde3ec;
            border-radius: 12px;
            background: #ffffff;
            color: #5b6778;
            font-size: 14px;
        }
        .taken {
            margin-top: 8px;
            padding: 18px;
            border: 1px solid #dde3ec;
            border-radius: 12px;
            background: #ffffff;
        }
        .taken h2 { margin: 0 0 4px; font-size: 17px; }
        .taken p { margin: 0 0 12px; color: #5b6778; font-size: 13px; }
        .taken-list { display: grid; gap: 8px; }
        .taken-item {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            background: #f4f6fa;
            font-size: 13px;
        }
        .taken-item a { font-weight: 600; color: #1f3a5f; text-decoration: none; }
        .taken-item a:hover { text-decoration: underline; }
        .pagination { margin-top: 20px; }
        .pagination nav { display: flex; flex-wrap: wrap; gap: 6px; }
        .pagination a, .pagination span {
            display: inline-flex;
            min-width: 34px;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            background: #ffffff;
            color: #1f3a5f;
            font-size: 12px;
            text-decoration: none;
        }
        footer { padding: 24px 0 36px; color: #6b7685; font-size: 12px; text-align: center; }
        .alert { margin-top: 14px; padding: 10px 14px; border-radius: 9px; background: #fde7e7; color: #b3261e; font-size: 13px; }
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
        <section class="hero">
            <p class="eyebrow">Dashboard pengunjung</p>
            <h1>Cari barang yang tertinggal di Fasilkom</h1>
            <p>
                Lihat barang temuan yang disimpan di lemari Tata Usaha. Temukan barangmu,
                lalu ajukan pengambilan tanpa perlu membuat akun.
            </p>

            <div class="stats">
                <div class="stat">
                    <p class="stat-label">Barang tersedia</p>
                    <p class="stat-value">{{ $totalBarangTersedia }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Sudah terambil</p>
                    <p class="stat-value">{{ $totalBarangTerambil }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Kategori</p>
                    <p class="stat-value">{{ $kategori->count() }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Lacak pengajuan</p>
                    <a class="stat-link" href="{{ route('pengajuan.cek-status') }}">Buka cek status &rarr;</a>
                </div>
            </div>

            <form class="search" method="GET" action="{{ route('beranda') }}">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    maxlength="100"
                    placeholder="Cari nama barang atau kategori, misalnya charger"
                >
                @if (request('kategori_id'))
                    <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
                @endif
                <button type="submit">Cari</button>
            </form>

            @if ($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <div class="chips" aria-label="Filter kategori">
                <a
                    class="chip {{ request('kategori_id') ? '' : 'active' }}"
                    href="{{ route('beranda', array_filter(['q' => request('q')])) }}"
                >
                    Semua
                </a>
                @foreach ($kategori as $itemKategori)
                    <a
                        class="chip {{ (string) request('kategori_id') === (string) $itemKategori->id ? 'active' : '' }}"
                        href="{{ route('beranda', array_filter(['q' => request('q'), 'kategori_id' => $itemKategori->id])) }}"
                    >
                        {{ $itemKategori->nama_kategori }}
                    </a>
                @endforeach
            </div>
        </section>

        <section class="section" aria-labelledby="barang-temuan-title">
            <div class="section-head">
                <div>
                    <h2 id="barang-temuan-title">Barang temuan</h2>
                    <p>{{ $barangTersedia->total() }} barang tersedia di lemari Tata Usaha.</p>
                </div>
            </div>

            @if ($barangTersedia->isEmpty())
                <div class="empty">Belum ada barang yang sesuai dengan pencarian.</div>
            @else
                <div class="grid">
                    @foreach ($barangTersedia as $barang)
                        <article class="card">
                            <div class="card-photo">
                                @if ($barang->foto)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                                        alt="Foto {{ $barang->nama_barang }}"
                                        loading="lazy"
                                    >
                                @else
                                    Foto belum tersedia
                                @endif
                            </div>
                            <div class="card-body">
                                <span class="badge badge-success">Tersedia</span>
                                <h3>{{ $barang->nama_barang }}</h3>
                                <p class="meta">
                                    {{ $barang->kategori?->nama_kategori ?? 'Tanpa kategori' }}
                                    &middot;
                                    {{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}
                                </p>
                                <div class="card-actions">
                                    <a class="button secondary small" href="{{ route('beranda.show', $barang) }}">
                                        Lihat detail
                                    </a>
                                    <a class="button small" href="{{ route('pengajuan.create', $barang) }}">
                                        Ajukan
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination">
                    {{ $barangTersedia->links() }}
                </div>
            @endif
        </section>

        <section class="taken" aria-labelledby="sudah-terambil-title">
            <h2 id="sudah-terambil-title">Sudah terambil</h2>
            <p>Barang-barang yang sudah diserahkan kepada pemiliknya.</p>

            @if ($barangTerambil->isEmpty())
                <div class="empty">Belum ada barang yang diambil.</div>
            @else
                <div class="taken-list">
                    @foreach ($barangTerambil as $barang)
                        <div class="taken-item">
                            <a href="{{ route('beranda.show', $barang) }}">{{ $barang->nama_barang }}</a>
                            <span class="meta">
                                {{ $barang->kategori?->nama_kategori ?? 'Tanpa kategori' }}
                                &middot;
                                {{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}
                            </span>
                            <span class="badge badge-neutral">Terambil</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="taken" aria-labelledby="riwayat-title">
            <h2 id="riwayat-title">Riwayat Permintaan Anda</h2>
            <p>Kode resi yang pernah diajukan dari browser ini.</p>

            <div id="riwayat-permintaan" class="taken-list"></div>
            <div id="riwayat-kosong" class="empty">Belum ada riwayat di browser ini.</div>
        </section>
    </main>

    <footer class="container">
        Lost and Found Fasilkom UNSIKA &middot; Barang temuan dikelola Tata Usaha.
    </footer>

    <script>
        (function () {
            const container = document.getElementById('riwayat-permintaan');
            const kosong = document.getElementById('riwayat-kosong');
            const cekStatusUrl = @json(route('pengajuan.cek-status'));

            let riwayat = [];
            try {
                riwayat = JSON.parse(localStorage.getItem('lf_riwayat') || '[]');
            } catch (error) {
                riwayat = [];
            }

            riwayat = Array.isArray(riwayat)
                ? riwayat.filter((kode) => typeof kode === 'string' && kode.length > 0)
                : [];

            if (riwayat.length === 0) {
                return;
            }

            kosong.hidden = true;

            riwayat.forEach((kode) => {
                const item = document.createElement('div');
                item.className = 'taken-item';

                const link = document.createElement('a');
                link.href = cekStatusUrl + '?kode_resi=' + encodeURIComponent(kode);
                link.textContent = kode;

                const badge = document.createElement('span');
                badge.className = 'badge badge-neutral';
                badge.textContent = 'Cek status';

                item.append(link, badge);
                container.append(item);
            });
        })();
    </script>
</body>
</html>
