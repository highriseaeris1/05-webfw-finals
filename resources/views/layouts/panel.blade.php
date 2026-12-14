<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Panel | Lost and Found Fasilkom')</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#151514">

        @include('partials.theme-script')

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @stack('styles')
    </head>
    <body class="flex min-h-screen flex-col bg-[var(--surface-page)] text-[var(--text-primary)] antialiased">
        <div class="flex flex-1 flex-col md:flex-row">
            @include('partials.sidebar')

            <main class="min-w-0 flex-1 px-5 py-6 sm:px-8 sm:py-8">
                <div class="mx-auto w-full max-w-[1280px]">
                    @include('partials.flash')

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
