<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Checkout</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('checkout.store') }}" class="dl-card space-y-3" style="padding:1.5rem">
@csrf
<label class="block">Cara ambil
<select name="order_type" class="block w-full text-black"><option value="delivery">Diantar</option><option value="pickup" @selected(old('order_type')=='pickup')>Ambil sendiri</option></select></label>
<label class="block">Nama penerima<input name="recipient_name" required value="{{ old('recipient_name', auth()->user()->name) }}" class="block w-full text-black"></label>
<label class="block">No. HP<input name="recipient_phone" required value="{{ old('recipient_phone', auth()->user()->phone) }}" class="block w-full text-black"></label>
<label class="block">Alamat (wajib jika diantar)<textarea name="delivery_address" class="block w-full text-black">{{ old('delivery_address') }}</textarea></label>
<input type="hidden" name="lat" id="lat" value="{{ old('lat') }}"><input type="hidden" name="lng" id="lng" value="{{ old('lng') }}">
<p>Klik peta untuk menandai lokasi antar (maks. 8 km).</p>
<div id="map" style="height:300px"></div>
<p id="ongkir">Ongkir: tandai lokasi dulu.</p>
<label class="block">Kode promo (opsional)<input name="promo_code" value="{{ old('promo_code') }}" class="block w-full text-black"></label>
<label class="block">Catatan<input name="notes" value="{{ old('notes') }}" class="block w-full text-black"></label>
<label class="block">Pembayaran
<select name="method" class="block w-full text-black"><option value="cash">Tunai / COD</option><option value="bank_transfer" @selected(old('method')=='bank_transfer')>Transfer bank</option><option value="qris" @selected(old('method')=='qris')>QRIS</option></select></label>
<p>Subtotal: Rp {{ number_format($summary['subtotal'],0,',','.') }}<br>Pajak: {{ $tax }}%</p>
<button class="dl-btn dl-btn-block">Buat Pesanan</button>
</form>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const store = [{{ \App\Services\DeliveryFee::LAT }}, {{ \App\Services\DeliveryFee::LNG }}];
const map = L.map('map').setView(store, 13), out = document.getElementById('ongkir');
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {attribution: '&copy; OpenStreetMap'}).addTo(map);
L.circleMarker(store).addTo(map).bindTooltip('Restoran');
let pin;
map.on('click', async ({latlng}) => {
  pin ? pin.setLatLng(latlng) : pin = L.marker(latlng).addTo(map);
  document.getElementById('lat').value = latlng.lat;
  document.getElementById('lng').value = latlng.lng;
  out.textContent = 'Menghitung...';
  const r = await fetch('{{ route('ongkir') }}', {method: 'POST', headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'}, body: JSON.stringify(latlng)});
  const d = await r.json();
  out.textContent = r.ok ? `Jarak ${d.km} km, ongkir Rp ${d.fee.toLocaleString('id-ID')}` : d.message;
});
</script>
</div></div>
</x-app-layout>
