<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Laporan Penjualan</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@foreach (['Pemasukan hari ini' => 'Rp '.number_format($today,0,',','.'), 'Total pemasukan' => 'Rp '.number_format($total,0,',','.'), 'Jumlah pesanan' => $orders, 'Menunggu konfirmasi' => $waiting] as $label => $value)
<div class="dl-card flex justify-between" style="padding:1rem"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
@endforeach
<div class="dl-card" style="padding:1rem"><h3>Menu terlaris</h3>
@forelse ($top as $t)<p>{{ $loop->iteration }}. {{ $t->product_name }} — {{ $t->qty }} porsi</p>@empty<p>Belum ada data.</p>@endforelse
</div>
</div></div>
</x-app-layout>
