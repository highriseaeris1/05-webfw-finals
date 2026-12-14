@extends('layouts.panel')

@section('title', __('ui.pengawas.laporan.index_title').' | Lost and Found Fasilkom')

@section('content')
    @php
        $periode = \Illuminate\Support\Carbon::parse($tanggalAwal)->translatedFormat('d/m/Y')
            .' s.d. '.
            \Illuminate\Support\Carbon::parse($tanggalAkhir)->translatedFormat('d/m/Y');

        $tautanEkspor = [
            'tanggal_awal' => $tanggalAwal,
            'tanggal_akhir' => $tanggalAkhir,
        ];
    @endphp

    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.pengawas.laporan.index_title') }}</h1>
                <p class="mt-1 text-[13px] tabular-nums text-[var(--text-muted)]">
                    {{ __('ui.pengawas.laporan.intro_period', ['periode' => $periode]) }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pengawas.laporan.pdf', $tautanEkspor) }}" class="lf-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z" />
                        <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                        <path d="M10 9H8" />
                        <path d="M16 13H8" />
                        <path d="M16 17H8" />
                    </svg>
                    {{ __('ui.pengawas.laporan.print_pdf') }}
                </a>
                <a href="{{ route('pengawas.laporan.excel', $tautanEkspor) }}" class="lf-btn lf-btn-secondary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" x2="12" y1="15" y2="3" />
                    </svg>
                    {{ __('ui.pengawas.laporan.export_excel') }}
                </a>
            </div>
        </header>

        <form method="GET" action="{{ route('pengawas.laporan.index') }}" class="lf-toolbar">
            <div class="lf-field !mb-0">
                <label for="tanggal_awal">{{ __('ui.pengawas.laporan.start_date') }}</label>
                <input
                    id="tanggal_awal"
                    name="tanggal_awal"
                    type="date"
                    value="{{ $tanggalAwal }}"
                    class="lf-input tabular-nums sm:w-[180px] @error('tanggal_awal') lf-input-error @enderror"
                >
                @error('tanggal_awal')
                    <p class="lf-error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="lf-field !mb-0">
                <label for="tanggal_akhir">{{ __('ui.pengawas.laporan.end_date') }}</label>
                <input
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    type="date"
                    value="{{ $tanggalAkhir }}"
                    class="lf-input tabular-nums sm:w-[180px] @error('tanggal_akhir') lf-input-error @enderror"
                >
                @error('tanggal_akhir')
                    <p class="lf-error-text">{{ $message }}</p>
                @enderror
            </div>

            <div class="self-end">
                <button type="submit" class="lf-btn">
                    {{ __('ui.common.show') }}
                </button>
            </div>
        </form>

        <div class="lf-metric-strip">
            <div class="lf-metric-strip__cell">
                <p class="lf-metric-strip__label">{{ __('ui.dashboard_metric.total_requests') }}</p>
                <p class="lf-metric-strip__val">{{ $ringkasan['total'] }}</p>
            </div>
            <div class="lf-metric-strip__cell lf-metric-strip__cell--warn">
                <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Diajukan->label() }}</p>
                <p class="lf-metric-strip__val lf-metric-strip__val--warn">{{ $ringkasan['diajukan'] }}</p>
            </div>
            <div class="lf-metric-strip__cell lf-metric-strip__cell--info">
                <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Disetujui->label() }}</p>
                <p class="lf-metric-strip__val lf-metric-strip__val--info">{{ $ringkasan['disetujui'] }}</p>
            </div>
            <div class="lf-metric-strip__cell lf-metric-strip__cell--success">
                <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Diambil->label() }}</p>
                <p class="lf-metric-strip__val lf-metric-strip__val--success">{{ $ringkasan['diambil'] }}</p>
            </div>
            <div class="lf-metric-strip__cell lf-metric-strip__cell--danger">
                <p class="lf-metric-strip__label">{{ \App\Enums\StatusPermintaan::Ditolak->label() }}</p>
                <p class="lf-metric-strip__val lf-metric-strip__val--danger">{{ $ringkasan['ditolak'] }}</p>
            </div>
        </div>

        <div class="lf-table-wrap">
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.table.receipt') }}</th>
                        <th scope="col">{{ __('ui.table.request_number') }}</th>
                        <th scope="col">{{ __('ui.table.applicant') }}</th>
                        <th scope="col">{{ __('ui.table.item') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.request_number_long') === 'Nomor permintaan' ? 'NPM/NIK' : __('ui.table.request_number_long') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.submitted_at') }}</th>
                        <th scope="col">{{ __('ui.table.status') }}</th>
                        <th scope="col">{{ __('ui.table.processed_by') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permintaan as $item)
                        <tr>
                            <td class="font-semibold tabular-nums">{{ $item->kode_resi }}</td>
                            <td class="tabular-nums">{{ $item->nomor_permintaan }}</td>
                            <td>{{ $item->nama_pemohon }}</td>
                            <td>{{ $item->daftarNamaBarang() }}</td>
                            <td class="lf-col-num">{{ $item->npm_nik }}</td>
                            <td class="lf-col-num">
                                {{ $item->tanggal_pengajuan?->translatedFormat('d/m/Y H:i') ?? '—' }}
                            </td>
                            <td>
                                <x-badge :variant="$item->status->badgeVariant()">
                                    {{ $item->status->label() }}
                                </x-badge>
                            </td>
                            <td>{{ $item->pemroses?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.pengawas.laporan.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($permintaan->hasPages())
            <div>{{ $permintaan->links() }}</div>
        @endif

        <p class="lf-hint-inline tabular-nums">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8" r="6.25" />
                <path d="M8 7.25v3.5" />
                <path d="M8 5.25h.01" />
            </svg>
            <span>{{ __('ui.admin.barang.result_count', ['count' => $permintaan->total()]) }}. {{ __('ui.pengawas.laporan.showing') }}</span>
        </p>
    </div>
@endsection
