<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Panel | Lost and Found Fasilkom')</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#0a0f16">

        @include('partials.theme-script')

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
    </head>
    <body class="flex min-h-screen flex-col bg-[var(--surface-page)] text-[var(--text-primary)] antialiased">
        <div class="panel-shell flex flex-1 flex-col md:flex-row">
            @include('partials.sidebar')

        @if (auth()->user()?->isAdmin())
            @include('partials.about-app-dialog')
        @endif

            <main class="panel-main min-w-0 flex-1 px-5 py-6 sm:px-8 sm:py-8">
                <div class="panel-mobile-bar">
                    <button
                        type="button"
                        class="lf-btn lf-btn-secondary lf-btn-sm"
                        data-sidebar-toggle-mobile
                        aria-expanded="false"
                        aria-label="{{ __('ui.nav.toggle_sidebar') }}"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" d="M2.5 4h11M2.5 8h11M2.5 12h11" />
                        </svg>
                        {{ __('ui.nav.toggle_sidebar') }}
                    </button>
                </div>
                <div class="panel-inner mx-auto w-full max-w-[1280px]">
                    @include('partials.flash')

                    @yield('content')
                </div>
            </main>
        </div>

        @include('partials.confirm-dialog')

        @include('partials.image-lightbox')
    </body>
</html>
