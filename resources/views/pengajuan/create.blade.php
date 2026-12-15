@extends('layouts.public')

@section('title')
{{ __('ui.pengajuan.title_suffix') }}
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container py-8 pb-10">
    <div class="mb-4 flex flex-wrap gap-4">
        <a class="lf-link text-[13px]" href="{{ url('/') }}">&larr; {{ __('ui.pengajuan.back_home') }}</a>
        <a class="lf-link text-[13px]" href="{{ route('pengajuan.cek-status') }}">{{ __('ui.pengajuan.track_link') }}</a>
    </div>

    <h1 class="mb-1.5 text-2xl font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.pengajuan.title') }}</h1>
    <p class="mb-6 text-sm text-[var(--text-muted)]">{{ __('ui.pengajuan.intro') }}</p>

    @if ($errors->has('barang'))
        <div class="lf-alert lf-alert-error mb-4" role="alert">{{ $errors->first('barang') }}</div>
    @endif

    <div class="lf-form-layout">
        <section class="lf-card p-5">
            <h2 class="mb-2 text-[17px] font-semibold text-[var(--text-primary)]">{{ __('ui.pengajuan.applicant_data') }}</h2>
            <p class="m-0 text-[13px] text-[var(--text-muted)]">{{ __('ui.pengajuan.required_note') }}</p>

            @if ($barang->status !== \App\Enums\StatusBarang::Tersedia)
                <div class="lf-alert lf-alert-warning mt-4" role="alert">
                    {{ __('ui.barang.unavailable_notice') }}
                </div>
            @else
                <form class="mt-4" method="POST" action="{{ route('pengajuan.store', $barang) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="lf-field">
                        <label for="nama_pemohon">{{ __('ui.pengajuan.name') }}</label>
                        <input
                            class="lf-input @error('nama_pemohon') lf-input-error @enderror"
                            id="nama_pemohon"
                            name="nama_pemohon"
                            type="text"
                            value="{{ old('nama_pemohon') }}"
                            maxlength="100"
                            required
                            placeholder="{{ __('ui.pengajuan.name_placeholder') }}"
                            @error('nama_pemohon') aria-invalid="true" aria-describedby="nama-pemohon-error" @enderror
                        >
                        @error('nama_pemohon')
                            <p id="nama-pemohon-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="email">{{ __('ui.pengajuan.email') }}</label>
                        <input
                            class="lf-input @error('email') lf-input-error @enderror"
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            maxlength="100"
                            required
                            placeholder="nama@email.com"
                            @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        >
                        @error('email')
                            <p id="email-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="nomor_whatsapp">{{ __('ui.pengajuan.whatsapp_number') }}</label>
                        <input
                            class="lf-input @error('nomor_whatsapp') lf-input-error @enderror"
                            id="nomor_whatsapp"
                            name="nomor_whatsapp"
                            type="tel"
                            inputmode="tel"
                            autocomplete="tel"
                            value="{{ old('nomor_whatsapp') }}"
                            maxlength="20"
                            placeholder="{{ __('ui.pengajuan.whatsapp_placeholder') }}"
                            @error('nomor_whatsapp') aria-invalid="true" aria-describedby="nomor-whatsapp-error" @enderror
                        >
                        <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.pengajuan.whatsapp_help') }}</p>
                        @error('nomor_whatsapp')
                            <p id="nomor-whatsapp-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="npm_nik">{{ __('ui.pengajuan.id_number') }}</label>
                        <input
                            class="lf-input @error('npm_nik') lf-input-error @enderror"
                            id="npm_nik"
                            name="npm_nik"
                            type="text"
                            value="{{ old('npm_nik') }}"
                            maxlength="20"
                            required
                            placeholder="{{ __('ui.pengajuan.id_number_placeholder') }}"
                            @error('npm_nik') aria-invalid="true" aria-describedby="npm-nik-error" @enderror
                        >
                        @error('npm_nik')
                            <p id="npm-nik-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="foto_identitas">{{ __('ui.pengajuan.id_photo') }}</label>
                        <input
                            class="lf-input @error('foto_identitas') lf-input-error @enderror"
                            id="foto_identitas"
                            name="foto_identitas"
                            type="file"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            required
                            @error('foto_identitas') aria-invalid="true" aria-describedby="foto-identitas-error" @enderror
                        >
                        <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.pengajuan.id_photo_help') }}</p>
                        @error('foto_identitas')
                            <p id="foto-identitas-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-field">
                        <label for="foto_selfie">{{ __('ui.pengajuan.selfie_photo') }}</label>
                        <input
                            class="lf-input @error('foto_selfie') lf-input-error @enderror"
                            id="foto_selfie"
                            name="foto_selfie"
                            type="file"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            required
                            @error('foto_selfie') aria-invalid="true" aria-describedby="foto-selfie-error" @enderror
                        >
                        <p class="mt-1.5 text-xs text-[var(--text-muted)]">{{ __('ui.pengajuan.selfie_photo_help') }}</p>
                        @error('foto_selfie')
                            <p id="foto-selfie-error" class="lf-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="lf-consent">
                        <input
                            class="mt-0.5 h-4 w-4 accent-[var(--accent)]"
                            id="persetujuan"
                            name="persetujuan"
                            type="checkbox"
                            value="1"
                            required
                            @checked(old('persetujuan'))
                        >
                        <label class="font-normal" for="persetujuan">
                            {{ __('ui.pengajuan.consent') }}
                        </label>
                    </div>
                    @error('persetujuan')
                        <p class="lf-error-text mb-4">{{ $message }}</p>
                    @enderror

                    <button class="lf-btn mt-4" type="submit">{{ __('ui.pengajuan.submit') }}</button>
                </form>
            @endif
        </section>

        <aside class="lf-card p-5">
            <h2 class="mb-3 text-[17px] font-semibold text-[var(--text-primary)]">{{ __('ui.pengajuan.summary_title') }}</h2>

            @if ($barang->foto)
                <button
                    type="button"
                    class="lf-photo-trigger mb-4 block w-full overflow-hidden rounded-xl"
                    data-lightbox-src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                    data-lightbox-title="{{ $barang->nama_barang }}"
                    data-lightbox-alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                    aria-label="{{ __('ui.beranda.zoom_photo', ['nama' => $barang->nama_barang]) }}"
                >
                    <img
                        class="lf-detail-photo"
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                        alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                    >
                </button>
            @else
                <div class="lf-detail-photo lf-card-photo-empty mb-4" role="img" aria-label="{{ __('ui.beranda.photo_missing') }}">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <circle cx="8.5" cy="10" r="1.5" />
                        <path d="m4 17 5-5 3.5 3 2.5-2 5 4" />
                    </svg>
                    <span>{{ __('ui.beranda.photo_missing') }}</span>
                </div>
            @endif

            <dl class="lf-definition-grid">
                <dt>{{ __('ui.pengajuan.item_name') }}</dt>
                <dd>{{ $barang->nama_barang }}</dd>
                <dt>{{ __('ui.pengajuan.category') }}</dt>
                <dd>{{ $barang->kategori?->nama_kategori ?? '-' }}</dd>
                <dt>{{ __('ui.pengajuan.found_date') }}</dt>
                <dd>{{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}</dd>
                <dt>{{ __('ui.pengajuan.characteristics') }}</dt>
                <dd>{{ $barang->deskripsi }}</dd>
            </dl>

            {{-- Satu pemicu tenang ke dialog panduan agar rincian langkah tidak berulang. --}}
            <div class="mt-5 border-t border-[var(--border-hairline)] pt-4">
                <button class="lf-btn lf-btn-secondary lf-btn-sm" type="button" data-dialog-open="visitor-guide-dialog">
                    {{ __('ui.pengajuan.guide_link_hint') }}
                </button>
            </div>

            <div class="lf-alert mt-4">
                {{ __('ui.pengajuan.receipt_notice') }}
            </div>
        </aside>
    </div>
</main>
@endsection
