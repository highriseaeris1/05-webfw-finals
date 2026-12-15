@extends('layouts.public')

@section('title')
{{ $barang->nama_barang }} - {{ __('ui.barang.title_suffix') }}
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container pb-10">
    <a class="lf-link mt-6 mb-4 inline-block text-[13px]" href="{{ route('beranda') }}">&larr; {{ __('ui.barang.back_home') }}</a>

    <div class="lf-detail-layout">
        @if ($barang->foto)
            <button
                type="button"
                class="lf-photo-trigger lf-detail-photo-frame"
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
            <div class="lf-detail-photo lf-card-photo-empty lf-detail-photo--empty" role="img" aria-label="{{ __('ui.beranda.photo_missing') }}">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <circle cx="8.5" cy="10" r="1.5" />
                    <path d="m4 17 5-5 3.5 3 2.5-2 5 4" />
                </svg>
                <span>{{ __('ui.beranda.photo_missing') }}</span>
            </div>
        @endif

        <article class="lf-detail-card">
            <span class="lf-badge lf-badge-{{ $barang->status->badgeVariant() }}">
                {{ $barang->status->label() }}
            </span>

            <h1 class="mt-3 mb-1 text-[clamp(1.5rem,3vw,2.125rem)] font-semibold leading-tight text-[var(--text-primary)]">{{ $barang->nama_barang }}</h1>
            <p class="m-0 text-[13px] text-[var(--text-muted)]">{{ __('ui.barang.detail_intro') }}</p>

            <dl class="lf-definition-grid mt-5">
                <dt>{{ __('ui.barang.category') }}</dt>
                <dd>{{ $barang->kategori?->nama_kategori ?? '-' }}</dd>
                <dt>{{ __('ui.barang.found_date') }}</dt>
                <dd>{{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}</dd>
                <dt>{{ __('ui.barang.status') }}</dt>
                <dd>{{ $barang->status->label() }}</dd>
            </dl>

            <div class="mt-5 border-t border-[var(--border-hairline)] pt-4">
                <h2 class="mb-2 text-[15px] font-semibold text-[var(--text-primary)]">{{ __('ui.barang.characteristics') }}</h2>
                <p class="m-0 whitespace-pre-line text-sm leading-relaxed text-[var(--text-secondary)]">{{ $barang->deskripsi }}</p>
            </div>

            @if ($barang->status === \App\Enums\StatusBarang::Tersedia)
                <div class="mt-6 flex flex-wrap gap-3">
                    <a class="lf-btn" href="{{ route('pengajuan.create', $barang) }}">{{ __('ui.barang.claim_now') }}</a>
                    <a class="lf-btn lf-btn-secondary" href="{{ route('pengajuan.cek-status') }}">{{ __('ui.barang.check_status') }}</a>
                </div>
            @else
                <div class="lf-alert lf-alert-warning mt-4" role="alert">
                    {{ __('ui.barang.already_taken_notice') }}
                </div>
            @endif

            <div class="lf-alert mt-4">
                {{ __('ui.barang.privacy_note') }}
            </div>
        </article>
    </div>
</main>
@endsection
