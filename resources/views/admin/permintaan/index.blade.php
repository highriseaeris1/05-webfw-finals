@extends('layouts.panel')

@section('title', __('ui.admin.permintaan.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.permintaan.index_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">{{ __('ui.admin.permintaan.index_intro') }}</p>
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
                <p class="lf-kpi__value">{{ $ringkasan['barangTersedia'] }}</p>
            </a>

            <div class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.submitted_requests') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                        <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                    </svg>
                </div>
                <p class="lf-kpi__value {{ $ringkasan['permintaanDiajukan'] > 0 ? 'lf-kpi__value--warn' : '' }}">{{ $ringkasan['permintaanDiajukan'] }}</p>
            </div>

            <a href="{{ route('admin.riwayat.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.collected_this_month') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <path d="m9 11 3 3L22 4" />
                    </svg>
                </div>
                <p class="lf-kpi__value">{{ $ringkasan['terambilBulanIni'] }}</p>
            </a>

            <a href="{{ route('admin.umur-barang.index') }}" class="lf-kpi">
                <div class="lf-kpi__head">
                    <span>{{ __('ui.dashboard_metric.items_over_one_year') }}</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                </div>
                <p class="lf-kpi__value {{ $ringkasan['barangLebihSatuTahun'] > 0 ? 'lf-kpi__value--warn' : '' }}">{{ $ringkasan['barangLebihSatuTahun'] }}</p>
            </a>
        </div>

        @if ($errors->any())
            <div class="lf-alert lf-alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $statusLabels = collect(\App\Enums\StatusPermintaan::cases())
                ->mapWithKeys(fn ($status) => [$status->value => $status->label()]);
            $bisaAksi = auth()->check() && auth()->user()->isAdmin();
        @endphp

        <form method="GET" action="{{ route('admin.permintaan.index') }}" class="lf-toolbar">
            <div class="lf-search-wrap">
                <label for="permintaan-q" class="sr-only">{{ __('ui.admin.permintaan.search_label') }}</label>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path d="m10.5 10.5 3 3" />
                </svg>
                <input
                    id="permintaan-q"
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    maxlength="100"
                    placeholder="{{ __('ui.admin.permintaan.search_placeholder') }}"
                    class="lf-input tabular-nums"
                >
            </div>

            <div class="min-w-[152px]">
                <label for="permintaan-status" class="sr-only">{{ __('ui.admin.permintaan.filter_status_label') }}</label>
                <select id="permintaan-status" name="status" class="lf-input">
                    <option value="">{{ __('ui.admin.permintaan.filter_all_status') }}</option>
                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="permintaan-tanggal-awal" class="sr-only">{{ __('ui.common.start_date') }}</label>
                <input id="permintaan-tanggal-awal" type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="lf-input tabular-nums" aria-label="{{ __('ui.common.start_date') }}">
            </div>

            <div>
                <label for="permintaan-tanggal-akhir" class="sr-only">{{ __('ui.common.end_date') }}</label>
                <input id="permintaan-tanggal-akhir" type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="lf-input tabular-nums" aria-label="{{ __('ui.common.end_date') }}">
            </div>

            <div class="flex items-center gap-2">
                <button class="lf-btn" type="submit">{{ __('ui.admin.permintaan.filter_submit') }}</button>
                <a class="lf-btn lf-btn-secondary" href="{{ route('admin.permintaan.index') }}">{{ __('ui.admin.permintaan.filter_reset') }}</a>
            </div>
        </form>

        @if ($permintaan->isEmpty())
            <div class="lf-empty">{{ __('ui.admin.permintaan.empty') }}</div>
        @else
            <p class="text-[13px] tabular-nums text-[var(--text-muted)]">{{ __('ui.admin.barang.result_count', ['count' => $permintaan->total()]) }}.</p>

            <div class="lf-table-wrap">
                <table class="min-w-full text-left">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.table.receipt') }}</th>
                            <th scope="col">{{ __('ui.table.request_number_long') }}</th>
                            <th scope="col">{{ __('ui.table.applicant') }}</th>
                            <th scope="col">{{ __('ui.table.item') }}</th>
                            <th scope="col" class="lf-col-num">{{ __('ui.table.submitted_at') }}</th>
                            <th scope="col">{{ __('ui.table.status') }}</th>
                            <th scope="col">{{ __('ui.table.processed_by') }}</th>
                            @if ($bisaAksi)
                                <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permintaan as $item)
                            <tr>
                                <td class="font-semibold tabular-nums">{{ $item->kode_resi }}</td>
                                <td class="tabular-nums">{{ $item->nomor_permintaan }}</td>
                                <td>{{ $item->nama_pemohon }}</td>
                                <td>
                                    @forelse ($item->detailPermintaan as $detail)
                                        <div>{{ $detail->barang?->nama_barang ?? '—' }}</div>
                                    @empty
                                        —
                                    @endforelse
                                </td>
                                <td class="lf-col-num">{{ $item->tanggal_pengajuan?->translatedFormat('d/m/Y H:i') ?? '—' }}</td>
                                <td>
                                    <span class="lf-badge lf-badge-{{ $item->status->badgeVariant() }}">{{ $item->status->label() }}</span>
                                </td>
                                <td>{{ $item->pemroses?->name ?? '—' }}</td>

                                @if ($bisaAksi)
                                    <td class="lf-col-actions">
                                        <div class="flex-wrap">
                                            <a class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs" href="{{ route('admin.permintaan.berkas.show', $item) }}">
                                                {{ __('ui.admin.permintaan.verify_title') }}
                                            </a>

                                            @if ($item->status === \App\Enums\StatusPermintaan::Diajukan)
                                                <form method="POST" action="{{ route('admin.permintaan.setujui', $item) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="lf-btn !min-h-8 !px-3 !text-xs" type="submit">{{ __('ui.admin.permintaan.approve') }}</button>
                                                </form>

                                                <details class="text-left">
                                                    <summary class="cursor-pointer text-xs font-semibold text-[var(--status-danger-text)]">{{ __('ui.admin.permintaan.reject') }}</summary>
                                                    <form method="POST" action="{{ route('admin.permintaan.tolak', $item) }}" class="mt-2 flex flex-col gap-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <label class="sr-only" for="alasan-admin-{{ $item->id }}">{{ __('ui.admin.permintaan.reject_reason_label') }}</label>
                                                        <textarea id="alasan-admin-{{ $item->id }}" name="alasan_admin" rows="2" minlength="5" maxlength="1000" required placeholder="{{ __('ui.admin.permintaan.reject_reason_placeholder') }}" class="lf-textarea !min-h-16 w-56 !text-xs"></textarea>
                                                        <button class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs" type="submit">{{ __('ui.common.send') }}</button>
                                                    </form>
                                                </details>
                                            @elseif ($item->status === \App\Enums\StatusPermintaan::Disetujui)
                                                <form method="POST" action="{{ route('admin.permintaan.diambil', $item) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="lf-btn !min-h-8 !px-3 !text-xs" type="submit">{{ __('ui.admin.permintaan.mark_collected') }}</button>
                                                </form>
                                            @elseif ($item->status === \App\Enums\StatusPermintaan::Diambil)
                                                <span class="text-xs tabular-nums text-[var(--text-muted)]">{{ $item->tanggal_diproses?->translatedFormat('d/m/Y H:i') ?? __('ui.admin.permintaan.mark_collected') }}</span>
                                            @else
                                                <span class="text-xs text-[var(--text-muted)]" title="{{ $item->alasan_admin }}">{{ \Illuminate\Support\Str::limit($item->alasan_admin ?? $item->status->label(), 40) }}</span>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $permintaan->links() }}</div>
        @endif
    </div>
@endsection
