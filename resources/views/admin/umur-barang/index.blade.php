@extends('layouts.panel')

@section('title', __('ui.admin.umur_barang.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.umur_barang.index_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">
                    {{ __('ui.admin.umur_barang.index_intro') }}
                </p>
            </div>
        </header>

        <div class="lf-toolbar">
            @foreach (['1', '2', '3'] as $nilai)
                @php $labelRentang = app()->getLocale() === 'en' ? 'Over '.$nilai.' year'.($nilai === '1' ? '' : 's') : 'Lebih dari '.$nilai.' tahun'; @endphp
                <a
                    href="{{ route('admin.umur-barang.index', ['rentang' => $nilai]) }}"
                    @if ($rentang === $nilai) aria-current="page" @endif
                    class="lf-chip {{ $rentang === $nilai ? 'active' : '' }}"
                >
                    {{ $labelRentang }}
                    <span class="lf-chip__count">{{ $jumlahPerRentang[$nilai] }}</span>
                </a>
            @endforeach
        </div>

        <div class="lf-table-wrap">
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.table.item_name') }}</th>
                        <th scope="col">{{ __('ui.table.category') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.found_date') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.age') }}</th>
                        <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $item)
                        @php $umur = (int) $item->tanggal_ditemukan->diffInYears(now()); @endphp
                        <tr>
                            <td class="font-semibold">{{ $item->nama_barang }}</td>
                            <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                            <td class="lf-col-num">{{ $item->tanggal_ditemukan->translatedFormat('d M Y') }}</td>
                            <td class="lf-col-num">
                                <x-badge :variant="$umur >= 3 ? 'danger' : ($umur >= 2 ? 'warning' : 'neutral')">
                                    <span class="tabular-nums">{{ $umur }}</span> {{ app()->getLocale() === 'en' ? 'years' : 'tahun' }}
                                </x-badge>
                            </td>
                            <td class="lf-col-actions">
                                <div>
                                    @if (in_array($item->id, $usulanAktif, true))
                                        <span class="text-xs text-[var(--text-muted)]">{{ __('ui.admin.umur_barang.already_pending') }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.umur-barang.ajukan', $item) }}">
                                            @csrf
                                            <button type="submit" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                                {{ __('ui.admin.umur_barang.propose') }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.admin.umur_barang.empty_range') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($barang->hasPages())
            <div>{{ $barang->links() }}</div>
        @endif
    </div>
@endsection
