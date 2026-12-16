<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Pesanan {{ $order->order_number }}</h2>
    </x-slot>

    @php $payment = $order->payments->first(); @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif

            <div class="dl-cart">
                <div>
                    <div class="dl-order-head">
                        <span class="dl-status dl-status-{{ $order->status }}">{{ $order->statusLabel() }}</span>
                        <span class="dl-muted">{{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->typeLabel() }}</span>
                    </div>

                    @foreach ($order->items as $item)
                        <div class="dl-line">
                            <div class="dl-line-main">
                                <span class="dl-line-name">{{ $item->quantity }}× {{ $item->product_name }}</span>
                                @if ($item->customizations->isNotEmpty())
                                    <div class="dl-chips">
                                        @foreach ($item->customizations as $c)
                                            <span class="dl-chip">
                                                {{ $c->group_name }}: {{ $c->option_name }}
                                                @if ((float) $c->extra_price > 0)(+Rp {{ number_format($c->extra_price, 0, ',', '.') }})@endif
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($item->notes)
                                    <p class="dl-muted">Catatan: {{ $item->notes }}</p>
                                @endif
                            </div>
                            <div class="dl-line-side">
                                <div class="dl-price dl-gold-text">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <aside class="dl-card dl-summary">
                    <h3 class="dl-gold-text">Rincian</h3>
                    <div class="dl-mini"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    @if ((float) $order->discount_amount > 0)
                        <div class="dl-mini"><span>Diskon{{ $order->promotion ? ' ('.$order->promotion->code.')' : '' }}</span><span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="dl-mini"><span>Ongkir</span><span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span></div>
                    <div class="dl-mini"><span>Pajak</span><span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span></div>
                    <div class="dl-total">
                        <span>Total</span>
                        <strong class="dl-gold-text">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>

                    <hr class="dl-hr">
                    <p class="dl-muted"><strong>Penerima:</strong> {{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                    @if ($order->delivery_address)
                        <p class="dl-muted"><strong>Alamat:</strong> {{ $order->delivery_address }}</p>
                    @endif
                    @if ($order->notes)
                        <p class="dl-muted"><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif

                    @if ($payment)
                        <hr class="dl-hr">
                        <p class="dl-muted"><strong>Pembayaran:</strong> {{ $payment->methodLabel() }}</p>
                        <p class="dl-muted"><strong>Status:</strong> {{ $payment->statusLabel() }}</p>
                        @if ($payment->method !== 'cash' && $payment->status === 'pending')
                            <p class="dl-note" style="text-align:left">Pembayaran menunggu konfirmasi admin. Instruksi pembayaran online belum tersedia di versi ini.</p>
                        @endif
                    @endif

                    @if ($pointsEarned)
                        <hr class="dl-hr">
                        <p class="dl-muted"><strong>Poin didapat:</strong> {{ $pointsEarned }} poin</p>
                    @elseif (! in_array($order->status, ['completed', 'cancelled'], true))
                        <p class="dl-note" style="text-align:left">Poin dikreditkan saat pesanan selesai.</p>
                    @endif

                    <a href="{{ route('orders.index') }}" class="dl-btn-ghost dl-btn-block" style="margin-top:1rem">Riwayat Pesanan</a>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
