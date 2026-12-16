<x-public-layout>
    @php
        $icons = ['burger' => '🍔', 'camilan' => '🍟', 'minuman' => '🥤', 'dessert' => '🍰'];
    @endphp

    <section class="dl-hero">
        <div class="dl-kicker">Premium Restaurant Ordering</div>
        <h1>Rasakan Setiap Lapisan <span class="dl-gold-text">Kelezatan</span></h1>
        <p>Burger premium, camilan renyah, dan minuman segar. Pilih menu favoritmu dan sesuaikan sesuai selera.</p>
        <div class="dl-actions">
            <a href="#menu" class="dl-btn">Lihat Menu</a>
            @guest
                <a href="{{ route('register') }}" class="dl-btn-ghost">Daftar Sekarang</a>
            @endguest
        </div>
    </section>

    <section id="menu">
        @forelse ($categories as $category)
            <div class="dl-section">
                <h2 class="dl-section-title dl-gold-text">{{ $category->name }}</h2>
                <div class="dl-grid">
                    @foreach ($category->products as $product)
                        <a href="{{ route('menu.show', $product->slug) }}" class="dl-card">
                            <div class="dl-thumb">
                                @if ($product->imageUrl())
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
                                @else
                                    {{ $icons[$category->slug] ?? '🍽️' }}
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
            </div>
        @empty
            <p class="dl-empty">Menu belum tersedia.</p>
        @endforelse
    </section>
</x-public-layout>
