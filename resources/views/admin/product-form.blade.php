<x-app-layout>
<x-slot name="header"><h2 class="font-semibold text-xl">{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h2></x-slot>
<div class="py-10"><div class="max-w-3xl mx-auto px-4 space-y-4">
@if (session('status'))<div class="dl-alert">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="dl-alert dl-alert-error">{{ $errors->first() }}</div>@endif
<form method="POST" enctype="multipart/form-data" class="dl-card space-y-3" style="padding:1.5rem" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
@csrf @if ($product->exists) @method('PUT') @endif
<label class="block">Nama<input name="name" required value="{{ old('name', $product->name) }}" class="block w-full text-black"></label>
<label class="block">Kategori<select name="category_id" class="block w-full text-black"><option value="">— pilih —</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id)==$c->id)>{{ $c->name }}</option>@endforeach</select></label>
<label class="block">Atau kategori baru<input name="new_category" value="{{ old('new_category') }}" class="block w-full text-black"></label>
<label class="block">Harga<input type="number" name="base_price" required min="0" value="{{ old('base_price', (int) $product->base_price) }}" class="block w-full text-black"></label>
<label class="block">Deskripsi<textarea name="description" class="block w-full text-black">{{ old('description', $product->description) }}</textarea></label>
<label class="block">Foto (maks. 2 MB)<input type="file" name="photo" accept="image/*" class="block"></label>
<fieldset><legend>Pilihan kustomisasi</legend>@foreach ($groups as $g)<label class="block"><input type="checkbox" name="groups[]" value="{{ $g->id }}" @checked($product->customizationGroups->contains($g->id))> {{ $g->name }}</label>@endforeach</fieldset>
<label class="block"><input type="checkbox" name="is_available" value="1" @checked($product->is_available)> Tersedia</label>
<label class="block"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured)> Menu unggulan</label>
<button class="dl-btn dl-btn-block">Simpan</button>
</form>
</div></div>
</x-app-layout>
