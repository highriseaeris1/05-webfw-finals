{{-- Templat terpusat halaman galat agar seragam dengan layar login dan ubah kata sandi. --}}
<header class="lf-header">
    <div class="lf-header-inner">
        <a href="{{ $brandUrl }}" class="lf-header__brand">
            <img
                src="{{ asset('icon.png') }}"
                alt="Logo Lost and Found Fasilkom"
                width="44"
                height="44"
                class="lf-header__app-icon"
            >
            <span class="lf-header__brand-text">
                <strong class="lf-header__brand-name">Lost and Found Fasilkom</strong>
                <span class="lf-header__brand-sub">{{ __('ui.header.tagline') }}</span>
            </span>
        </a>

        <div class="lf-header__switchers" aria-label="{{ __('ui.header.nav') }}">
            @include('partials.locale-toggle')

            @include('partials.theme-toggle')
        </div>

        @if (! empty($actionUrl) && ! empty($actionLabel))
            <span class="lf-header-sep" aria-hidden="true"></span>

            <nav class="lf-header__nav" aria-label="{{ __('ui.header.nav') }}">
                <a href="{{ $actionUrl }}" class="lf-nav-link lf-nav-link--soft inline-flex items-center gap-1.5 no-underline">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6.5 3.5 2 8l4.5 4.5M2.5 8H14" />
                    </svg>
                    <span>{{ $actionLabel }}</span>
                </a>
            </nav>
        @endif
    </div>
</header>

<main class="lf-auth-page">
    <div class="lf-auth-shell lf-auth-card">
        <div class="lf-auth-hero">
            <img
                src="{{ asset('icon.png') }}"
                alt="Logo Lost and Found Fasilkom"
                width="72"
                height="72"
                class="lf-auth-logo"
            >
            <p class="lf-auth-hero-text">
                {{ $subtitle }}
            </p>
        </div>

        <div class="lf-auth-body">
            <p class="text-xs font-medium tabular-nums text-[var(--status-danger-text)]">
                {{ __('ui.errors.shared.error_label', ['code' => $code]) }}
            </p>
            <h1 class="mt-2 text-lg font-semibold leading-snug text-[var(--text-primary)]">{{ $heading }}</h1>
            <p class="mt-2 text-sm leading-relaxed text-[var(--text-secondary)]">
                {{ $body }}
            </p>

            @if (! empty($actionUrl) && ! empty($actionLabel))
                <a href="{{ $actionUrl }}" class="lf-btn mt-5 min-h-11 w-full">
                    {{ $actionLabel }}
                </a>
            @endif
        </div>

        <div class="lf-auth-foot">
            <p class="lf-auth-foot-text">&copy; {{ date('Y') }} {{ __('ui.footer.university') }}</p>
        </div>
    </div>
</main>
