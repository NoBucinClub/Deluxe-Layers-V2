<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Checkout</h2>
    </x-slot>

    @php
        $summary = $quote['summary'];
        $user = Auth::user();
        $defaultAddress = old('user_address_id', optional($addresses->first())->id ?? 'new');
    @endphp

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

            <div class="dl-cart">
                {{-- ===== Form pesanan ===== --}}
                <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form" class="dl-card dl-form">
                    @csrf

                    <h3 class="dl-sub dl-gold-text">1. Jenis Pesanan</h3>
                    @foreach (\App\Models\Order::TYPE_LABELS as $value => $label)
                        <label class="dl-option">
                            <input type="radio" name="order_type" value="{{ $value }}" @checked(old('order_type', 'delivery') === $value)>
                            <span>{{ $label }}</span>
                            @if ($value === 'delivery')
                                <em>+Rp {{ number_format($deliveryFee, 0, ',', '.') }}</em>
                            @endif
                        </label>
                    @endforeach

                    <h3 class="dl-sub dl-gold-text">2. Data Penerima</h3>
                    <div class="dl-row dl-row-col">
                        <label for="recipient_name">Nama</label>
                        <input type="text" id="recipient_name" name="recipient_name" class="dl-input" maxlength="100" required value="{{ old('recipient_name', $user->name) }}">
                    </div>
                    <div class="dl-row dl-row-col">
                        <label for="recipient_phone">Nomor telepon</label>
                        <input type="text" id="recipient_phone" name="recipient_phone" class="dl-input" maxlength="20" required value="{{ old('recipient_phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                    </div>

                    <div id="address-section">
                        <h3 class="dl-sub dl-gold-text">3. Alamat Pengantaran</h3>

                        @foreach ($addresses as $address)
                            <label class="dl-option">
                                <input type="radio" name="user_address_id" value="{{ $address->id }}" @checked((string) $defaultAddress === (string) $address->id)>
                                <span>
                                    <strong>{{ $address->label }}</strong> — {{ $address->address_line }}, {{ $address->city }}
                                </span>
                            </label>
                        @endforeach

                        @if ($addresses->isNotEmpty())
                            <label class="dl-option">
                                <input type="radio" name="user_address_id" value="new" @checked((string) $defaultAddress === 'new')>
                                <span>Pakai alamat baru</span>
                            </label>
                        @else
                            <input type="hidden" name="user_address_id" value="new">
                        @endif

                        <div id="new-address">
                            <div class="dl-row dl-row-col">
                                <label for="address_line">Alamat lengkap</label>
                                <input type="text" id="address_line" name="address_line" class="dl-input" maxlength="500" value="{{ old('address_line') }}" placeholder="Jalan, nomor rumah, RT/RW">
                            </div>
                            <div class="dl-row dl-row-col">
                                <label for="city">Kota</label>
                                <input type="text" id="city" name="city" class="dl-input" maxlength="100" value="{{ old('city') }}">
                            </div>
                            <div class="dl-row dl-row-col">
                                <label for="postal_code">Kode pos (opsional)</label>
                                <input type="text" id="postal_code" name="postal_code" class="dl-input" maxlength="10" value="{{ old('postal_code') }}">
                            </div>
                            <div class="dl-row dl-row-col">
                                <label for="address_notes">Patokan lokasi (opsional)</label>
                                <input type="text" id="address_notes" name="address_notes" class="dl-input" maxlength="255" value="{{ old('address_notes') }}" placeholder="Contoh: pagar hitam depan warung">
                            </div>
                                                </div>
                    </div>

                    <h3 class="dl-sub dl-gold-text">4. Pembayaran</h3>
                    @foreach (\App\Models\Payment::METHOD_LABELS as $value => $label)
                        <label class="dl-option">
                            <input type="radio" name="payment_method" value="{{ $value }}" @checked(old('payment_method', 'cash') === $value)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach

                    <h3 class="dl-sub dl-gold-text">5. Catatan untuk restoran (opsional)</h3>
                    <input type="text" name="notes" class="dl-input" maxlength="500" value="{{ old('notes') }}" placeholder="Contoh: jangan pakai sambal">

                    <button type="submit" class="dl-btn dl-btn-block">Buat Pesanan</button>
                    <p class="dl-note">Total akhir dihitung ulang oleh server saat pesanan dibuat.</p>
                </form>

                {{-- ===== Ringkasan ===== --}}
                <aside class="dl-card dl-summary">
                    <h3 class="dl-gold-text">Ringkasan</h3>

                    @foreach ($summary['lines'] as $line)
                        <div class="dl-mini">
                            <span>{{ $line['item']->quantity }}× {{ $line['product']->name }}</span>
                            <span>Rp {{ number_format($line['line_total'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach

                    <div class="dl-promo">
                        @if ($promoCode)
                            <div class="dl-alert">Promo <strong>{{ $promoCode }}</strong> diterapkan.@if (($quote['promotion']->points_cost ?? 0) > 0) Memakai {{ $quote['promotion']->points_cost }} poin.@endif</div>
                            <form method="POST" action="{{ route('checkout.promo.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="dl-link-danger">Lepas promo</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('checkout.promo.store') }}" class="dl-inline">
                                @csrf
                                <input type="text" name="promo_code" class="dl-input" placeholder="Kode promo" maxlength="50">
                                <button type="submit" class="dl-btn-ghost dl-btn-sm">Pakai</button>
                            </form>
                        @endif
                    </div>

                    <div id="totals"
                         data-subtotal="{{ $quote['subtotal'] }}"
                         data-discount="{{ $quote['discount'] }}"
                         data-fee="{{ $deliveryFee }}"
                         data-tax="{{ $taxPercent }}">
                        <div class="dl-mini"><span>Subtotal</span><span>Rp {{ number_format($quote['subtotal'], 0, ',', '.') }}</span></div>
                        @if ($quote['discount'] > 0)
                            <div class="dl-mini"><span>Diskon</span><span>- Rp {{ number_format($quote['discount'], 0, ',', '.') }}</span></div>
                        @endif
                        <div class="dl-mini"><span>Ongkir</span><span id="fee-out">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span></div>
                        <div class="dl-mini"><span>Pajak ({{ rtrim(rtrim(number_format($taxPercent, 2, ',', '.'), '0'), ',') }}%)</span><span id="tax-out">Rp {{ number_format($quote['tax'], 0, ',', '.') }}</span></div>
                        <div class="dl-total">
                            <span>Total</span>
                            <strong class="dl-gold-text" id="total-out">Rp {{ number_format($quote['total'] + $deliveryFee, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </aside>
            </div>

        </div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('checkout-form');
            var box = document.getElementById('totals');
            var addressSection = document.getElementById('address-section');
            var newAddress = document.getElementById('new-address');

            var subtotal = Number(box.dataset.subtotal) || 0;
            var discount = Number(box.dataset.discount) || 0;
            var fee = Number(box.dataset.fee) || 0;
            var taxPercent = Number(box.dataset.tax) || 0;

            function rp(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
            function checked(name) {
                var el = form.querySelector('input[name="' + name + '"]:checked');
                return el ? el.value : null;
            }
            function hasHiddenNew() { return !!form.querySelector('input[type=hidden][name="user_address_id"]'); }

            function update() {
                var delivery = checked('order_type') === 'delivery';
                addressSection.style.display = delivery ? '' : 'none';
                newAddress.style.display = (hasHiddenNew() || checked('user_address_id') === 'new') ? '' : 'none';

                var f = delivery ? fee : 0;
                var tax = Math.round((subtotal - discount) * taxPercent / 100);
                document.getElementById('fee-out').textContent = rp(f);
                document.getElementById('tax-out').textContent = rp(tax);
                document.getElementById('total-out').textContent = rp(subtotal - discount + f + tax);
            }

            form.addEventListener('change', update);
            update();
        })();
    </script>
</x-app-layout>
