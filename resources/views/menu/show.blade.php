<x-public-layout :title="$product->name">
    @php
        $icons = ['burger' => '🍔', 'camilan' => '🍟', 'minuman' => '🥤', 'dessert' => '🍰'];
    @endphp

    <div class="dl-section">
        <a href="{{ route('home') }}#menu" class="dl-back">&larr; Kembali ke menu</a>

        <div class="dl-detail">
            <div class="dl-detail-info">
                <div class="dl-detail-thumb">
                    @if ($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                    @else
                        {{ $icons[$product->category->slug ?? ''] ?? '🍽️' }}
                    @endif
                </div>
                <span class="dl-badge">{{ $product->category->name }}</span>
                <h1 class="dl-detail-title dl-gold-text">{{ $product->name }}</h1>
                <p class="dl-muted">{{ $product->description }}</p>
                <div class="dl-price dl-gold-text" style="font-size:1.6rem">Rp {{ number_format($product->base_price, 0, ',', '.') }}</div>
            </div>

            <form method="POST" action="{{ route('cart.items.store') }}" id="order-form"
                  class="dl-card dl-form" data-base="{{ $product->base_price }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                @if ($errors->any())
                    <div class="dl-alert dl-alert-error">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @foreach ($product->customizationGroups as $group)
                    @php $old = old('options.'.$group->id); @endphp
                    <fieldset class="dl-group">
                        <legend>
                            {{ $group->name }}
                            <small>
                                {{ $group->is_required ? 'Wajib' : 'Opsional' }}
                                @if ($group->selection_type === 'multiple' && $group->max_select)
                                    · maks. {{ $group->max_select }}
                                @endif
                            </small>
                        </legend>

                        @foreach ($group->options as $option)
                            <label class="dl-option">
                                @if ($group->selection_type === 'single')
                                    <input type="radio" name="options[{{ $group->id }}]" value="{{ $option->id }}"
                                           data-price="{{ $option->extra_price }}"
                                           @checked($old !== null ? (int) $old === $option->id : $option->is_default)
                                           @required($group->is_required)>
                                @else
                                    <input type="checkbox" name="options[{{ $group->id }}][]" value="{{ $option->id }}"
                                           data-price="{{ $option->extra_price }}"
                                           @checked(in_array($option->id, (array) $old))>
                                @endif
                                <span>{{ $option->name }}</span>
                                @if ((float) $option->extra_price > 0)
                                    <em>+Rp {{ number_format($option->extra_price, 0, ',', '.') }}</em>
                                @endif
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach

                <div class="dl-row">
                    <label for="quantity">Jumlah</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="20"
                           value="{{ old('quantity', 1) }}" class="dl-qty">
                </div>

                <div class="dl-row dl-row-col">
                    <label for="notes">Catatan (opsional)</label>
                    <input type="text" id="notes" name="notes" maxlength="255"
                           value="{{ old('notes') }}" placeholder="Contoh: tanpa bawang" class="dl-input">
                </div>

                <div class="dl-total">
                    <span>Perkiraan total</span>
                    <strong class="dl-gold-text" id="estimate">Rp 0</strong>
                </div>

                @auth
                    <button type="submit" class="dl-btn dl-btn-block">Tambah ke Keranjang</button>
                @else
                    <a href="{{ route('login') }}" class="dl-btn dl-btn-block">Masuk untuk memesan</a>
                @endauth
                <p class="dl-note">Harga final dihitung ulang oleh server saat pesanan diproses.</p>
            </form>
        </div>
    </div>

    <script>
        (function () {
            var form = document.getElementById('order-form');
            var out = document.getElementById('estimate');
            var qty = document.getElementById('quantity');
            var base = Number(form.dataset.base) || 0;

            function update() {
                var extra = 0;
                form.querySelectorAll('input[data-price]:checked').forEach(function (el) {
                    extra += Number(el.dataset.price) || 0;
                });
                var q = Math.max(1, Math.min(20, Number(qty.value) || 1));
                out.textContent = 'Rp ' + ((base + extra) * q).toLocaleString('id-ID');
            }

            form.addEventListener('change', update);
            form.addEventListener('input', update);
            update();
        })();
    </script>
</x-public-layout>
