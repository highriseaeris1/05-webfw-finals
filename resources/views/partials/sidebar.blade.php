@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();

    // Ikon seragam 16px stroke 1.5 agar label menu sejajar di semua item.
    $ikon = [
        'dashboard' => 'M2.5 2.5h4.5v4.5H2.5zM9 2.5h4.5v4.5H9zM2.5 9H7v4.5H2.5zM9 9h4.5v4.5H9z',
        'permintaan' => 'M5.5 1.5h5l4 3.5v9.5h-13v-13h4Zm0 0v4.5h4.5M5.5 8.5h5M5.5 11h5',
        'barang' => 'M2.5 5.5 8 2.5l5.5 3v5L8 13.5l-5.5-3v-5ZM2.5 5.5 8 8.5l5.5-3M8 8.5v5',
        'kategori' => 'M2.5 2.5h11v3.5h-11zM2.5 7.5h7v6h-7zM11 9.5h2.5V13H11',
        'umur' => 'M8 1.5a6.5 6.5 0 1 1 0 13 6.5 6.5 0 0 1 0-13Zm0 3v4l2.5 1.5',
        'riwayat' => 'M2.5 8a5.5 5.5 0 1 1 1.6 3.9M2.5 8V4.5M2.5 8H6M8 5.5V8l2 1.5',
        'pengguna' => 'M6 8.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm0 0c2 0 3.5 1 3.5 2.5V12H2.5v-1C2.5 9.5 4 8.5 6 8.5Zm4.6-.4a2.5 2.5 0 0 0 0-4.6M11 8.6c1.2.3 2 1.1 2 2.4v1',
        'pemusnahan' => 'M3.5 4h9M6.5 4V2.5h3V4M4.5 4l.5 9.5h6L11.5 4M6.5 6.5v4M9.5 6.5v4',
        'laporan' => 'M4 13.5v-4M8 13.5v-8M12 13.5V2.5',
        'arsip' => 'M2.5 5.5h11v8h-11zM2.5 5.5 5 2.5h6l2.5 3M5.5 8.5h5M5.5 11h3',
        'tentang' => 'M8 1.5a6.5 6.5 0 1 1 0 13 6.5 6.5 0 0 1 0-13Zm0 4.2v4M8 11.8h.01',
    ];

    $menu = $isAdmin
        ? [
            ['label' => __('ui.nav.dashboard'), 'route' => 'admin.dashboard', 'icon' => 'dashboard'],
            ['label' => __('ui.nav.permintaan'), 'route' => 'admin.permintaan.index', 'active' => 'admin.permintaan.*', 'icon' => 'permintaan'],
            ['label' => __('ui.nav.barang'), 'route' => 'admin.barang.index', 'active' => 'admin.barang.*', 'icon' => 'barang'],
            ['label' => __('ui.nav.kategori'), 'route' => 'admin.kategori.index', 'active' => 'admin.kategori.*', 'icon' => 'kategori'],
            ['label' => __('ui.nav.umur_barang'), 'route' => 'admin.umur-barang.index', 'active' => 'admin.umur-barang.*', 'icon' => 'umur'],
            ['label' => __('ui.nav.riwayat'), 'route' => 'admin.riwayat.index', 'icon' => 'riwayat'],
            ['label' => __('ui.nav.pengguna'), 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'pengguna'],
            ['label' => __('ui.nav.arsip_data'), 'route' => 'admin.arsip.index', 'active' => 'admin.arsip.*', 'icon' => 'arsip'],
            ['label' => __('ui.nav.about_app'), 'dialog' => 'about-app-dialog', 'icon' => 'tentang'],
        ]
        : [
            ['label' => __('ui.nav.dashboard'), 'route' => 'pengawas.dashboard', 'icon' => 'dashboard'],
            ['label' => __('ui.nav.pemusnahan'), 'route' => 'pengawas.pemusnahan.index', 'active' => 'pengawas.pemusnahan.*', 'icon' => 'pemusnahan'],
            ['label' => __('ui.nav.riwayat'), 'route' => 'pengawas.riwayat.index', 'icon' => 'riwayat'],
            ['label' => __('ui.nav.laporan'), 'route' => 'pengawas.laporan.index', 'active' => 'pengawas.laporan.*', 'icon' => 'laporan'],
        ];
@endphp

