@extends('layouts.panel')

@section('title', __('ui.admin.kategori.index_title').' | Lost and Found Fasilkom')

@section('content')
    <div class="flex flex-col gap-6">
        <header class="lf-panel-header">
            <div>
                <h1 class="text-[22px] font-semibold leading-tight text-[var(--text-primary)]">{{ __('ui.admin.kategori.index_heading') }}</h1>
                <p class="mt-1 text-[13px] tabular-nums text-[var(--text-muted)]">
                    @if ($search !== '')
                        {{ $kategori->total() }} {{ __('ui.admin.kategori.search_result_prefix') }}"{{ $search }}".
                    @else
                        {{ __('ui.admin.kategori.result_count', ['count' => $totalKategori]) }}
                    @endif
                </p>
            </div>

            <a href="{{ route('admin.kategori.create') }}" class="lf-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="M12 5v14" />
                </svg>
                {{ __('ui.admin.kategori.create_title') }}
            </a>
        </header>

        <form method="GET" action="{{ route('admin.kategori.index') }}" class="lf-toolbar">
            <div class="lf-search-wrap">
                <label for="q" class="sr-only">{{ __('ui.admin.kategori.search_label') }}</label>
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path d="m10.5 10.5 3 3" />
                </svg>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="{{ __('ui.admin.kategori.search_placeholder') }}"
                    class="lf-input"
                >
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="lf-btn">
                    {{ __('ui.admin.kategori.search_button') }}
                </button>

                @if ($search !== '')
                    <a href="{{ route('admin.kategori.index') }}" class="lf-btn lf-btn-secondary">
                        {{ __('ui.common.reset') }}
                    </a>
                @endif
            </div>
        </form>

        <div class="lf-table-wrap">
            <table class="min-w-full text-left">
                <thead>
                    <tr>
                        <th scope="col">{{ __('ui.admin.kategori.name') }}</th>
                        <th scope="col" class="lf-col-num">{{ __('ui.table.item_count') }}</th>
                        <th scope="col" class="lf-col-actions">{{ __('ui.table.action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <td class="font-semibold">{{ $item->nama_kategori }}</td>
                            <td class="lf-col-num">{{ __('ui.admin.barang.result_count', ['count' => $item->barang_count]) }}</td>
                            <td class="lf-col-actions">
                                <div>
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="lf-btn lf-btn-secondary !min-h-8 !px-3 !text-xs">
                                        {{ __('ui.common.edit') }}
                                    </a>

                                    <form method="POST" action="{{ route('admin.kategori.destroy', $item) }}" data-confirm="{{ __('ui.admin.kategori.delete_title') }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lf-btn-danger !min-h-8 !px-3 !text-xs">
                                            {{ __('ui.common.delete') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="lf-empty !border-0 !bg-transparent">
                                {{ __('ui.admin.kategori.empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($kategori->hasPages())
            <div>{{ $kategori->links() }}</div>
        @endif

        <p class="lf-hint-inline">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="8" cy="8" r="6.25" />
                <path d="M8 7.25v3.5" />
                <path d="M8 5.25h.01" />
            </svg>
            <span>{{ __('ui.admin.kategori.delete_note') }}</span>
        </p>
    </div>
@endsection
