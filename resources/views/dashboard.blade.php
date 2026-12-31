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
                <p class="text-gray-600" style="margin-bottom:.8rem">{{ Auth::user()->isAdmin() ? 'Ringkasan toko hari ini.' : 'Mau makan apa hari ini?' }}</p>
                <span class="dl-badge">{{ Auth::user()->isAdmin() ? 'Admin' : 'Pelanggan' }}</span>
                @if (Auth::user()->isAdmin())
<div style="margin-top:1rem">
<p>Pesanan baru: <strong>{{ \App\Models\Order::where('status', 'pending')->count() }}</strong> · Sedang diproses: <strong>{{ \App\Models\Order::whereIn('status', ['confirmed','preparing','ready','on_delivery'])->count() }}</strong></p>
<a href="{{ route('admin.orders') }}" class="dl-btn">Kelola Pesanan</a>
<a href="{{ route('admin.report') }}" class="dl-btn-ghost">Laporan</a>
</div>
@else
<div style="margin-top:1rem">
                    <a href="{{ route('home') }}#menu" class="dl-btn">Pesan Sekarang</a>
                    <a href="{{ route('cart.index') }}" class="dl-btn-ghost" style="margin-left:.5rem">Lihat Keranjang</a>
                </div>
@endif
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Menu Unggulan</h2>
                @if ($featured->isEmpty())
                    <p class="dl-empty">Belum ada menu unggulan.</p>
                @else
                    <div class="dl-grid">
                        @foreach ($featured as $product)
                            <a href="{{ route('menu.show', $product->slug) }}" class="dl-card">
                                <div class="dl-thumb">@if ($product->image)<img src="{{ asset($product->image) }}" alt="" style="width:100%;height:100%;object-fit:cover">@else<span class="dl-inisial">{{ mb_substr($product->name, 0, 1) }}</span>@endif</div>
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
