@extends('layouts.panel')

@section('title', __('ui.dashboard.supervisor_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.dashboard.supervisor_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.dashboard.supervisor_intro') }}</p>
            </div>
        </header>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <a href="{{ route('pengawas.pemusnahan.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.nav.pemusnahan') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                    </svg>
                </div>
                <p class="lf-kpi__value {{ $usulanPemusnahan > 0 ? 'lf-kpi__value--warn' : '' }}">{{ $usulanPemusnahan }}</p>
            </a>

            <a href="{{ route('pengawas.riwayat.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.collected_this_month') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $diambilBulanIni }}</p>
            </a>

            <a href="{{ route('pengawas.laporan.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.items_entered_this_month') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5" />
                        <path d="M12 22V12" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $barangMasukBulanIni }}</p>
            </a>

            <div class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.disposed_this_year') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="20" height="5" x="2" y="3" rx="1" />
                        <path d="M4 8v11a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8" />
                        <path d="M10 12h4" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $dimusnahkanTahunIni }}</p>
            </div>
        </div>

        <section class="lf-card p-5">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.report_summary_title') }}</h2>
                    <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.report_summary_intro') }}</p>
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
        </section>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
            {{-- min-w-0 wajib: tanpa ini tabel di dalamnya memaksa lebar kolom
                 melebihi viewport ponsel sehingga halaman ikut bergeser. --}}
            <div class="flex min-w-0 flex-col gap-6">
                <section class="flex flex-col gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.disposal_candidates_title') }}</h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.disposal_candidates_intro') }}</p>
                    </div>

                    @if ($kandidatPemusnahan->isEmpty())
                        <div class="lf-empty">
                            <p class="!text-sm font-medium text-[var(--text-primary)]">{{ __('ui.dashboard.disposal_empty_title') }}</p>
                            <p class="mt-1 text-xs">{{ __('ui.dashboard.disposal_empty_body') }}</p>
                        </div>
                    @else
                        <div class="lf-table-wrap">
                            <table class="min-w-full text-left">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('ui.table.item_name') }}</th>
                                        <th scope="col">{{ __('ui.table.category') }}</th>
                                        <th scope="col" class="lf-col-num">{{ __('ui.table.found_date') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kandidatPemusnahan as $item)
                                        <tr>
                                            <td class="font-medium">{{ $item->nama_barang }}</td>
                                            <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                                            <td class="lf-col-num">{{ $item->tanggal_ditemukan->translatedFormat('d M Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>

                <section class="flex flex-col gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.recent_history_title') }}</h2>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.recent_history_intro') }}</p>
                    </div>

                    @if ($riwayatDiambilTerbaru->isEmpty())
                        <div class="lf-empty">
                            <p class="!text-sm font-medium text-[var(--text-primary)]">{{ __('ui.dashboard.recent_history_empty_title') }}</p>
                            <p class="mt-1 text-xs">{{ __('ui.dashboard.recent_history_empty_body') }}</p>
                        </div>
                    @else
                        <div class="lf-table-wrap">
                            <table class="min-w-full text-left">
                                <thead>
                                    <tr>
                                        <th scope="col">{{ __('ui.table.receipt') }}</th>
                                        <th scope="col">{{ __('ui.table.applicant') }}</th>
                                        <th scope="col">{{ __('ui.table.item') }}</th>
                                        <th scope="col" class="lf-col-num">{{ __('ui.table.collected_at') }}</th>
                                        <th scope="col">{{ __('ui.table.handed_over_by') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($riwayatDiambilTerbaru as $riwayat)
                                        <tr>
                                            <td class="font-medium tabular-nums">{{ $riwayat->permintaan?->kode_resi ?? '—' }}</td>
                                            <td>{{ $riwayat->permintaan?->nama_pemohon ?? '—' }}</td>
                                            <td>{{ $riwayat->barang?->nama_barang ?? '—' }}</td>
                                            <td class="lf-col-num">{{ $riwayat->tanggal_diambil?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                                            <td>{{ $riwayat->admin?->name ?? '—' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <aside class="lf-card h-fit min-w-0 p-5">
                <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.dashboard.report_title') }}</h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.dashboard.report_intro') }}</p>

                <form method="GET" action="{{ route('pengawas.laporan.index') }}" class="mt-4 flex flex-col gap-3">
                    <div class="lf-field !mb-0">
                        <label for="laporan-tanggal-awal">{{ __('ui.common.start_date') }}</label>
                        <input
                            id="laporan-tanggal-awal"
                            name="tanggal_awal"
                            type="date"
                            value="{{ now()->startOfMonth()->toDateString() }}"
                            class="lf-input tabular-nums"
                        >
                    </div>

                    <div class="lf-field !mb-0">
                        <label for="laporan-tanggal-akhir">{{ __('ui.common.end_date') }}</label>
                        <input
                            id="laporan-tanggal-akhir"
                            name="tanggal_akhir"
                            type="date"
                            value="{{ now()->toDateString() }}"
                            class="lf-input tabular-nums"
                        >
                    </div>

                    <div class="border-t border-[var(--border-hairline)] pt-3">
                        <button type="submit" class="lf-btn w-full">
                            {{ __('ui.dashboard.report_summary_label') }}
                        </button>
                    </div>

                    <div class="flex flex-col gap-2 border-t border-[var(--border-hairline)] pt-3">
                        <button
                            type="submit"
                            formaction="{{ route('pengawas.laporan.pdf') }}"
                            class="lf-btn lf-btn-secondary w-full"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                                <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                <path d="M10 9H8" />
                                <path d="M16 13H8" />
                                <path d="M16 17H8" />
                            </svg>
                            {{ __('ui.pengawas.laporan.print_pdf') }}
                        </button>

                        <button
                            type="submit"
                            formaction="{{ route('pengawas.laporan.excel') }}"
                            class="lf-btn lf-btn-secondary w-full"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" x2="12" y1="15" y2="3" />
                            </svg>
                            {{ __('ui.pengawas.laporan.export_excel') }}
                        </button>
                    </div>
                </form>
            </aside>
        </div>
    </div>
@endsection
