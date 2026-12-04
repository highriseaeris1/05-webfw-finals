@extends('layouts.public')

@section('title')
Ajukan Pengambilan - Lost and Found Fasilkom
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
        .wrap { max-width: 920px; margin: 0 auto; padding: 32px 20px; }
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
        .subtitle { margin: 0 0 24px; color: #6b7685; }
        .layout { display: grid; gap: 20px; grid-template-columns: minmax(0, 1fr) 320px; }
        @media (max-width: 760px) { .layout { grid-template-columns: 1fr; } }
        .card {
            padding: 20px;
            background: #ffffff;
            border: 1px solid #dde3ec;
            border-radius: 14px;
        }
        .card h2 { margin: 0 0 8px; font-size: 17px; }
        .muted { color: #6b7685; font-size: 13px; }
        .alert {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 14px;
        }
        .alert.error { background: #fde7e7; border: 1px solid #f3c1c1; color: #b3261e; }
        .alert.warning { background: #fff1d6; border: 1px solid #f0d49b; color: #8a5a00; }
        .field { margin-bottom: 16px; }
        .field label { display: block; margin-bottom: 6px; font-size: 12px; font-weight: 500; color: #6b7685; }
        .field input,
        .field textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dde3ec;
            border-radius: 10px;
            font: inherit;
            color: #1b2430;
            background: #ffffff;
        }
        .field input[type="file"] { padding: 8px; }
        .field input:focus,
        .field textarea:focus {
            outline: none;
            border-color: #1f3a5f;
            box-shadow: 0 0 0 3px #dde3ec;
        }
        .error-text { margin: 6px 0 0; color: #b3261e; font-size: 12px; }
        .help { margin: 6px 0 0; color: #6b7685; font-size: 12px; }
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
        }
        .button:hover { background: #2c4a73; }
        .summary dl { margin: 0; display: grid; gap: 10px; }
        .summary dt { color: #6b7685; font-size: 12px; }
        .summary dd { margin: 2px 0 0; font-size: 14px; }
        .note {
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            background: #eef2f7;
            color: #334155;
            font-size: 13px;
            line-height: 1.5;
        }
        .consent {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin: 4px 0 16px;
            padding: 12px;
            border: 1px solid #dde3ec;
            border-radius: 10px;
            background: #f4f6fa;
            color: #5b6778;
            font-size: 12px;
            line-height: 1.5;
        }
        .consent input {
            width: 16px;
            height: 16px;
            margin-top: 2px;
            accent-color: #1f3a5f;
        }
</style>
@endpush

@section('content')
@include('partials.public-header')

<div class="wrap">
        <div style="display: flex; flex-wrap: wrap; gap: 16px;">
            <a class="back" href="{{ url('/') }}">&larr; Kembali ke beranda</a>
            <a class="back" href="{{ route('pengajuan.cek-status') }}">Cek status permintaan</a>
        </div>

        <h1>Ajukan Pengambilan Barang</h1>
        <p class="subtitle">Isi data diri dan unggah identitas. Tidak perlu login.</p>

        @if ($errors->has('barang'))
            <div class="alert error" role="alert">{{ $errors->first('barang') }}</div>
        @endif

        <div class="layout">
            <section class="card">
                <h2>Data pemohon</h2>
                <p class="muted">Kolom bertanda wajib harus diisi. Kode resi akan muncul setelah pengajuan berhasil.</p>

                @if ($barang->status !== \App\Enums\StatusBarang::Tersedia)
                    <div class="alert warning" role="alert">
                        Barang ini sedang tidak tersedia untuk diajukan.
                    </div>
                @else
                    <form method="POST" action="{{ route('pengajuan.store', $barang) }}" enctype="multipart/form-data" style="margin-top: 16px;">
                        @csrf

                        <div class="field">
                            <label for="nama_pemohon">Nama pemohon</label>
                            <input
                                id="nama_pemohon"
                                name="nama_pemohon"
                                type="text"
                                value="{{ old('nama_pemohon') }}"
                                maxlength="100"
                                required
                                placeholder="Nama sesuai KTP atau KTM"
                            >
                            @error('nama_pemohon')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="email">Email</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                maxlength="100"
                                required
                                placeholder="nama@email.com"
                            >
                            @error('email')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="npm_nik">NPM atau NIK</label>
                            <input
                                id="npm_nik"
                                name="npm_nik"
                                type="text"
                                value="{{ old('npm_nik') }}"
                                maxlength="20"
                                required
                                placeholder="Nomor induk mahasiswa atau NIK"
                            >
                            @error('npm_nik')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="foto_identitas">Foto KTP atau KTM</label>
                            <input
                                id="foto_identitas"
                                name="foto_identitas"
                                type="file"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                required
                            >
                            <p class="help">Format JPG, JPEG, atau PNG. Maksimal 2048 KB.</p>
                            @error('foto_identitas')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="field">
                            <label for="foto_selfie">Foto selfie</label>
                            <input
                                id="foto_selfie"
                                name="foto_selfie"
                                type="file"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                required
                            >
                            <p class="help">Format JPG, JPEG, atau PNG. Maksimal 2048 KB.</p>
                            @error('foto_selfie')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="consent">
                            <input
                                id="persetujuan"
                                name="persetujuan"
                                type="checkbox"
                                value="1"
                                required
                                @checked(old('persetujuan'))
                            >
                            <label for="persetujuan">
                                Saya menyetujui KTP/KTM, selfie, dan NIK saya diproses hanya untuk
                                verifikasi klaim pengambilan barang. Berkas disimpan di penyimpanan
                                privat dan hanya dapat diakses Admin.
                            </label>
                        </div>
                        @error('persetujuan')
                            <p class="error-text">{{ $message }}</p>
                        @enderror

                        <button class="button" type="submit">Ajukan pengambilan</button>
                    </form>
                @endif
            </section>

            <aside class="card summary">
                <h2>Barang yang diajukan</h2>
                <dl>
                    <div>
                        <dt>Nama barang</dt>
                        <dd>{{ $barang->nama_barang }}</dd>
                    </div>
                    <div>
                        <dt>Kategori</dt>
                        <dd>{{ $barang->kategori?->nama_kategori ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Tanggal ditemukan</dt>
                        <dd>{{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt>Ciri-ciri</dt>
                        <dd>{{ $barang->deskripsi }}</dd>
                    </div>
                </dl>

                <div class="note">
                    Simpan kode resi yang muncul setelah pengajuan. Kode itu dipakai untuk mengecek status pengambilan.
                </div>
            </aside>
        </div>
    </div>
@endsection
