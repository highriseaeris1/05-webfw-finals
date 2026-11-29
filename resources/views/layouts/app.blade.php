<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Lost and Found Fasilkom')</title>

        @include('partials.theme-script')

        @fonts

        @vite(['resources/css/app.css'])
    </head>
    <body class="min-h-screen bg-[#F4F6FA] text-[#1B2430] antialiased">
        <div class="fixed right-4 top-4 z-50">
            @include('partials.theme-toggle')
        </div>

        @yield('content')
    </body>
</html>
