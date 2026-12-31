<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">{{ $order->order_number }}</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif
@php $pay = $order->payments->first(); $rp = fn($v) => 'Rp '.number_format($v,0,',','.'); @endphp
@php
$at = array_search($order->status, ['pending','confirmed','preparing','ready','on_delivery','completed']);
$delivery = $order->order_type === 'delivery';
$paid = $pay?->status === 'paid';
$steps = ['Pesanan dibuat' => true];
if ($pay?->method !== 'cash') {
    $steps['Bukti bayar dikirim'] = (bool) $pay?->proof_image || $paid;
    $steps['Pembayaran lunas'] = $paid;
}
$steps['Dikonfirmasi restoran'] = $at >= 1;
$steps['Sedang dimasak'] = $at >= 2;
$steps[$delivery ? 'Siap diantar' : 'Siap diambil'] = $at >= 3;
if ($delivery) $steps['Sedang diantar'] = $at >= 4;
$steps[$delivery ? 'Pesanan diterima' : 'Pesanan diambil'] = $at >= 5;
if ($pay?->method === 'cash') $steps['Pembayaran tunai lunas'] = $paid;
@endphp
<div class="dl-card" style="padding:1.5rem">
<h3>Lacak Pesanan</h3>
@if ($order->status === 'cancelled')<p>Pesanan dibatalkan.</p>@else
@foreach ($steps as $label => $done)<p style="opacity:{{ $done ? 1 : .4 }}">{{ $done ? '✅' : '⬜' }} {{ $label }}</p>@endforeach
@endif
@if ($order->user_id == auth()->id() && $order->status === ($delivery ? 'on_delivery' : 'ready'))
<form method="POST" action="{{ route('orders.received', $order) }}">@csrf<button class="dl-btn">{{ $delivery ? 'Pesanan sudah diterima' : 'Pesanan sudah diambil' }}</button></form>
@endif
@if ($order->user_id == auth()->id() && $order->status === 'pending' && ! $paid && ! $pay?->proof_image)
<form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">@csrf<button class="dl-link-danger">Batalkan pesanan</button></form>
@endif
<a class="dl-btn" href="{{ route('orders.receipt', $order) }}" target="_blank">Lihat Struk</a>
</div>
<div class="dl-card" style="padding:1.5rem">
<p>Status: <span style="color:{{ $order->color() }};font-weight:700">{{ \App\Models\Order::LABELS[$order->status] }}</span> · Bayar: {{ \App\Models\Order::METHODS[$pay?->method] ?? '-' }} ({{ \App\Models\Order::PAY[$pay?->status] ?? '-' }})</p>
<p>{{ $order->recipient_name }} · {{ $order->recipient_phone }}<br>{{ $order->delivery_address ?? 'Ambil sendiri' }}<br>{{ $order->notes }}</p>
<hr class="my-3">
@foreach ($order->items as $item)
<p>{{ $item->quantity }}× {{ $item->product_name }} — {{ $rp($item->subtotal) }}<br>
<small>{{ $item->customizations->pluck('option_name')->join(', ') }} {{ $item->notes }}</small></p>
@endforeach
<hr class="my-3">
<p>Subtotal {{ $rp($order->subtotal) }}<br>Diskon -{{ $rp($order->discount_amount) }}<br>Ongkir {{ $rp($order->delivery_fee) }}<br>Pajak {{ $rp($order->tax_amount) }}<br><strong>Total {{ $rp($order->total_amount) }}</strong></p>
</div>
@if (in_array($pay?->method, ['bank_transfer','qris']))
<div class="dl-card" style="padding:1.5rem">
@if ($pay->method === 'qris')
<p>Scan QRIS, bayar tepat {{ $rp($order->total_amount) }}, lalu kirim buktinya.</p>
<img src="{{ asset('images/qris.jpg') }}" alt="QRIS" style="max-width:280px">
@else
<p>Rekening: {{ \App\Models\StoreSetting::get('bank_account', 'hubungi toko') }}</p>
@endif
@if ($pay->proof_image)<a class="underline" href="{{ route('orders.proof', $order) }}" target="_blank">Lihat bukti transfer</a>@endif
@if ($pay->status === 'pending' && $order->user_id == auth()->id())
<form method="POST" action="{{ route('orders.upload', $order) }}" enctype="multipart/form-data">@csrf
<input type="file" name="proof" accept="image/*" required> <button class="dl-btn">Kirim bukti</button></form>
@endif
</div>
@endif
@if (auth()->user()->isAdmin())
<form method="POST" action="{{ route('admin.orders.update', $order) }}" class="dl-card" style="padding:1.5rem">@csrf @method('PATCH')
<select name="status" class="text-black">@foreach (['pending','confirmed','preparing','ready','on_delivery','completed','cancelled'] as $s)<option value="{{ $s }}" @selected($order->status===$s)>{{ \App\Models\Order::LABELS[$s] }}</option>@endforeach</select>
<label><input type="checkbox" name="paid" value="1"> Tandai lunas</label>
<button class="dl-btn">Simpan</button></form>
@endif
</div></div>
<script>
let last;
setInterval(async () => {
  const r = await fetch('{{ route('orders.status', $order) }}', {headers: {Accept: 'application/json'}});
  if (!r.ok) return;
  const {key} = await r.json();
  const file = document.querySelector('input[type=file]');
  if (last && last !== key && !(file && file.value)) return location.reload();
  last ??= key;
}, 10000);
</script>
</x-app-layout>
