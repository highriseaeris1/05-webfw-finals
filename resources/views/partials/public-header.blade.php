{{--
    Header publik: urutan dari kiri ke kanan adalah brand, kontrol bahasa
    dan tema, pemisah, lalu Panduan, Cek Status, dan Masuk Staf. Kontrol
    bahasa dan tema selalu di kiri Panduan agar posisinya konsisten di
    semua lebar layar. Struktur dirancang untuk ponsel: brand dan kontrol
    tetap satu baris, tombol panduan dan cek status ikut nav kedua di
    bawahnya pada layar sempit.
--}}
<header class="lf-header">
    <div class="lf-header-inner">
        <a href="{{ route('beranda') }}" class="lf-header__brand">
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

        <span class="lf-header-sep" aria-hidden="true"></span>

        <nav class="lf-header__nav" aria-label="{{ __('ui.header.nav') }}">
            <button
                type="button"
                data-dialog-open="visitor-guide-dialog"
                class="lf-nav-link lf-nav-link--soft inline-flex items-center gap-1.5"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 1.5h5l4 3.5v9.5h-13v-13h4Zm0 0v4.5h4.5M5.5 8.5h5M5.5 11h5" />
                </svg>
                <span>{{ __('ui.header.guide') }}</span>
            </button>

            <a href="{{ route('pengajuan.cek-status') }}" class="lf-nav-link lf-nav-link--soft inline-flex items-center gap-1.5 no-underline">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="7" cy="7" r="4.5" />
                    <path stroke-linecap="round" d="m10.5 10.5 3 3" />
                </svg>
                <span>{{ __('ui.header.track_status') }}</span>
            </a>

            <a href="{{ route('login') }}" class="lf-nav-link lf-nav-link--primary no-underline">
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <circle cx="8" cy="6" r="2.75" />
                    <path stroke-linecap="round" d="M3 14c0-2.2 2.2-3.5 5-3.5s5 1.3 5 3.5" />
                </svg>
                {{ __('ui.header.staff_sign_in') }}
            </a>
        </nav>
    </div>
</header>
