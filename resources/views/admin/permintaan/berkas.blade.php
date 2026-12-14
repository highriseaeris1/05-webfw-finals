@extends('layouts.panel')

@section('title', __('ui.admin.permintaan.verify_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <a href="{{ route('admin.permintaan.index') }}" class="lf-link inline-flex items-center gap-1 text-xs">
                    <span aria-hidden="true">&larr;</span> {{ __('ui.nav.permintaan') }}
                </a>
                <h1 class="mt-3 text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.permintaan.verify_title') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">
                    {{ __('ui.admin.permintaan.verify_intro') }}
                </p>
            </div>
        </header>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_320px]">
            <div class="flex flex-col gap-6">
                <section class="lf-card p-6">
                    <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.permintaan.verify_title') }}</h2>

                    <dl class="lf-definition-grid mt-4">
                        <div>
                            <dt>{{ __('ui.table.receipt') }}</dt>
                            <dd class="font-semibold tabular-nums">{{ $permintaan->kode_resi }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('ui.table.request_number_long') }}</dt>
                            <dd class="tabular-nums">{{ $permintaan->nomor_permintaan }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('ui.admin.permintaan.applicant') }}</dt>
                            <dd>{{ $permintaan->nama_pemohon }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('ui.table.email') }}</dt>
                            <dd class="break-all">{{ $permintaan->email }}</dd>
                        </div>
                        <div>
                            <dt>{{ app()->getLocale() === 'en' ? 'NPM or National ID' : 'NPM atau NIK' }}</dt>
                            <dd class="tabular-nums">{{ $permintaan->npm_nik }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('ui.table.submitted_at') }}</dt>
                            <dd class="tabular-nums">{{ $permintaan->tanggal_pengajuan?->translatedFormat('d/m/Y H:i') ?? '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="grid gap-4 lg:grid-cols-2">
                    <div class="lf-card p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.permintaan.identifier_photo') }}</h2>
                            @if ($adaIdentitas)
                                <a
                                    href="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="lf-link text-xs"
                                >
                                    {{ __('ui.footer.open_in_new_tab') }}
                                </a>
                            @endif
                        </div>

                        @if ($adaIdentitas)
                            <a
                                href="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                target="_blank"
                                rel="noopener"
                                class="mt-4 block overflow-hidden rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-subtle)]"
                            >
                                <img
                                    src="{{ route('admin.permintaan.berkas.identitas', $permintaan) }}"
                                    alt="{{ __('ui.admin.permintaan.identifier_photo') }} {{ $permintaan->nama_pemohon }}"
                                    class="h-80 w-full object-contain"
                                >
                            </a>
                        @else
                            <div class="lf-empty mt-4">
                                <p class="!text-sm font-medium text-[var(--text-primary)]">{{ __('ui.admin.permintaan.identity_unavailable') }}</p>
                                <p class="mt-1 text-xs">{{ __('ui.admin.permintaan.data_note') }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="lf-card p-5">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.admin.permintaan.selfie_photo') }}</h2>
                            @if ($adaSelfie)
                                <a
                                    href="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="lf-link text-xs"
                                >
                                    {{ __('ui.footer.open_in_new_tab') }}
                                </a>
                            @endif
                        </div>

                        @if ($adaSelfie)
                            <a
                                href="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                target="_blank"
                                rel="noopener"
                                class="mt-4 block overflow-hidden rounded-xl border border-[var(--border-hairline)] bg-[var(--surface-subtle)]"
                            >
                                <img
                                    src="{{ route('admin.permintaan.berkas.selfie', $permintaan) }}"
                                    alt="{{ __('ui.admin.permintaan.selfie_photo') }} {{ $permintaan->nama_pemohon }}"
                                    class="h-80 w-full object-contain"
                                >
                            </a>
                        @else
                            <div class="lf-empty mt-4">
                                <p class="!text-sm font-medium text-[var(--text-primary)]">{{ __('ui.admin.permintaan.selfie_unavailable') }}</p>
                                <p class="mt-1 text-xs">{{ __('ui.admin.permintaan.data_note') }}</p>
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            <aside class="flex h-fit flex-col gap-4">
                <div class="lf-card p-5">
                    <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.table.request_status') }}</h2>
                    <div class="mt-3">
                        <x-badge :variant="$permintaan->status->badgeVariant()">
                            {{ $permintaan->status->label() }}
                        </x-badge>
                    </div>
                    <p class="mt-3 text-[13px] text-[var(--text-muted)]">
                        {{ __('ui.admin.permintaan.verify_hint') }}
                    </p>
                </div>

                <div class="lf-card p-5">
                    <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.table.item') }}</h2>

                    <ul class="mt-3 flex flex-col gap-2 text-[13px] text-[var(--text-primary)]">
                        @forelse ($permintaan->detailPermintaan as $detail)
                            <li>{{ $detail->barang?->nama_barang ?? '—' }}</li>
                        @empty
                            <li class="text-[var(--text-muted)]">{{ __('ui.admin.permintaan.detail_missing') }}</li>
                        @endforelse
                    </ul>
                </div>

                <p class="lf-hint-inline">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="8" r="6.25" />
                        <path d="M8 7.25v3.5" />
                        <path d="M8 5.25h.01" />
                    </svg>
                    <span>{{ __('ui.admin.permintaan.identity_only_note') }}</span>
                </p>
            </aside>
        </div>
    </div>
@endsection
