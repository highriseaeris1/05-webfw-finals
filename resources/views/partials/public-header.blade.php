<header class="lf-header">
    <div class="lf-header-inner mx-auto flex w-full max-w-[1120px] flex-wrap items-center justify-between gap-3 px-5">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-2.5 no-underline">
            <img
                src="{{ asset('icon.png') }}"
                alt="Logo Lost and Found Fasilkom"
                width="36"
                height="36"
                class="h-9 w-9 shrink-0 rounded-lg object-contain"
            >
            <span class="min-w-0">
                <span class="block truncate text-[15px] font-semibold leading-tight text-[var(--text-primary)]">Lost and Found Fasilkom</span>
                <span class="mt-0.5 block truncate text-xs leading-tight text-[var(--text-muted)]">{{ __('ui.header.tagline') }}</span>
            </span>
        </a>

        <nav class="flex flex-wrap items-center gap-1 text-sm" aria-label="{{ __('ui.header.nav') }}">
            <button
                type="button"
                data-dialog-open="visitor-guide-dialog"
                class="lf-nav-link inline-flex items-center gap-1.5"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 1.5h5l4 3.5v9.5h-13v-13h4Zm0 0v4.5h4.5M5.5 8.5h5M5.5 11h5" />
                </svg>
                <span>{{ __('ui.header.guide') }}</span>
            </button>

            <a href="{{ route('pengajuan.cek-status') }}" class="lf-nav-link inline-flex items-center gap-1.5 no-underline">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path stroke-linecap="round" d="m10.5 10.5 3 3" />
                </svg>
                <span>{{ __('ui.header.track_status') }}</span>
            </a>

            <span class="lf-header-sep mx-1" aria-hidden="true"></span>

            @include('partials.locale-toggle')

            @include('partials.theme-toggle')

            <a
                href="{{ route('login') }}"
                class="ml-1 inline-flex min-h-[2.125rem] items-center justify-center rounded-lg border border-[var(--border-hairline)] bg-[var(--surface-card)] px-3.5 text-[13px] font-medium text-[var(--accent-ink)] no-underline transition hover:border-[var(--border-strong)] hover:bg-[var(--accent-soft)]"
            >
                {{ __('ui.header.staff_sign_in') }}
            </a>
        </nav>
    </div>
</header>
