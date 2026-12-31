<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">{{ $admin ? 'Kelola Pesanan' : 'Pesanan Saya' }}</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif
@forelse ($orders as $order)
<a href="{{ route('orders.show', $order) }}" class="dl-card block" style="padding:1rem">
<strong>{{ $order->order_number }}</strong> · <span style="color:{{ $order->color() }};font-weight:700">{{ \App\Models\Order::LABELS[$order->status] }}</span> · Rp {{ number_format($order->total_amount,0,',','.') }}
<br><small>{{ $order->recipient_name }}, {{ $order->created_at->format('d/m/Y H:i') }}</small></a>
@empty
<p>Belum ada pesanan.</p>
@endforelse
{{ $orders->links() }}
</div></div>
</x-app-layout>
