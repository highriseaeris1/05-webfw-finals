<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Lost and Found Fasilkom')</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#0a0f16">

        @include('partials.theme-script')

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-[var(--surface-page)] text-[var(--text-primary)] antialiased">
        @if (! request()->is('login'))
            <div class="fixed right-4 top-4 z-50 flex items-center gap-1">
                @include('partials.locale-toggle')

                @include('partials.theme-toggle')
            </div>
        @endif

        @yield('content')

        @include('partials.footer')
    </body>
</html>
