<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductPhotoController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('category_id')->orderBy('sort_order')->get();

        return view('admin.photos.index', compact('products'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // maks 2 MB
        ], [
            'photo.required' => 'Pilih file foto dulu.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Nama file dibuat acak oleh Laravel, jadi nama asli dari pengguna tidak dipakai.
        $path = $request->file('photo')->store('products', 'public');

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->update(['image' => $path]);

        return back()->with('status', 'Foto '.$product->name.' diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
            $product->update(['image' => null]);
        }

        return back()->with('status', 'Foto '.$product->name.' dihapus.');
    }
}
