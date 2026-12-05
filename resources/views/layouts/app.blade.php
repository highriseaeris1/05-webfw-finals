<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Lost and Found Fasilkom')</title>

        <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('icon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#1F3A5F">

        @include('partials.theme-script')

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-[#F4F6FA] text-[#1B2430] antialiased">
        <div class="fixed right-4 top-4 z-50">
            @include('partials.theme-toggle')
        </div>

        @yield('content')

        @include('partials.footer')
    </body>
</html>
