<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Panel Admin</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <x-admin-nav />

            <div class="dl-stats px-4 sm:px-0">
                <div class="dl-stat"><span>Total pesanan</span><strong class="dl-gold-text">{{ $stats['orders_total'] }}</strong></div>
                <div class="dl-stat"><span>Menunggu konfirmasi</span><strong class="dl-gold-text">{{ $stats['orders_pending'] }}</strong></div>
                <div class="dl-stat"><span>Pendapatan hari ini</span><strong class="dl-gold-text">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</strong></div>
                <div class="dl-stat"><span>Jumlah menu</span><strong class="dl-gold-text">{{ $stats['products'] }}</strong></div>
                <div class="dl-stat"><span>Pelanggan</span><strong class="dl-gold-text">{{ $stats['customers'] }}</strong></div>
            </div>

            <div class="px-4 sm:px-0">
                <h2 class="dl-section-title dl-gold-text">Pesanan Terbaru</h2>
                @if ($recent->isEmpty())
                    <p class="dl-empty">Belum ada pesanan.</p>
                @else
                    <div class="dl-table-wrap">
                        <table class="dl-table">
                            <thead>
                                <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Jenis</th><th>Status</th><th>Total</th><th>Waktu</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($recent as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->user->name ?? '-' }}</td>
                                        <td>{{ $order->typeLabel() }}</td>
                                        <td><span class="dl-status dl-status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                <p class="dl-note" style="text-align:left;margin-top:1rem">Kelola status pesanan di menu Pesanan, lihat rekap lengkap di Rekap, dan unggah foto asli menu di Foto Menu.</p>
            </div>

        </div>
    </div>
</x-app-layout>
