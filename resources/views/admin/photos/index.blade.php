<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">Foto Menu</h2>
    </x-slot>

    @php
        $icons = ['burger' => '🍔', 'camilan' => '🍟', 'minuman' => '🥤', 'dessert' => '🍰'];
    @endphp

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-admin-nav />

            @if (session('status'))
                <div class="dl-alert">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="dl-alert dl-alert-error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <p class="dl-muted px-4 sm:px-0">Unggah foto asli tiap menu (JPG, PNG, atau WEBP, maksimal 2 MB). Menu tanpa foto menampilkan emoji.</p>

            <div class="dl-table-wrap">
                <table class="dl-table">
                    <thead><tr><th>Foto</th><th>Menu</th><th>Kategori</th><th>Unggah foto baru</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>
                                    <div class="dl-photo">
                                        @if ($product->imageUrl())
                                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
                                        @else
                                            {{ $icons[$product->category->slug ?? ''] ?? '🍽️' }}
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '-' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.photos.update', $product) }}" enctype="multipart/form-data" class="dl-inline">
                                        @csrf
                                        <input type="file" name="photo" accept="image/jpeg,image/png,image/webp" required>
                                        <button type="submit" class="dl-btn dl-btn-sm">Unggah</button>
                                    </form>
                                </td>
                                <td>
                                    @if ($product->image)
                                        <form method="POST" action="{{ route('admin.photos.destroy', $product) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dl-link-danger">Hapus foto</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
