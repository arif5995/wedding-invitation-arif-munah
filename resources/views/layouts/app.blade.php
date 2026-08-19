<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $wedding->groom_name ?? 'Wedding Invitation' }} & {{ $wedding->bride_name ?? '' }} - Undangan Pernikahan</title>
    <meta name="description" content="{{ $wedding->description ?? 'Undangan pernikahan ' . ($wedding->groom_name ?? '') . ' & ' . ($wedding->bride_name ?? '') }}">
    <meta property="og:title" content="{{ $wedding->groom_name ?? 'Wedding' }} & {{ $wedding->bride_name ?? 'Invitation' }} - Undangan Pernikahan">
    <meta property="og:description" content="{{ $wedding->description ?? 'Undangan pernikahan ' . ($wedding->groom_name ?? '') . ' & ' . ($wedding->bride_name ?? '') }}">
    <meta property="og:image" content="{{ $wedding->cover_image ?? $wedding->hero_image ?? asset('images/og-default.jpg') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="{{ config('app.name', 'Wedding Invitation') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $wedding->groom_name ?? 'Wedding' }} & {{ $wedding->bride_name ?? 'Invitation' }} - Undangan Pernikahan">
    <meta name="twitter:description" content="{{ $wedding->description ?? 'Undangan pernikahan' }}">
    <meta name="twitter:image" content="{{ $wedding->cover_image ?? $wedding->hero_image ?? asset('images/og-default.jpg') }}">

    <link rel="canonical" href="{{ request()->url() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet"></noscript>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div id="app">
        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>