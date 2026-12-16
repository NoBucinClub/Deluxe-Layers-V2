<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Pesanan {{ $order->order_number }}</h2>
    </x-slot>

    @php $payment = $order->payments->first(); @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-admin-nav />

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="dl-alert dl-alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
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
                                            <span class="dl-chip">{{ $c->group_name }}: {{ $c->option_name }}@if ((float) $c->extra_price > 0) (+Rp {{ number_format($c->extra_price, 0, ',', '.') }})@endif</span>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($item->notes)<p class="dl-muted">Catatan: {{ $item->notes }}</p>@endif
                            </div>
                            <div class="dl-line-side"><div class="dl-price dl-gold-text">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div></div>
                        </div>
                    @endforeach

                    <div class="dl-card dl-form" style="margin-top:1rem">
                        <h3 class="dl-sub dl-gold-text">Pelanggan &amp; Pengiriman</h3>
                        <p class="dl-muted"><strong>Akun:</strong> {{ $order->user->name ?? '-' }} ({{ $order->user->email ?? '-' }})</p>
                        <p class="dl-muted"><strong>Penerima:</strong> {{ $order->recipient_name }} · {{ $order->recipient_phone }}</p>
                        @if ($order->delivery_address)
                            <p class="dl-muted"><strong>Alamat:</strong> {{ $order->delivery_address }}</p>
                        @endif
                        @if ($order->notes)<p class="dl-muted"><strong>Catatan:</strong> {{ $order->notes }}</p>@endif
                        @if ($order->cancel_reason)<p class="dl-muted"><strong>Alasan batal:</strong> {{ $order->cancel_reason }}</p>@endif
                    </div>
                </div>

                <aside>
                    <div class="dl-card dl-summary">
                        <h3 class="dl-gold-text">Rincian</h3>
                        <div class="dl-mini"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                        @if ((float) $order->discount_amount > 0)
                            <div class="dl-mini"><span>Diskon{{ $order->promotion ? ' ('.$order->promotion->code.')' : '' }}</span><span>- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span></div>
                        @endif
                        <div class="dl-mini"><span>Ongkir</span><span>Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span></div>
                        <div class="dl-mini"><span>Pajak</span><span>Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span></div>
                        <div class="dl-total"><span>Total</span><strong class="dl-gold-text">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></div>
                        @if ($pointsEarned)
                            <p class="dl-muted" style="margin-top:.8rem">Poin diberikan ke pelanggan: {{ $pointsEarned }}</p>
                        @endif
                    </div>

                    <div class="dl-card dl-summary" style="margin-top:1rem">
                        <h3 class="dl-gold-text">Status Pesanan</h3>
                        @if (empty($allowed))
                            <p class="dl-muted">Status ini sudah final dan tidak bisa diubah.</p>
                        @else
                            <form method="POST" action="{{ route('admin.orders.status', $order->order_number) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="dl-input" aria-label="Status baru">
                                    @foreach ($allowed as $next)
                                        <option value="{{ $next }}">{{ \App\Models\Order::STATUS_LABELS[$next] }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="cancel_reason" class="dl-input" style="margin-top:.6rem" maxlength="255" placeholder="Alasan (diisi kalau dibatalkan)">
                                <button type="submit" class="dl-btn dl-btn-block">Perbarui Status</button>
                            </form>
                            <p class="dl-note" style="text-align:left">Poin pelanggan dikreditkan saat status diubah ke Selesai. Pembatalan mengembalikan poin yang dipakai untuk promo.</p>
                        @endif
                    </div>

                    <div class="dl-card dl-summary" style="margin-top:1rem">
                        <h3 class="dl-gold-text">Pembayaran</h3>
                        @if ($payment)
                            <p class="dl-muted">{{ $payment->methodLabel() }}</p>
                            <p class="dl-muted"><strong>Status:</strong> {{ $payment->statusLabel() }}@if ($payment->paid_at) · {{ $payment->paid_at->format('d/m/Y H:i') }}@endif</p>
                            @if ($payment->status === 'pending' && $order->status !== 'cancelled')
                                <form method="POST" action="{{ route('admin.orders.paid', $order->order_number) }}">
                                    @csrf
                                    <button type="submit" class="dl-btn dl-btn-block">Tandai Lunas</button>
                                </form>
                            @endif
                            @if ($payment->status === 'paid' && $order->status === 'cancelled')
                                <p class="dl-note" style="text-align:left;color:#ffb4a9">Pesanan dibatalkan setelah dibayar. Pengembalian dana dilakukan manual.</p>
                            @endif
                        @else
                            <p class="dl-muted">Belum ada data pembayaran.</p>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
