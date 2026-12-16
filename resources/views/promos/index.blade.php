<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Promo &amp; Poin</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dl-welcome">
                <h3 class="dl-gold-text">Poinmu: {{ number_format($points, 0, ',', '.') }}</h3>
                <p class="text-gray-600">
                    Setiap pesanan yang selesai memberi {{ $bonus }} poin, ditambah 1 poin untuk setiap
                    Rp {{ number_format($step, 0, ',', '.') }} harga makanan (setelah diskon, tanpa ongkir dan pajak).
                    Promo berbayar poin akan mengurangi saldo saat dipakai.
                </p>
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Kode Promo</h2>

                @if ($promos->isEmpty())
                    <p class="dl-empty">Belum ada promo aktif.</p>
                @else
                    <div class="dl-grid">
                        @foreach ($promos as $promo)
                            @php
                                $locked = $points < $promo->points_cost;
                                $mine = $usedByMe[$promo->id] ?? 0;
                                $exhausted = ($promo->usage_limit_per_user !== null && $mine >= $promo->usage_limit_per_user)
                                    || ($promo->usage_limit !== null && ($usedByAll[$promo->id] ?? 0) >= $promo->usage_limit);
                                $benefit = $promo->discount_type === 'percentage'
                                    ? rtrim(rtrim(number_format((float) $promo->discount_value, 2, ',', '.'), '0'), ',').'%'
                                    : 'Rp '.number_format($promo->discount_value, 0, ',', '.');
                            @endphp
                            <div class="dl-card dl-promo-card @if ($locked || $exhausted) dl-locked @endif">
                                <div class="dl-card-body">
                                    <span class="dl-badge">{{ $promo->points_cost > 0 ? $promo->points_cost.' poin' : 'Gratis' }}</span>
                                    <h3 style="margin-top:.6rem">{{ $promo->name }} <span class="dl-gold-text">({{ $benefit }})</span></h3>
                                    <p>{{ $promo->description }}</p>

                                    @if ($exhausted)
                                        <div class="dl-code dl-code-off">Tidak tersedia lagi</div>
                                    @elseif ($locked)
                                        <div class="dl-code dl-code-off">Kurang {{ $promo->points_cost - $points }} poin lagi</div>
                                    @else
                                        <div class="dl-code">{{ $promo->code }}</div>
                                        <form method="POST" action="{{ route('checkout.promo.store') }}">
                                            @csrf
                                            <input type="hidden" name="promo_code" value="{{ $promo->code }}">
                                            <button type="submit" class="dl-btn dl-btn-block dl-btn-sm">Pakai di checkout</button>
                                        </form>
                                    @endif

                                    @if ($promo->ends_at)
                                        <p class="dl-note" style="text-align:left">Berlaku sampai {{ $promo->ends_at->format('d/m/Y') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Riwayat Poin</h2>
                @if ($history->isEmpty())
                    <p class="dl-empty">Belum ada riwayat poin. Selesaikan pesanan pertamamu!</p>
                @else
                    <div class="dl-table-wrap">
                        <table class="dl-table">
                            <thead><tr><th>Waktu</th><th>Keterangan</th><th>Poin</th></tr></thead>
                            <tbody>
                                @foreach ($history as $row)
                                    <tr>
                                        <td>{{ $row->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $row->description }}</td>
                                        <td><strong class="{{ $row->points >= 0 ? 'dl-plus' : 'dl-minus' }}">{{ $row->points >= 0 ? '+' : '' }}{{ $row->points }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
