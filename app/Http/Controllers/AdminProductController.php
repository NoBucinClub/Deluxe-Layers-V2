<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomizationGroup;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    private function guard(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index()
    {
        $this->guard();

        return view('admin.products', ['products' => Product::with('category')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return $this->edit(new Product(['is_available' => true]));
    }

    public function edit(Product $product)
    {
        $this->guard();

        return view('admin.product-form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'groups' => CustomizationGroup::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->save($request, new Product);
    }

    public function update(Request $request, Product $product)
    {
        return $this->save($request, $product);
    }

    private function save(Request $request, Product $product)
    {
        $this->guard();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required_without:new_category', 'nullable', 'exists:categories,id'],
            'new_category' => ['nullable', 'string', 'max:100'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'groups' => ['nullable', 'array'],
            'groups.*' => ['exists:customization_groups,id'],
        ]);

        if (! empty($data['new_category'])) {
            $data['category_id'] = Category::firstOrCreate(
                ['slug' => Str::slug($data['new_category'])],
                ['name' => $data['new_category'], 'is_active' => true]
            )->id;
        }
        if (! $product->exists) {
            $slug = Str::slug($data['name']);
            $data['slug'] = Product::where('slug', $slug)->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;
        }
        if ($file = $request->file('photo')) {
            $name = Str::random(20).'.'.$file->extension();
            $file->move(public_path('images/products'), $name);
            $data['image'] = 'images/products/'.$name;
        }
        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured');

        $product->fill($data)->save();
        $product->customizationGroups()->sync($data['groups'] ?? []);

        return redirect()->route('admin.products.index')->with('status', 'Produk disimpan.');
    }

    public function destroy(Product $product)
    {
        $this->guard();
        $product->delete();

        return back()->with('status', 'Produk dihapus.');
    }
}
