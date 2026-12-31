<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">Pengaturan</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif

<form method="POST" action="{{ route('admin.settings.store') }}" class="dl-card space-y-3" style="padding:1.5rem">@csrf
<h3>Toko</h3>
<label class="block">Nama toko<input name="store_name" value="{{ $settings['store_name'] ?? '' }}" required class="block w-full text-black"></label>
<label class="block">Rekening<input name="bank_account" value="{{ $settings['bank_account'] ?? '' }}" class="block w-full text-black"></label>
<label class="block">Pajak (%)<input type="number" step="0.1" name="tax_percent" value="{{ $settings['tax_percent'] ?? 11 }}" class="block w-full text-black"></label>
<label class="block">Alamat<input name="address" value="{{ $settings['address'] ?? '' }}" class="block w-full text-black"></label>
<label class="block">Nomor WhatsApp (awali 0)<input name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="block w-full text-black"></label>
<label class="block">Jam buka<input type="time" name="opening_time" value="{{ $settings['opening_time'] ?? '10:00' }}" required class="block text-black"></label>
<label class="block">Jam tutup<input type="time" name="closing_time" value="{{ $settings['closing_time'] ?? '22:00' }}" required class="block text-black"></label>
<label class="block"><input type="checkbox" name="is_raining" value="1" @checked(($settings['is_raining'] ?? '0') === '1')> Sedang hujan (ongkir +Rp 3.000)</label>
<button class="dl-btn">Simpan</button>
</form>

<div class="dl-card space-y-3" style="padding:1.5rem"><h3>Kategori</h3>
@foreach ($categories as $c)
<div class="flex flex-wrap gap-2 items-center">
<form method="POST" action="{{ route('admin.settings.category', $c) }}" class="flex gap-2 items-center">@csrf @method('PUT')
<input name="name" value="{{ $c->name }}" required class="text-black"><label><input type="checkbox" name="is_active" value="1" @checked($c->is_active)> Aktif</label><button class="dl-btn-ghost dl-btn-sm">Simpan</button></form>
<form method="POST" action="{{ route('admin.settings.category.delete', $c) }}">@csrf @method('DELETE')<button class="dl-link-danger">Hapus ({{ $c->products_count }} produk)</button></form>
</div>
@endforeach
</div>

<div class="dl-card space-y-3" style="padding:1.5rem"><h3>Opsi kustomisasi</h3>
@foreach ($groups as $g)
<strong class="block">{{ $g->name }}</strong>
@foreach ($g->options as $o)
<form method="POST" action="{{ route('admin.settings.option.update', $o) }}" class="flex flex-wrap gap-2 items-center">@csrf @method('PUT')
<input name="name" value="{{ $o->name }}" required class="text-black"><input type="number" name="extra_price" value="{{ (int) $o->extra_price }}" class="text-black w-28"><label><input type="checkbox" name="is_available" value="1" @checked($o->is_available)> Tersedia</label><button class="dl-btn-ghost dl-btn-sm">Simpan</button></form>
@endforeach
<form method="POST" action="{{ route('admin.settings.option') }}" class="flex flex-wrap gap-2">@csrf<input type="hidden" name="customization_group_id" value="{{ $g->id }}">
<input name="name" placeholder="Opsi baru" required class="text-black"><input type="number" name="extra_price" value="0" class="text-black w-28"><button class="dl-btn dl-btn-sm">+ Tambah</button></form>
@endforeach
<hr><form method="POST" action="{{ route('admin.settings.group') }}" class="flex flex-wrap gap-2 items-center">@csrf
<input name="name" placeholder="Grup baru" required class="text-black"><select name="selection_type" class="text-black"><option value="single">Pilih satu</option><option value="multiple">Boleh banyak</option></select><label><input type="checkbox" name="is_required" value="1"> Wajib</label><button class="dl-btn dl-btn-sm">+ Grup</button></form>
</div>
</div></div>
</x-app-layout>
