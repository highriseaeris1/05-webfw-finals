@extends('layouts.panel')

@section('title', __('ui.riwayat.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.riwayat.index_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">
                    {{ __('ui.riwayat.index_intro') }}
                </p>
            </div>
        </header>

        <form method="GET" action="{{ route(auth()->user()->isAdmin() ? 'admin.riwayat.index' : 'pengawas.riwayat.index') }}" class="lf-toolbar">
            <div class="lf-search-wrap">
                <label for="q" class="sr-only">{{ __('ui.riwayat.search_label') }}</label>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path d="m10.5 10.5 3 3" />
                </svg>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="{{ __('ui.riwayat.search_placeholder') }}"
                    class="lf-input tabular-nums"
                >
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="lf-btn">
                    {{ __('ui.riwayat.search_button') }}
                </button>

                @if ($search !== '')
                    <a
                        href="{{ route(auth()->user()->isAdmin() ? 'admin.riwayat.index' : 'pengawas.riwayat.index') }}"
                        class="lf-btn lf-btn-secondary"
                    >
                        {{ __('ui.riwayat.reset') }}
                    </a>
                @endif
            </div>
        </form>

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
                    @forelse ($riwayat as $item)
                        <tr>
                            <td class="font-semibold tabular-nums">{{ $item->permintaan?->kode_resi ?? '—' }}</td>
                            <td>{{ $item->permintaan?->nama_pemohon ?? '—' }}</td>
                            <td>{{ $item->barang?->nama_barang ?? '—' }}</td>
                            <td class="lf-col-num">{{ $item->tanggal_diambil?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                            <td>{{ $item->admin?->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.riwayat.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($riwayat->hasPages())
            <div>{{ $riwayat->links() }}</div>
        @endif
    </div>
@endsection
