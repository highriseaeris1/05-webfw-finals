@extends('layouts.panel')

@section('title', __('ui.dashboard.admin_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.dashboard.admin_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.dashboard.admin_intro') }}</p>
            </div>
        </header>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('admin.barang.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.available_items') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $barangTersedia }}</p>
            </a>

            <a href="{{ route('admin.permintaan.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.submitted_requests') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                    </svg>
                </div>
                <p class="lf-kpi__value {{ $permintaanDiajukan > 0 ? 'lf-kpi__value--warn' : '' }}">{{ $permintaanDiajukan }}</p>
            </a>

            <a href="{{ route('admin.riwayat.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.collected_this_month') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $terambilBulanIni }}</p>
            </a>

            <a href="{{ route('admin.umur-barang.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.items_over_one_year') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
                <p class="lf-kpi__value {{ $barangLebihSatuTahun > 0 ? 'lf-kpi__value--warn' : '' }}">{{ $barangLebihSatuTahun }}</p>
            </a>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="lf-card flex h-full flex-col p-5">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.request_summary_title') }}</h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.request_summary_intro') }}</p>
                    </div>
                    <span class="rounded-lg border border-[var(--border-hairline)] bg-[var(--surface-subtle)] px-3 py-1.5 text-xs font-medium tabular-nums text-[var(--text-primary)]">
                        {{ __('ui.common.today') }} {{ $permintaanHariIni }}
                    </span>
                </div>

                <div class="lf-metric-strip mt-4">
                    <div class="lf-metric-strip__cell">
                        <p class="lf-metric-strip__label">{{ __('ui.dashboard_metric.total_requests') }}</p>
                        <p class="lf-metric-strip__val">{{ $totalPermintaan }}</p>
                    </div>
                    <div class="lf-metric-strip__cell lf-metric-strip__cell--warn">
                        <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Diajukan->label() }}</p>
                        <p class="lf-metric-strip__val lf-metric-strip__val--warn">{{ $permintaanPerStatus['diajukan'] }}</p>
                    </div>
                    <div class="lf-metric-strip__cell lf-metric-strip__cell--info">
                        <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Disetujui->label() }}</p>
                        <p class="lf-metric-strip__val lf-metric-strip__val--info">{{ $permintaanPerStatus['disetujui'] }}</p>
                    </div>
                    <div class="lf-metric-strip__cell lf-metric-strip__cell--success">
                        <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Diambil->label() }}</p>
                        <p class="lf-metric-strip__val lf-metric-strip__val--success">{{ $permintaanPerStatus['diambil'] }}</p>
                    </div>
                    <div class="lf-metric-strip__cell lf-metric-strip__cell--danger">
                        <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Ditolak->label() }}</p>
                        <p class="lf-metric-strip__val lf-metric-strip__val--danger">{{ $permintaanPerStatus['ditolak'] }}</p>
                    </div>
                </div>

                <div class="mt-auto flex flex-wrap gap-2 pt-5">
                    <a href="{{ route('admin.permintaan.index') }}" class="lf-btn lf-btn-sm">
                        {{ __('ui.dashboard.manage_requests') }}
                    </a>
                    <a href="{{ route('admin.riwayat.index') }}" class="lf-btn lf-btn-secondary lf-btn-sm">
                        {{ __('ui.dashboard.view_history') }}
                    </a>
                </div>
            </section>

            <section class="lf-card flex h-full flex-col p-5">
                <div>
                    <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.master_title') }}</h2>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.master_intro') }}</p>
                </div>

                <div class="lf-metric-strip mt-4">
                    @foreach ([
                        ['label' => __('ui.table.category'), 'value' => $totalKategori],
                        ['label' => __('ui.dashboard_metric.total_items'), 'value' => $totalBarang],
                        ['label' => __('ui.dashboard_metric.total_users'), 'value' => $totalPengguna],
                        ['label' => __('ui.dashboard_metric.active_admins'), 'value' => $adminAktif],
                        ['label' => __('ui.dashboard_metric.active_supervisors'), 'value' => $pengawasAktif],
                    ] as $item)
                        <div class="lf-metric-strip__cell">
                            <p class="lf-metric-strip__label">{{ $item['label'] }}</p>
                            <p class="lf-metric-strip__val">{{ $item['value'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-auto flex flex-wrap gap-2 pt-5">
                    <a href="{{ route('admin.barang.index') }}" class="lf-btn lf-btn-secondary lf-btn-sm">
                        {{ __('ui.nav.barang') }}
                    </a>
                    <a href="{{ route('admin.kategori.index') }}" class="lf-btn lf-btn-secondary lf-btn-sm">
                        {{ __('ui.nav.kategori') }}
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="lf-btn lf-btn-secondary lf-btn-sm">
                        {{ __('ui.nav.pengguna') }}
                    </a>
                </div>
            </section>
        </div>
    </div>
@endsection
