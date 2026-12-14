@extends('layouts.public')

@section('title')
{{ __('ui.cek_status.title_suffix') }}
@endsection

@section('content')
@include('partials.public-header')

<main class="lf-container max-w-[48rem] py-8">
    <a class="lf-link inline-block text-[13px]" href="{{ url('/') }}">&larr; {{ __('ui.cek_status.back_home') }}</a>

    <h1 class="mt-3 mb-1.5 text-2xl font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.cek_status.title') }}</h1>
    <p class="m-0 text-sm leading-relaxed text-[var(--text-secondary)]">{{ __('ui.cek_status.intro') }}</p>

    <section class="lf-card mt-5 p-5">
        <form class="flex flex-wrap items-end gap-3" method="GET" action="{{ route('pengajuan.cek-status') }}" role="search">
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
                $badgeClasses = [
                    'diajukan' => 'warning',
                    'disetujui' => 'info',
                    'diambil' => 'neutral',
                    'ditolak' => 'danger',
                ];
            @endphp

            <div class="mt-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="m-0 text-lg font-semibold text-[var(--text-primary)]">{{ __('ui.cek_status.result_title') }}</h2>
                    <span class="lf-badge lf-badge-{{ $badgeClasses[$permintaan->status->value] ?? 'neutral' }}">
                        {{ $permintaan->status->label() }}
                    </span>
                </div>

                <dl class="lf-definition-grid mt-4">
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
                        <li class="lf-list-row lf-list-row--receipt">
                            <span class="lf-list-title">{{ $detail->barang?->nama_barang ?? __('ui.cek_status.detail_missing') }}</span>
                            @if ($detail->barang?->kategori)
                                <span class="lf-list-cat">{{ $detail->barang->kategori->nama_kategori }}</span>
                            @endif
                        </li>
                    @empty
                        <li class="lf-list-row lf-list-row--receipt">
                            <span class="lf-list-cat">{{ __('ui.cek_status.detail_missing') }}</span>
                        </li>
                    @endforelse
                </ul>

                @if ($permintaan->status === \App\Enums\StatusPermintaan::Ditolak)
                    <div class="lf-alert mt-4">
                        {{ __('ui.cek_status.rejection_note') }}
                    </div>
                @endif

                <div class="lf-alert mt-4">
                    {{ __('ui.berhasil.pickup_note') }}
                </div>
            </div>
        @elseif (! $tidakDitemukan && $kodeResi === '')
            <p class="mt-4 text-sm text-[var(--text-muted)]">{{ __('ui.cek_status.empty') }}</p>
        @endif
    </section>

    <a class="lf-link mt-5 inline-block text-[13px]" href="{{ url('/') }}">{{ __('ui.cek_status.back_home') }}</a>
</main>
@endsection
