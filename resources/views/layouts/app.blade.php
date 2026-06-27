<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="description"
        content="@yield('meta_description', 'Progress through Innovation Society')"
    >

    <title>
        @yield('title', 'PI-BD')
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>
<body>
    <x-public.navbar />

    <main>
        @yield('content')
    </main>

    <x-public.footer />

    @stack('scripts')
</body>
</html>