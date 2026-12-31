<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Struk {{ $order->order_number }}</title>
<style>body{font:13px monospace;max-width:300px;margin:20px auto}hr{border:0;border-top:1px dashed #000}p{margin:4px 0}@media print{button{display:none}}</style></head>
<body>
@php $pay = $order->payments->first(); $rp = fn($v) => 'Rp '.number_format($v,0,',','.'); @endphp
<h3 style="text-align:center">{{ \App\Models\StoreSetting::get('store_name', 'Deluxe') }}</h3>
<p>No: {{ $order->order_number }}<br>Tgl: {{ $order->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB<br>Nama: {{ $order->recipient_name }}</p><hr>
@foreach ($order->items as $item)
<p>{{ $item->quantity }}x {{ $item->product_name }} — {{ $rp($item->subtotal) }}<br><small>{{ $item->customizations->pluck('option_name')->join(', ') }}</small></p>
@endforeach
<hr><p>Subtotal: {{ $rp($order->subtotal) }}<br>Diskon: -{{ $rp($order->discount_amount) }}<br>Ongkir: {{ $rp($order->delivery_fee) }}<br>Pajak: {{ $rp($order->tax_amount) }}<br><b>TOTAL: {{ $rp($order->total_amount) }}</b></p><hr>
<p>Metode: {{ \App\Models\Order::METHODS[$pay?->method] ?? '-' }}<br><b>{{ $order->status === 'cancelled' ? 'DIBATALKAN' : ($pay?->status === 'paid' ? 'LUNAS' : 'BELUM LUNAS') }}</b></p>
<button onclick="window.print()">Cetak / Simpan PDF</button>
</body></html>
