<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Keranjang</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="dl-alert dl-alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($summary['lines']->isEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg dl-empty" style="padding:2.5rem">
                    <p style="margin-bottom:1rem">Keranjangmu masih kosong.</p>
                    <a href="{{ route('home') }}#menu" class="dl-btn">Lihat Menu</a>
                </div>
            @else
                <div class="dl-cart">
                    <div class="dl-cart-lines">
                        @foreach ($summary['lines'] as $line)
                            @php $item = $line['item']; @endphp
                            <div class="dl-line">
                                <div class="dl-line-main">
                                    <a href="{{ route('menu.show', $line['product']->slug) }}" class="dl-line-name">{{ $line['product']->name }}</a>
                                    @unless ($line['available'])
                                        <span class="dl-badge dl-badge-warn">Tidak tersedia</span>
                                    @endunless

                                    @if ($line['options']->isNotEmpty())
                                        <div class="dl-chips">
                                            @foreach ($line['options'] as $option)
                                                <span class="dl-chip">
                                                    {{ $option->group->name }}: {{ $option->name }}
                                                    @if ((float) $option->extra_price > 0)
                                                        (+Rp {{ number_format($option->extra_price, 0, ',', '.') }})
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif

                                    @if ($item->notes)
                                        <p class="dl-muted">Catatan: {{ $item->notes }}</p>
                                    @endif
                                    <p class="dl-muted">Rp {{ number_format($line['unit_price'], 0, ',', '.') }} / porsi</p>
                                </div>

                                <div class="dl-line-side">
                                    <form method="POST" action="{{ route('cart.items.update', $item) }}" class="dl-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" min="1" max="20" value="{{ $item->quantity }}" class="dl-qty" aria-label="Jumlah">
                                        <button type="submit" class="dl-btn-ghost dl-btn-sm">Ubah</button>
                                    </form>
                                    <div class="dl-price dl-gold-text">Rp {{ number_format($line['line_total'], 0, ',', '.') }}</div>
                                    <form method="POST" action="{{ route('cart.items.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dl-link-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <aside class="dl-card dl-summary">
                        <h3 class="dl-gold-text">Ringkasan</h3>
                        <div class="dl-total">
                            <span>Subtotal ({{ $summary['count'] }} porsi)</span>
                            <strong class="dl-gold-text">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</strong>
                        </div>
                        <p class="dl-note">Ongkir, pajak, dan diskon promo dihitung saat checkout.</p>
                        @unless ($summary['all_available'])
                            <p class="dl-note" style="color:#ffb4a9">Hapus menu yang tidak tersedia sebelum checkout.</p>
                        @endunless
                        @if ($summary['all_available'])
                            <a href="{{ route('checkout.create') }}" class="dl-btn dl-btn-block">Lanjut ke Checkout</a>
                        @else
                            <button type="button" class="dl-btn dl-btn-block" disabled>Checkout</button>
                        @endif
                    </aside>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
