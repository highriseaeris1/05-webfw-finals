@extends('layouts.panel')

@section('title', __('ui.admin.barang.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.barang.index_heading') }}</h1>
                <p class="mt-1 text-[13px] tabular-nums text-[var(--text-muted)]">
                    @if ($filters['q'] !== '' || $filters['kategori_id'] !== null || $filters['status'] !== '' || $filters['lokasi'] !== '')
                        {{ __('ui.admin.barang.result_count', ['count' => $barang->total()]) }}.
                    @else
                        {{ __('ui.admin.barang.result_count', ['count' => $totalBarang]) }}.
                    @endif
                </p>
            </div>

            <a href="{{ route('admin.barang.create') }}" class="lf-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
            </svg>
                {{ __('ui.admin.barang.create_title') }}
            </a>
        </header>

        @if ($errors->any())
            <div class="lf-alert lf-alert-error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="GET" action="{{ route('admin.barang.index') }}" class="lf-toolbar">
            <div class="lf-search-wrap">
                <label for="q" class="sr-only">{{ __('ui.common.keyword') }}</label>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path d="m10.5 10.5 3 3" />
            </svg>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $filters['q'] }}"
                    maxlength="100"
                    placeholder="{{ __('ui.admin.barang.search_placeholder') }}"
                    class="lf-input"
                >
            </div>

            <div class="min-w-[160px]">
                <label for="kategori_id" class="sr-only">{{ __('ui.admin.barang.filter_category_label') }}</label>
                <select id="kategori_id" name="kategori_id" class="lf-input">
                    <option value="">{{ __('ui.admin.barang.filter_all_categories') }}</option>
                    @foreach ($daftarKategori as $kat)
                        <option value="{{ $kat->id }}" @selected($filters['kategori_id'] === $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-[148px]">
                <label for="status" class="sr-only">{{ __('ui.admin.barang.filter_status_label') }}</label>
                <select id="status" name="status" class="lf-input">
                    <option value="">{{ __('ui.admin.barang.filter_all_status') }}</option>
                    @foreach ($daftarStatus as $statusItem)
                        <option value="{{ $statusItem->value }}" @selected($filters['status'] === $statusItem->value)>
                            {{ $statusItem->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-[160px]">
                <label for="lokasi" class="sr-only">{{ __('ui.admin.barang.location_search_label') }}</label>
                <input
                    id="lokasi"
                    name="lokasi"
                    type="search"
                    list="lokasi-options"
                    value="{{ $filters['lokasi'] }}"
                    maxlength="150"
                    placeholder="{{ __('ui.admin.barang.location_search_placeholder') }}"
                    class="lf-input"
                >
                <datalist id="lokasi-options">
                    @foreach ($daftarLokasi as $lokasiTersedia)
                        <option value="{{ $lokasiTersedia }}"></option>
                    @endforeach
                </datalist>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="lf-btn">
                    {{ __('ui.admin.barang.filter_submit') }}
                </button>

                @if ($filters['q'] !== '' || $filters['kategori_id'] !== null || $filters['status'] !== '' || $filters['lokasi'] !== '')
                    <a href="{{ route('admin.barang.index') }}" class="lf-btn lf-btn-secondary">
                        {{ __('ui.admin.barang.filter_reset') }}
                    </a>
                @endif
            </div>
        </form>

        <div class="lf-table-wrap">
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.table.item_name') }}</th>
                        <th scope="col">{{ __('ui.table.category') }}</th>
                        <th scope="col">{{ __('ui.table.finder') }}</th>
                        <th scope="col">{{ __('ui.table.location') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.found_date') }}</th>
                        <th scope="col">{{ __('ui.table.status') }}</th>
                        <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $item)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($item->foto !== null && Storage::disk('public')->exists($item->foto))
                                        <button
                                            type="button"
                                            class="lf-photo-trigger shrink-0 overflow-hidden rounded-lg"
                                            data-lightbox-src="{{ Storage::url($item->foto) }}"
                                            data-lightbox-title="{{ $item->nama_barang }}"
                                            data-lightbox-alt="{{ __('ui.table.photo') }} {{ $item->nama_barang }}"
                                            aria-label="{{ __('ui.beranda.zoom_photo', ['nama' => $item->nama_barang]) }}"
                                        >
                                            <img
                                                src="{{ Storage::url($item->foto) }}"
                                                alt="{{ __('ui.table.photo') }} {{ $item->nama_barang }}"
                                                class="h-11 w-11 rounded-lg border border-[var(--border-hairline)] object-cover"
                                                loading="lazy"
                                            >
                                        </button>
                                    @else
                                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-dashed border-[var(--border-strong)] bg-[var(--surface-subtle)] text-xs font-medium text-[var(--text-muted)]">
                                            {{ __('ui.table.photo') }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold">{{ $item->nama_barang }}</p>
                                        <p class="mt-1 line-clamp-1 text-xs text-[var(--text-muted)]">{{ $item->deskripsi }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->kategori?->nama_kategori ?? '—' }}</td>
                            <td>{{ $item->nama_penemu ?? '—' }}</td>
                            <td>{{ $item->lokasi_penemuan ?? '—' }}</td>
                            <td class="lf-col-num">{{ $item->tanggal_ditemukan->translatedFormat('d M Y') }}</td>
                            <td>
                                <x-badge :variant="$item->status->badgeVariant()">{{ $item->status->label() }}</x-badge>
                            </td>
                            <td class="lf-col-actions">
                                <div>
                                    <a href="{{ route('admin.barang.edit', $item) }}" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                        {{ __('ui.common.edit') }}
                                    </a>

                                    @if ($item->status === \App\Enums\StatusBarang::Tersedia)
                                        <form method="POST" action="{{ route('admin.barang.destroy', $item) }}" data-confirm="{{ __('ui.admin.barang.delete_title') }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="lf-btn-danger !min-h-8 !px-3 !text-xs">
                                                {{ __('ui.common.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-[var(--text-muted)]">{{ __('ui.common.locked') }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.admin.barang.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="lf-hint-inline">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8" r="6.25" />
                <path d="M8 7.25v3.5" />
                <path d="M8 5.25h.01" />
            </svg>
            <span>{{ __('ui.admin.barang.reference_note') }}</span>
        </p>

        @if ($barang->hasPages())
            <div>{{ $barang->links() }}</div>
        @endif

    </div>
@endsection
