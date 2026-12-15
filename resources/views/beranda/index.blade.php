@extends('layouts.public')

@section('title')
{{ __('ui.beranda.title') }}
@endsection

@section('content')
@include('partials.public-header')

<div class="lf-hero-ambience" aria-hidden="true">
    <span class="lf-hero-orb lf-hero-orb--a"></span>
    <span class="lf-hero-orb lf-hero-orb--b"></span>
</div>

<main class="lf-container lf-beranda-main">
    <section class="lf-hero">
        <h1 class="lf-hero-title">{{ __('ui.beranda.heading') }}</h1>
        <p>{{ __('ui.beranda.intro') }}</p>

        <div class="lf-stats">
            <div class="lf-stat">
                <p class="lf-stat-label">{{ __('ui.beranda.stats.available') }}</p>
                <p class="lf-stat-value">{{ $totalBarangTersedia }}</p>
            </div>
            <div class="lf-stat">
                <p class="lf-stat-label">{{ __('ui.beranda.stats.taken') }}</p>
                <p class="lf-stat-value">{{ $totalBarangTerambil }}</p>
            </div>
            <div class="lf-stat">
                <p class="lf-stat-label">{{ __('ui.beranda.stats.categories') }}</p>
                <p class="lf-stat-value">{{ $kategori->count() }}</p>
            </div>
            <a class="lf-stat lf-stat--interactive" href="{{ route('pengajuan.cek-status') }}">
                <p class="lf-stat-label">{{ __('ui.beranda.stats.track') }}</p>
                <p class="lf-stat-link">{{ __('ui.beranda.stats.track_link') }} &rarr;</p>
            </a>
        </div>

        <form class="lf-search" method="GET" action="{{ route('beranda') }}" role="search">
            <div class="lf-search-wrap">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true"><circle cx="7" cy="7" r="4.5" /><path d="m10.5 10.5 3 3" /></svg>
                <input
                    class="lf-search-input"
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    maxlength="100"
                    placeholder="{{ __('ui.beranda.search_placeholder') }}"
                    aria-label="{{ __('ui.beranda.search_label') }}"
                >
            </div>
            @if (request('kategori_id'))
                <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
            @endif
            <button class="lf-btn" type="submit">{{ __('ui.beranda.search_button') }}</button>
        </form>

        @if ($errors->any())
            <div class="lf-alert lf-alert-error mt-4" role="alert">{{ $errors->first() }}</div>
        @endif

        <div class="lf-chips" aria-label="{{ __('ui.beranda.filter_label') }}">
            <a
                class="lf-chip {{ request('kategori_id') ? '' : 'active' }}"
                href="{{ route('beranda', array_filter(['q' => request('q')])) }}"
            >
                {{ __('ui.beranda.filter_all') }}
            </a>
            @foreach ($kategori as $itemKategori)
                <a
                    class="lf-chip {{ (string) request('kategori_id') === (string) $itemKategori->id ? 'active' : '' }}"
                    href="{{ route('beranda', array_filter(['q' => request('q'), 'kategori_id' => $itemKategori->id])) }}"
                >
                    {{ $itemKategori->nama_kategori }}
                </a>
            @endforeach
        </div>
    </section>

    <section class="lf-section" aria-labelledby="barang-temuan-title">
        <div class="lf-section-head">
            <div>
                <h2 id="barang-temuan-title">{{ __('ui.beranda.list_title') }}</h2>
                <p>{{ __('ui.beranda.list_count', ['count' => $barangTersedia->total()]) }}</p>
            </div>
        </div>

        @if ($barangTersedia->isEmpty())
            <div class="lf-empty">{{ __('ui.beranda.empty_result') }}</div>
        @else
            <div class="lf-grid">
                @foreach ($barangTersedia as $barang)
                    <article class="lf-card">
                        <div class="lf-card-photo-wrap">
                            @if ($barang->foto)
                                <button
                                    type="button"
                                    class="lf-photo-trigger block h-full w-full"
                                    data-lightbox-src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                                    data-lightbox-title="{{ $barang->nama_barang }}"
                                    data-lightbox-alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                                    aria-label="{{ __('ui.beranda.zoom_photo', ['nama' => $barang->nama_barang]) }}"
                                >
                                    <img
                                        class="lf-card-photo"
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                                        alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                                        loading="lazy"
                                    >
                                </button>
                            @else
                                <div class="lf-card-photo-empty" role="img" aria-label="{{ __('ui.beranda.photo_missing') }}">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                        <circle cx="8.5" cy="10" r="1.5" />
                                        <path d="m4 17 5-5 3.5 3 2.5-2 5 4" />
                                    </svg>
                                    <span>{{ __('ui.beranda.photo_missing') }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="lf-card-body">
                            <div class="lf-card-head">
                                <h3 class="m-0 text-sm font-medium text-[var(--text-primary)]">{{ $barang->nama_barang }}</h3>
                                <span class="lf-badge lf-badge-success">{{ __('ui.barang.status_available') }}</span>
                            </div>
                            <p class="lf-card-meta">
                                {{ $barang->kategori?->nama_kategori ?? __('ui.beranda.no_category') }}
                                &middot;
                                {{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}
                            </p>
                            <div class="lf-card-actions">
                                <a class="lf-btn lf-btn-secondary lf-btn-sm" href="{{ route('beranda.show', $barang) }}">
                                    {{ __('ui.beranda.view_detail') }}
                                </a>
                                <a class="lf-btn lf-btn-sm" href="{{ route('pengajuan.create', $barang) }}">
                                    {{ __('ui.beranda.claim') }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="lf-pagination mt-6">
                {{ $barangTersedia->links() }}
            </div>
        @endif
    </section>

    <section class="lf-list-card mb-4" aria-labelledby="sudah-terambil-title">
        <h2 class="mb-1 text-base font-semibold text-[var(--text-primary)]" id="sudah-terambil-title">{{ __('ui.beranda.taken_title') }}</h2>
        <p class="mb-4 text-[13px] text-[var(--text-muted)]">{{ __('ui.beranda.taken_intro') }}</p>

        @if ($barangTerambil->isEmpty())
            <div class="lf-empty">{{ __('ui.beranda.taken_empty') }}</div>
        @else
            <div>
                @foreach ($barangTerambil as $barang)
                    <div class="lf-list-row">
                        <a class="lf-list-title" href="{{ route('beranda.show', $barang) }}">{{ $barang->nama_barang }}</a>
                        <span class="lf-list-cat">{{ $barang->kategori?->nama_kategori ?? __('ui.beranda.no_category') }}</span>
                        <time class="lf-list-date">{{ $barang->tanggal_ditemukan?->format('d/m/Y') ?? '-' }}</time>
                        <span class="lf-badge lf-badge-neutral justify-self-end">{{ __('ui.barang.status_taken_badge') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <section class="lf-list-card mb-10" aria-labelledby="riwayat-title">
        <h2 class="mb-1 text-base font-semibold text-[var(--text-primary)]" id="riwayat-title">{{ __('ui.history.title') }}</h2>
        <p class="mb-2 text-[13px] text-[var(--text-muted)]">{{ __('ui.history.intro') }}</p>

        {{-- Riwayat resi diisi app.js dari atribut data-* agar tidak perlu inline script. --}}
        <div
            id="riwayat-permintaan"
            data-cek-status-url="{{ route('pengajuan.cek-status') }}"
            data-badge-label="{{ __('ui.history.badge') }}"
        ></div>
        <div id="riwayat-kosong" class="lf-empty">{{ __('ui.history.empty') }}</div>
    </section>
</main>
@endsection
