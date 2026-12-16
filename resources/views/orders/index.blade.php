<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Riwayat Pesanan</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="dl-alert dl-alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <div class="dl-stats px-4 sm:px-0">
                <div class="dl-stat"><span>Total pesanan</span><strong class="dl-gold-text">{{ $stats['count'] }}</strong></div>
                <div class="dl-stat"><span>Pesanan selesai</span><strong class="dl-gold-text">{{ $stats['completed'] }}</strong></div>
                <div class="dl-stat"><span>Total belanja</span><strong class="dl-gold-text">Rp {{ number_format($stats['spent'], 0, ',', '.') }}</strong></div>
                <div class="dl-stat"><span>Saldo poin</span><strong class="dl-gold-text">{{ number_format($points, 0, ',', '.') }}</strong></div>
            </div>

            <form method="GET" class="dl-filter px-4 sm:px-0">
                <input type="text" name="q" value="{{ request('q') }}" class="dl-input" placeholder="Cari no. pesanan">
                <select name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal">
                <input type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal">
                <button type="submit" class="dl-btn dl-btn-sm">Filter</button>
                <a href="{{ route('orders.index') }}" class="dl-btn-ghost dl-btn-sm">Reset</a>
            </form>

            @if ($orders->isEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg dl-empty" style="padding:2.5rem">
                    <p style="margin-bottom:1rem">Tidak ada pesanan yang cocok.</p>
                    <a href="{{ route('home') }}#menu" class="dl-btn">Lihat Menu</a>
                </div>
            @else
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr><th>No. Pesanan</th><th>Tanggal</th><th>Jenis</th><th>Item</th><th>Status</th><th>Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->typeLabel() }}</td>
                                    <td>{{ $order->items_count }}</td>
                                    <td><span class="dl-status dl-status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td><a href="{{ route('orders.show', $order->order_number) }}" class="dl-btn-ghost dl-btn-sm">Detail</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div>{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
