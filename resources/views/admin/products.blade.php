<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Kelola Produk</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif
<a class="dl-btn" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
@foreach ($products as $p)
<div class="dl-card flex justify-between items-center" style="padding:1rem">
<div><strong>{{ $p->name }}</strong><br><small>{{ $p->category->name }} · Rp {{ number_format($p->base_price,0,',','.') }} · {{ $p->is_available ? 'Tersedia' : 'Habis' }}</small></div>
<div class="flex gap-3"><a href="{{ route('admin.products.edit', $p) }}">Ubah</a>
<form method="POST" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini? Produk di keranjang pelanggan ikut terhapus.')">@csrf @method('DELETE')<button class="dl-link-danger">Hapus</button></form></div>
</div>
@endforeach
{{ $products->links() }}
</div></div>
</x-app-layout>
