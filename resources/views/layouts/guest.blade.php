<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F1FAFA">
    @include('partials.theme-init')
    <title>Orrika · Masuk atau daftar</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bricolage-grotesque:700,800|figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @include('partials.style')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="o-deco" aria-hidden="true">
        <i class="d1"></i><i class="d2"></i><i class="d3"></i><i class="d4"></i><i class="d5"></i>
        <b class="s1">✦</b><b class="s2">✦</b>
    </div>
    <div style="position:fixed;top:14px;right:14px;z-index:5">@include('partials.theme-toggle')</div>
    <div class="min-h-screen flex flex-col items-center justify-center px-4 py-10" style="position:relative;z-index:1">
        <a href="{{ route('home') }}" class="o-logo" style="font-size:2.2rem" aria-label="Orrika">orrika<i></i></a>
        <p class="text-sm font-semibold mt-3 mb-6">Marketplace komisi ilustrasi</p>

        <div class="o-card w-full sm:max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
