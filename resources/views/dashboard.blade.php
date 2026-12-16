<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $icons = ['burger' => '🍔', 'camilan' => '🍟', 'minuman' => '🥤', 'dessert' => '🍰'];
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dl-welcome">
                <h3 class="dl-gold-text">Selamat datang, {{ Auth::user()->name }}!</h3>
                <p class="text-gray-600" style="margin-bottom:.8rem">Kamu berhasil masuk ke {{ config('app.name') }}.</p>
                <span class="dl-badge">{{ Auth::user()->isAdmin() ? 'Admin' : 'Pelanggan' }}</span>
                <span class="dl-badge" style="margin-left:.4rem">{{ number_format($points, 0, ',', '.') }} poin</span>
                <div style="margin-top:1rem">
                    <a href="{{ route('home') }}#menu" class="dl-btn">Pesan Sekarang</a>
                    <a href="{{ route('cart.index') }}" class="dl-btn-ghost" style="margin-left:.5rem">Keranjang</a>
                    <a href="{{ route('orders.index') }}" class="dl-btn-ghost" style="margin-left:.5rem">Riwayat Pesanan</a>
                    <a href="{{ route('promos.index') }}" class="dl-btn-ghost" style="margin-left:.5rem">Promo &amp; Poin</a>
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="dl-btn-ghost" style="margin-left:.5rem">Panel Admin</a>
                    @endif
                </div>
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Menu Unggulan</h2>
                @if ($featured->isEmpty())
                    <p class="dl-empty">Belum ada menu unggulan.</p>
                @else
                    <div class="dl-grid">
                        @foreach ($featured as $product)
                            <a href="{{ route('menu.show', $product->slug) }}" class="dl-card">
                                <div class="dl-thumb">
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    {{ $icons[$product->category->slug ?? ''] ?? '🍽️' }}
                                @endif
                            </div>
                                <div class="dl-card-body">
                                    <h3>{{ $product->name }}</h3>
                                    <p>{{ \Illuminate\Support\Str::limit($product->description, 70) }}</p>
                                    <div class="dl-price dl-gold-text">Rp {{ number_format($product->base_price, 0, ',', '.') }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
