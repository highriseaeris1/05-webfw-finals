@extends('layouts.panel')

@section('title', __('ui.pengawas.pemusnahan.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.pengawas.pemusnahan.index_heading') }}</h1>
                <p class="mt-1 text-[13px] text-[var(--text-muted)]">
                    {{ __('ui.pengawas.pemusnahan.index_intro') }}
                </p>
            </div>
        </header>

        <section class="flex flex-col gap-3">
            <div>
                <h2 class="text-base font-semibold tabular-nums text-[var(--text-primary)]">{{ __('ui.pengawas.pemusnahan.pending_title') }} ({{ $usulan->total() }})</h2>
                <p class="mt-1 text-xs text-[var(--text-muted)]">{{ __('ui.pengawas.pemusnahan.approve_note') }}</p>
            </div>

            <div class="lf-table-wrap">
                <table class="min-w-full text-left">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.table.item_name') }}</th>
                            <th scope="col">{{ __('ui.table.category') }}</th>
                            <th scope="col" class="lf-col-num">{{ __('ui.table.found_date') }}</th>
                            <th scope="col">{{ __('ui.table.proposed_by') }}</th>
                            <th scope="col" class="lf-col-num">{{ __('ui.table.submitted_at') }}</th>
                            <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usulan as $item)
                            <tr>
                                <td class="font-medium">{{ $item->barang?->nama_barang ?? '—' }}</td>
                                <td>{{ $item->barang?->kategori?->nama_kategori ?? '—' }}</td>
                                <td class="lf-col-num">{{ $item->barang?->tanggal_ditemukan?->translatedFormat('d M Y') ?? '—' }}</td>
                                <td>{{ $item->pengusul?->name ?? '—' }}</td>
                                <td class="lf-col-num">{{ $item->tanggal_pengajuan?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                                <td class="lf-col-actions">
                                    <div class="flex-wrap">
                                        <form method="POST" action="{{ route('pengawas.pemusnahan.setujui', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="lf-btn !min-h-8 !px-3 !text-xs">
                                                {{ __('ui.pengawas.pemusnahan.approve') }}
                                            </button>
                                        </form>

                                        <details class="text-left">
                                            <summary class="cursor-pointer text-xs font-semibold text-[var(--status-danger-text)]">{{ __('ui.pengawas.pemusnahan.reject') }}</summary>
                                            <form method="POST" action="{{ route('pengawas.pemusnahan.tolak', $item) }}" class="mt-2 flex flex-col gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label class="sr-only" for="alasan-pemusnahan-{{ $item->id }}">{{ __('ui.pengawas.pemusnahan.reject_reason_label') }}</label>
                                                <textarea
                                                    id="alasan-pemusnahan-{{ $item->id }}"
                                                    name="alasan_pengawas"
                                                    rows="2"
                                                    minlength="5"
                                                    maxlength="500"
                                                    required
                                                    placeholder="{{ __('ui.pengawas.pemusnahan.reject_reason_placeholder') }}"
                                                    class="lf-textarea !min-h-16 w-56 !text-xs"
                                                ></textarea>
                                                <button type="submit" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                                    {{ __('ui.common.send') }}
                                                </button>
                                            </form>
                                        </details>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="lf-empty !border-0 !bg-transparent">
                                    {{ __('ui.pengawas.pemusnahan.empty_pending') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($usulan->hasPages())
                <div>{{ $usulan->links() }}</div>
            @endif
        </section>

        <section class="flex flex-col gap-3">
            <h2 class="text-base font-semibold text-[var(--text-primary)]">{{ __('ui.pengawas.pemusnahan.history_title') }}</h2>

            <div class="lf-table-wrap">
                <table class="min-w-full text-left">
                    <thead>
                        <tr>
                            <th scope="col">{{ __('ui.table.item_name') }}</th>
                            <th scope="col">{{ __('ui.table.status') }}</th>
                            <th scope="col">{{ __('ui.table.decided_by') }}</th>
                            <th scope="col" class="lf-col-num">{{ __('ui.table.decision_date') }}</th>
                            <th scope="col">{{ __('ui.table.reason') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $item)
                            <tr>
                                <td class="font-medium">{{ $item->barang?->nama_barang ?? '—' }}</td>
                                <td>
                                    <x-badge :variant="$item->status->badgeVariant()">{{ $item->status->label() }}</x-badge>
                                </td>
                                <td>{{ $item->penyetuju?->name ?? '—' }}</td>
                                <td class="lf-col-num">{{ $item->tanggal_keputusan?->translatedFormat('d M Y H:i') ?? '—' }}</td>
                                <td>{{ $item->alasan_pengawas ?? $item->alasan ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="lf-empty !border-0 !bg-transparent">
                                    {{ __('ui.pengawas.pemusnahan.empty_history') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
