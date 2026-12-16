<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Pesanan</h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-admin-nav />

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="dl-alert dl-alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <form method="GET" class="dl-filter px-4 sm:px-0">
                <input type="text" name="q" value="{{ request('q') }}" class="dl-input" placeholder="No. pesanan / nama / email / telepon">
                <select name="status">
                    <option value="">Semua status</option>
                    @foreach (\App\Models\Order::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="type">
                    <option value="">Semua jenis</option>
                    @foreach (\App\Models\Order::TYPE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal">
                <input type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal">
                <button type="submit" class="dl-btn dl-btn-sm">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="dl-btn-ghost dl-btn-sm">Reset</a>
            </form>

            @if ($orders->isEmpty())
                <p class="dl-empty">Tidak ada pesanan yang cocok.</p>
            @else
                <div class="dl-table-wrap">
                    <table class="dl-table">
                        <thead>
                            <tr><th>No. Pesanan</th><th>Waktu</th><th>Pelanggan</th><th>Jenis</th><th>Status</th><th>Bayar</th><th>Total</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                @php $payment = $order->payments->first(); @endphp
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->recipient_name }}</td>
                                    <td>{{ $order->typeLabel() }}</td>
                                    <td><span class="dl-status dl-status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
                                    <td>{{ $payment?->statusLabel() ?? '-' }}</td>
                                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                    <td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="dl-btn-ghost dl-btn-sm">Detail</a></td>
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
