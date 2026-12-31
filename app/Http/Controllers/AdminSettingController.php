<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CustomizationGroup;
use App\Models\CustomizationOption;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class AdminSettingController extends Controller
{
    private const KEYS = ['store_name', 'bank_account', 'tax_percent', 'is_raining', 'opening_time', 'closing_time', 'address', 'contact_phone'];

    private function guard(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function index()
    {
        $this->guard();

        return view('admin.settings', [
            'settings' => StoreSetting::pluck('value', 'key'),
            'categories' => Category::withCount('products')->orderBy('name')->get(),
            'groups' => CustomizationGroup::with('options')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $this->guard();
        $data = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'bank_account' => ['nullable', 'string', 'max:200'],
            'tax_percent' => ['required', 'numeric', 'between:0,100'],
            'address' => ['nullable', 'string', 'max:200'],
            'contact_phone' => ['nullable', 'regex:/^0[0-9]{8,13}$/'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);
        $data['is_raining'] = $request->boolean('is_raining') ? '1' : '0';
        foreach (self::KEYS as $key) {
            StoreSetting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null]);
        }

        return back()->with('status', 'Pengaturan disimpan.');
    }

    public function category(Request $request, Category $category)
    {
        $this->guard();
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);
        $category->update(['name' => $data['name'], 'is_active' => $request->boolean('is_active')]);

        return back()->with('status', 'Kategori diperbarui.');
    }

    public function deleteCategory(Category $category)
    {
        $this->guard();
        if ($category->products()->exists()) {
            return back()->withErrors(['name' => 'Kategori masih punya produk, pindahkan atau hapus produknya dulu.']);
        }
        $category->delete();

        return back()->with('status', 'Kategori dihapus.');
    }

    public function group(Request $request)
    {
        $this->guard();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'selection_type' => ['required', 'in:single,multiple'],
        ]);
        $data['is_required'] = $request->boolean('is_required');
        CustomizationGroup::forceCreate($data);

        return back()->with('status', 'Grup ditambahkan. Pasang ke produk lewat Kelola Produk.');
    }

    // Tambah opsi baru (tanpa $option) atau ubah opsi lama.
    public function option(Request $request, ?CustomizationOption $option = null)
    {
        $this->guard();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'extra_price' => ['required', 'numeric', 'between:0,1000000'],
            'customization_group_id' => [$option ? 'nullable' : 'required', 'exists:customization_groups,id'],
        ]);
        if ($option) {
            unset($data['customization_group_id']);
            $option->forceFill($data + ['is_available' => $request->boolean('is_available')])->save();
        } else {
            CustomizationOption::forceCreate($data);
        }

        return back()->with('status', 'Opsi disimpan.');
    }
}
