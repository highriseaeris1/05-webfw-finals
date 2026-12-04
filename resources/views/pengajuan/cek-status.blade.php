@extends('layouts.public')

@section('title')
Cek Status Permintaan - Lost and Found Fasilkom
@endsection

@push('styles')
<style>
* { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            background: #f4f6fa;
            color: #1b2430;
            font-family: "Instrument Sans", system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        .wrap { max-width: 760px; margin: 0 auto; padding: 32px 20px; }
        .back {
            display: inline-block;
            margin-bottom: 16px;
            color: #1f3a5f;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }
        .back:hover { text-decoration: underline; }
        h1 { margin: 0 0 6px; font-size: 24px; }
        .muted { color: #6b7685; font-size: 14px; line-height: 1.6; }
        .card {
            margin-top: 20px;
            padding: 20px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 14px;
        }
        .search-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
        .search-row label { flex: 1 1 260px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; font-weight: 500; color: #6b7685; }
        .search-row input {
            width: 100%;
            padding: 12px;
            border: 1px solid #dde3ec;
            border-radius: 10px;
            font: inherit;
            color: #1b2430;
            background: #ffffff;
        }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border: 1px solid #1f3a5f;
            border-radius: 10px;
            background: #1f3a5f;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .button:hover { background: #2c4a73; }
        .alert { margin-top: 16px; padding: 12px 14px; border-radius: 10px; font-size: 14px; }
        .alert.error { background: #fde7e7; border: 1px solid #f3c1c1; color: #b3261e; }
        .alert.warning { background: #fff1d6; border: 1px solid #f0d49b; color: #8a5a00; }
        .result { margin-top: 20px; }
        .result-head { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; align-items: center; }
        .result-head h2 { margin: 0; font-size: 18px; }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 6px;
            padding: 2px 8px;
            font-size: 11px;
            font-weight: 500;
        }
        .badge-warning { background: #fff1d6; color: #8a5a00; }
        .badge-info { background: #e5eefb; color: #1f4fa3; }
        .badge-neutral { background: #f4f6fa; color: #6b7685; }
        .badge-danger { background: #fde7e7; color: #b3261e; }
        dl { margin: 16px 0 0; display: grid; gap: 12px; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }
        dt { color: #6b7685; font-size: 12px; }
        dd { margin: 3px 0 0; font-size: 14px; }
        .items { margin: 16px 0 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 8px; }
        .items li { padding: 10px 12px; border-radius: 8px; background: #f4f6fa; font-size: 14px; }
        .reason { margin-top: 16px; padding: 12px 14px; border-radius: 10px; background: #fde7e7; color: #b3261e; font-size: 14px; }
        .note { margin-top: 16px; padding: 12px 14px; border-radius: 10px; background: #eef2f7; color: #334155; font-size: 13px; line-height: 1.6; }
        .home { display: inline-block; margin-top: 18px; color: #1f3a5f; font-size: 13px; font-weight: 600; text-decoration: none; }
        .home:hover { text-decoration: underline; }
</style>
@endpush

@section('content')
@include('partials.public-header')

<div class="wrap">
        <a class="back" href="{{ url('/') }}">&larr; Kembali ke beranda</a>

        <h1>Cek Status Permintaan</h1>
        <p class="muted">Masukkan kode resi yang kamu terima setelah mengajukan pengambilan barang.</p>

        <section class="card">
            <form class="search-row" method="GET" action="{{ route('pengajuan.cek-status') }}">
                <label>
                    Kode resi
                    <input
                        type="text"
                        name="kode_resi"
                        value="{{ old('kode_resi', $kodeResi ?? '') }}"
                        maxlength="20"
                        required
                        placeholder="Contoh: LF-20261129-0001"
                        autocomplete="off"
                    >
                </label>
                <button class="button" type="submit">Cek status</button>
            </form>

            @if ($errors->any())
                <div class="alert error" role="alert">{{ $errors->first() }}</div>
            @endif

            @if ($tidakDitemukan)
                <div class="alert warning" role="alert">
                    Kode resi tidak ditemukan. Periksa kembali kode yang kamu simpan.
                </div>
            @endif

            @if ($permintaan)
                @php
                    $badgeClasses = [
                        'diajukan' => 'badge-warning',
                        'disetujui' => 'badge-info',
                        'diambil' => 'badge-neutral',
                        'ditolak' => 'badge-danger',
                    ];
                @endphp

                <div class="result">
                    <div class="result-head">
                        <h2>Status permintaan</h2>
                        <span class="badge {{ $badgeClasses[$permintaan->status->value] ?? 'badge-neutral' }}">
                            {{ $permintaan->status->label() }}
                        </span>
                    </div>

                    <dl>
                        <div>
                            <dt>Kode resi</dt>
                            <dd>{{ $permintaan->kode_resi }}</dd>
                        </div>
                        <div>
                            <dt>Nomor permintaan</dt>
                            <dd>{{ $permintaan->nomor_permintaan }}</dd>
                        </div>
                        <div>
                            <dt>Nama pemohon</dt>
                            <dd>{{ $permintaan->nama_pemohon }}</dd>
                        </div>
                        <div>
                            <dt>Tanggal permintaan</dt>
                            <dd>{{ $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}</dd>
                        </div>
                    </dl>

                    <h3 style="margin: 18px 0 0; font-size: 14px;">Barang yang diajukan</h3>
                    <ul class="items">
                        @forelse ($permintaan->detailPermintaan as $detail)
                            <li>
                                {{ $detail->barang?->nama_barang ?? 'Barang tidak ditemukan' }}
                                @if ($detail->barang?->kategori)
                                    <span class="muted">— {{ $detail->barang->kategori->nama_kategori }}</span>
                                @endif
                            </li>
                        @empty
                            <li>Detail barang tidak tersedia.</li>
                        @endforelse
                    </ul>

                    @if ($permintaan->status === \App\Enums\StatusPermintaan::Ditolak)
                        <div class="note">
                            Alasan penolakan tidak ditampilkan di halaman publik.
                            Silakan hubungi Tata Usaha dengan membawa kode resi.
                        </div>
                    @endif

                    <div class="note">
                        Bawa kode resi dan KTP/KTM asli saat mengambil barang di Tata Usaha.
                    </div>
                </div>
            @elseif (! $tidakDitemukan && $kodeResi === '')
                <p class="muted" style="margin-top: 16px;">Belum ada kode resi yang dicek.</p>
            @endif
        </section>

        <a class="home" href="{{ url('/') }}">Kembali ke beranda</a>
    </div>
@endsection
