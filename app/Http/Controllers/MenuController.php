<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class MenuController extends Controller
{
    /** Halaman utama: menu per kategori. */
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->with(['products' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order')])
            ->orderBy('sort_order')
            ->get();

        return view('welcome', compact('categories'));
    }

    /** Detail satu menu beserta pilihan kustomisasinya. */
    public function show(Product $product)
    {
        abort_unless($product->is_available, 404);

        $product->load([
            'category',
            'customizationGroups' => fn ($q) => $q->orderBy('product_customization_groups.sort_order'),
            'customizationGroups.options' => fn ($q) => $q->where('is_available', true)->orderBy('sort_order'),
        ]);

        return view('menu.show', compact('product'));
    }
}
