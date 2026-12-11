<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F1FAFA">
    @include('partials.theme-init')
    <title>{{ isset($title) ? $title . ' · Orrika' : 'Orrika · Marketplace komisi ilustrasi' }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:700,800|figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @include('partials.style')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('layouts.navigation')

    @isset($header)
        <header class="max-w-6xl mx-auto px-4 pt-8">{{ $header }}</header>
    @endisset

    <main style="min-height:55vh">
        @if (session('ok'))
            <div class="max-w-6xl mx-auto px-4 mt-4"><div class="o-flash"><x-icon name="check" /> {{ session('ok') }}</div></div>
        @endif
        {{ $slot }}
    </main>

    @include('partials.footer', ['cta' => request()->routeIs('home')])

    @auth
        <x-chat-bubble />
    @endauth
</body>
</html>
