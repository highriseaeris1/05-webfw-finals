@extends('layouts.public')

@section('title')
Pengajuan Berhasil - Lost and Found Fasilkom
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
        .wrap { max-width: 620px; margin: 0 auto; padding: 40px 20px; }
        .card {
            padding: 28px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 14px;
        }
        h1 { margin: 0 0 8px; font-size: 24px; }
        .muted { color: #6b7685; font-size: 14px; line-height: 1.6; }
        .code-box {
            margin: 20px 0;
            padding: 18px;
            border: 1px solid #b8e0c8;
            border-radius: 12px;
            background: #e3f4ea;
            text-align: center;
        }
        .code-label { margin: 0 0 6px; color: #1e7b45; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .code { margin: 0; color: #145c33; font-size: 28px; font-weight: 700; letter-spacing: .08em; }
        .warning {
            padding: 14px;
            border: 1px solid #f0d49b;
            border-radius: 10px;
            background: #fff1d6;
            color: #8a5a00;
            font-size: 14px;
        }
        .note {
            margin-top: 18px;
            padding: 14px;
            border-radius: 10px;
            background: #eef2f7;
            color: #334155;
            font-size: 13px;
            line-height: 1.6;
        }
        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
            padding: 12px 16px;
            border: 1px solid #1f3a5f;
            border-radius: 10px;
            background: #1f3a5f;
            color: #ffffff;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        .button.secondary { border-color: #dde3ec; background: #ffffff; color: #1f3a5f; }
</style>
@endpush

@section('content')
@include('partials.public-header')

<div class="wrap">
        <div class="card">
            <h1>Pengajuan berhasil dikirim</h1>
            <p class="muted">Pengajuan pengambilan barang sudah dicatat. Admin akan memeriksa data dan identitas yang diunggah.</p>

            @if (session('kode_resi'))
                <div class="code-box">
                    <p class="code-label">Kode resi Anda</p>
                    <p class="code">{{ session('kode_resi') }}</p>
                </div>

                <p class="muted">
                    Simpan kode resi ini. Kode tersebut dipakai untuk mengecek status pengambilan.
                    Jangan membagikannya kepada orang lain.
                </p>
            @else
                <div class="warning" role="alert">
                    Kode resi tidak ditemukan. Silakan kembali ke beranda dan ajukan pengambilan lagi.
                </div>
            @endif

            <div class="note">
                Status pengajuan dapat berubah menjadi Diajukan, Disetujui, Diambil, atau Ditolak.
                Bawa KTP/KTM asli saat mengambil barang di Tata Usaha.
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px;">
                <a class="button" style="margin-top: 0;" href="{{ route('pengajuan.cek-status') }}">Cek status permintaan</a>
                <a class="button secondary" style="margin-top: 0;" href="{{ url('/') }}">Kembali ke beranda</a>
            </div>
        </div>
    </div>

    <script nonce="{{ $cspNonce }}">
        (function () {
            const kode = @json(session('kode_resi'));

            if (!kode) {
                return;
            }

            try {
                // Simpan kode resi agar bisa ditampilkan lagi di beranda pengunjung.
                let riwayat = JSON.parse(localStorage.getItem('lf_riwayat') || '[]');

                riwayat = Array.isArray(riwayat)
                    ? riwayat.filter((item) => typeof item === 'string' && item.length > 0)
                    : [];

                riwayat = [kode, ...riwayat.filter((item) => item !== kode)].slice(0, 10);
                localStorage.setItem('lf_riwayat', JSON.stringify(riwayat));
            } catch (error) {
                // localStorage bisa diblokir; abaikan agar halaman tetap tampil.
            }
        })();
    </script>
@endsection
