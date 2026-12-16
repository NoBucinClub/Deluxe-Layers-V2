@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dl-landing">
    @php
        $cartCount = auth()->check() ? app(\App\Services\CartService::class)->count(auth()->user()) : 0;
    @endphp

    <header class="dl-topbar">
        <div class="dl-container">
            <a href="{{ route('home') }}" class="dl-brand dl-gold-text">
                <x-application-logo />
                {{ config('app.name') }}
            </a>
            <nav class="dl-links">
                <a href="{{ route('home') }}#menu">Menu</a>
                @auth
                    <a href="{{ route('cart.index') }}">Keranjang @if ($cartCount > 0)<span class="dl-badge">{{ $cartCount }}</span>@endif</a>
                    <a href="{{ route('promos.index') }}">Promo</a>
                    <a href="{{ route('orders.index') }}">Pesanan</a>
                    <a href="{{ route('dashboard') }}" class="dl-btn" style="padding:.45rem 1.1rem">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="dl-btn" style="padding:.45rem 1.1rem">Daftar</a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <main class="dl-container">
        {{ $slot }}
    </main>

    <footer class="dl-footer">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved. &middot; <a href="{{ route('admin.login') }}" class="dl-footer-link">Admin</a></footer>
</body>
</html>