<aside class="lf-sidebar flex w-full shrink-0 flex-col gap-5 px-4 py-5" data-sidebar>
    <div class="lf-sidebar__brand flex items-center gap-2.5">
        <img
            src="{{ asset('icon.png') }}"
            alt="Logo Lost and Found Fasilkom"
            width="32"
            height="32"
            class="lf-sidebar__brand-icon h-8 w-8 rounded-lg object-contain"
        >
        <div class="lf-sidebar__brand-text min-w-0">
            <p class="text-sm font-semibold text-[var(--text-primary)]">Lost and Found</p>
            <p class="text-xs text-[var(--text-muted)]">{{ $isAdmin ? __('ui.nav.admin_panel') : __('ui.nav.supervisor_panel') }}</p>
        </div>
    </div>

    <button type="button" class="lf-sidebar-toggle" data-sidebar-toggle aria-expanded="true" aria-label="{{ __('ui.nav.toggle_sidebar') }}" title="{{ __('ui.nav.toggle_sidebar') }}">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 3.5 5 4.5-5 4.5" />
        </svg>
    </button>

    <nav class="lf-sidebar__nav flex flex-1 flex-col gap-1" aria-label="{{ $isAdmin ? __('ui.nav.admin_menu') : __('ui.nav.supervisor_menu') }}">
        @foreach ($menu as $item)
            @php
                $active = isset($item['route']) && request()->routeIs($item['active'] ?? $item['route']);
            @endphp

            @if (isset($item['route']))
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'flex min-h-9 items-center gap-2.5 rounded-lg border px-3 py-2 text-sm no-underline transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--border-strong)]',
                        'border-[var(--border-hairline)] bg-[var(--surface-subtle)] font-medium text-[var(--text-primary)]' => $active,
                        'border-transparent font-normal text-[var(--text-muted)] hover:bg-[var(--accent-soft)] hover:text-[var(--text-primary)]' => ! $active,
                    ])
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$item['icon']] }}" />
                    </svg>
                    <span class="lf-sidebar__label truncate">{{ $item['label'] }}</span>
                </a>
            @elseif (isset($item['dialog']))
                <button
                    type="button"
                    data-dialog-open="{{ $item['dialog'] }}"
                    class="flex min-h-9 w-full items-center gap-2.5 rounded-lg border border-transparent px-3 py-2 text-left text-sm font-normal text-[var(--text-muted)] transition hover:bg-[var(--accent-soft)] hover:text-[var(--text-primary)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--border-strong)]"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$item['icon']] }}" />
                    </svg>
                    <span class="lf-sidebar__label truncate">{{ $item['label'] }}</span>
                </button>
            @else
                <span
                    aria-disabled="true"
                    title="{{ __('ui.nav.coming_soon') }}"
                    class="flex min-h-9 cursor-not-allowed items-center gap-2.5 rounded-lg border border-transparent px-3 py-2 text-sm text-[var(--text-muted)] opacity-50"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$item['icon']] }}" />
                    </svg>
                    <span class="lf-sidebar__label truncate">{{ $item['label'] }}</span>
                </span>
            @endif
        @endforeach
    </nav>

    <div class="lf-sidebar__footer-extra mt-auto flex flex-col gap-2.5 border-t border-[var(--border-hairline)] pt-4">
        <div class="lf-sidebar__user flex items-center gap-2 text-[13px] font-medium text-[var(--text-primary)]">
            <svg class="h-4 w-4 shrink-0 text-[var(--text-muted)]" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7.5a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm0 0c2.2 0 4 1.1 4 3v1H4v-1c0-1.9 1.8-3 4-3Z" />
            </svg>
            <span class="truncate">{{ $user->name }}</span>
        </div>

        <div class="lf-sidebar__controls">
            @include('partials.locale-toggle')

            @include('partials.theme-toggle')
        </div>

        <div class="lf-sidebar__links">
            <a href="{{ route('password.edit') }}" class="text-xs text-[var(--text-muted)] underline underline-offset-2 transition hover:text-[var(--text-primary)]">
                {{ __('ui.nav.change_password') }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs text-[var(--text-muted)] underline underline-offset-2 transition hover:text-[var(--text-primary)]">
                    {{ __('ui.nav.sign_out') }}
                </button>
            </form>
        </div>
    </div>
</aside>
