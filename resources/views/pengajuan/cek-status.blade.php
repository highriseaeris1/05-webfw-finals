@extends('layouts.public')

@section('title')
{{ __('ui.cek_status.title_suffix') }}
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container lf-cek-status py-8 pb-12">
    <a class="lf-link inline-block text-[13px]" href="{{ url('/') }}">&larr; {{ __('ui.cek_status.back_home') }}</a>

    <h1 class="mt-3 mb-1.5 text-2xl font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.cek_status.title') }}</h1>
    <p class="m-0 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.cek_status.intro') }}</p>

    <section class="lf-card mt-5 p-5">
        <form class="lf-search lf-form-inline mt-0" method="GET" action="{{ route('pengajuan.cek-status') }}" role="search">
            <label class="grid flex-1 gap-1.5 text-xs font-medium text-[var(--text-muted)]">
                {{ __('ui.cek_status.receipt_code') }}
                <input
                    class="lf-input tabular-nums"
                    type="text"
                    name="kode_resi"
                    value="{{ old('kode_resi', $kodeResi ?? '') }}"
                    maxlength="20"
                    required
                    placeholder="{{ __('ui.cek_status.receipt_placeholder') }}"
                    autocomplete="off"
                >
            </label>
            <button class="lf-btn" type="submit">{{ __('ui.cek_status.submit') }}</button>
        </form>

        @if ($errors->any())
            <div class="lf-alert lf-alert-error mt-4" role="alert">{{ $errors->first() }}</div>
        @endif

        @if ($tidakDitemukan)
            <div class="lf-alert lf-alert-warning mt-4" role="alert">
                {{ __('ui.cek_status.not_found') }}
            </div>
        @endif

        @if ($permintaan)
            @php
                $bannerVariants = [
                    'diajukan' => 'warning',
                    'disetujui' => 'success',
                    'diambil' => 'info',
                    'ditolak' => 'danger',
                ];
                $statusKey = $permintaan->status->value;
                $variant = $bannerVariants[$statusKey] ?? 'info';
            @endphp

            <div class="mt-6 border-t border-[var(--border-hairline)] pt-5">
                <div class="lf-status-header" role="status">
                    <div class="lf-status-header__row">
                        <h2 class="m-0 text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.cek_status.result_title') }}</h2>
                        <span class="lf-badge lf-badge--prominent lf-badge-{{ $variant }}">
                            {{ $permintaan->status->label() }}
                        </span>
                    </div>
                    <p class="lf-status-header__summary">{{ __('ui.cek_status.status_summary.'.$statusKey) }}</p>
                </div>

                <dl class="lf-definition-grid mt-5">
                    <dt>{{ __('ui.cek_status.receipt_code') }}</dt>
                    <dd class="font-mono">{{ $permintaan->kode_resi }}</dd>
                    <dt>{{ __('ui.cek_status.request_number') }}</dt>
                    <dd>{{ $permintaan->nomor_permintaan }}</dd>
                    <dt>{{ __('ui.cek_status.applicant') }}</dt>
                    <dd>{{ $permintaan->nama_pemohon }}</dd>
                    <dt>{{ __('ui.cek_status.submitted_at') }}</dt>
                    <dd>{{ $permintaan->tanggal_pengajuan?->format('d/m/Y H:i') ?? '-' }}</dd>
                </dl>

                <h3 class="mt-5 text-sm font-semibold text-[var(--text-primary)]">{{ __('ui.cek_status.item_section') }}</h3>
                <ul class="mt-3 grid list-none gap-2 p-0">
                    @forelse ($permintaan->detailPermintaan as $detail)
                        @php
                            $barang = $detail->barang;
                        @endphp
                        <li class="lf-list-row lf-list-row--receipt">
                            <span class="flex min-w-0 items-center gap-3">
                                @if ($barang?->foto)
                                    <button
                                        type="button"
                                        class="lf-photo-trigger shrink-0 overflow-hidden rounded-md"
                                        data-lightbox-src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                                        data-lightbox-title="{{ $barang->nama_barang }}"
                                        data-lightbox-alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                                        aria-label="{{ __('ui.beranda.zoom_photo', ['nama' => $barang->nama_barang]) }}"
                                    >
                                        <img
                                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($barang->foto) }}"
                                            alt="{{ __('ui.beranda.photo_alt', ['nama' => $barang->nama_barang]) }}"
                                            class="h-12 w-12 object-cover bg-[var(--surface-card)]"
                                            loading="lazy"
                                        >
                                    </button>
                                @elseif ($barang)
                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-md border border-[var(--border-hairline)] bg-[var(--surface-card)] text-[var(--text-muted)]" role="img" aria-label="{{ __('ui.beranda.photo_missing') }}">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <circle cx="8.5" cy="10" r="1.5" />
                                            <path d="m4 17 5-5 3.5 3 2.5-2 5 4" />
                                        </svg>
                                    </span>
                                @endif
                                <span class="lf-list-title truncate">{{ $barang?->nama_barang ?? __('ui.cek_status.detail_missing') }}</span>
                            </span>
                            @if ($barang?->kategori)
                                <span class="lf-list-cat">{{ $barang->kategori->nama_kategori }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="lf-list-row lf-list-row--receipt">
                            <span class="lf-list-cat">{{ __('ui.cek_status.detail_missing') }}</span>
                        </li>
                    @endforelse
                </ul>
            </div>
        @elseif (! $tidakDitemukan && $kodeResi === '')
            <p class="mt-4 text-sm text-[var(--text-muted)]">{{ __('ui.cek_status.empty') }}</p>
        @endif
    </section>

</main>
@endsection
