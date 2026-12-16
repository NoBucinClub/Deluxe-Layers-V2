<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CustomizationGroup;
use App\Models\CustomizationOption;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- 1. Grup & opsi kustomisasi ----------
        $groupDefs = [
            'Level Pedas' => [
                'selection_type' => 'single', 'is_required' => true, 'min_select' => 1, 'max_select' => 1,
                'options' => [
                    ['name' => 'Tidak Pedas', 'price' => 0],
                    ['name' => 'Sedang', 'price' => 0, 'default' => true],
                    ['name' => 'Pedas', 'price' => 0],
                    ['name' => 'Extra Pedas', 'price' => 2000],
                ],
            ],
            'Tambahan Topping' => [
                'selection_type' => 'multiple', 'is_required' => false, 'min_select' => 0, 'max_select' => 3,
                'options' => [
                    ['name' => 'Extra Keju', 'price' => 5000],
                    ['name' => 'Telur', 'price' => 5000],
                    ['name' => 'Bacon', 'price' => 8000],
                    ['name' => 'Jalapeno', 'price' => 3000],
                ],
            ],
            'Pilihan Saus' => [
                'selection_type' => 'single', 'is_required' => true, 'min_select' => 1, 'max_select' => 1,
                'options' => [
                    ['name' => 'Saus Tomat', 'price' => 0, 'default' => true],
                    ['name' => 'Saus Sambal', 'price' => 0],
                    ['name' => 'Mayonaise', 'price' => 0],
                    ['name' => 'Saus Keju', 'price' => 3000],
                ],
            ],
            'Ukuran' => [
                'selection_type' => 'single', 'is_required' => true, 'min_select' => 1, 'max_select' => 1,
                'options' => [
                    ['name' => 'Regular', 'price' => 0, 'default' => true],
                    ['name' => 'Large', 'price' => 5000],
                ],
            ],
            'Level Gula' => [
                'selection_type' => 'single', 'is_required' => true, 'min_select' => 1, 'max_select' => 1,
                'options' => [
                    ['name' => 'Normal', 'price' => 0, 'default' => true],
                    ['name' => 'Kurang Manis', 'price' => 0],
                    ['name' => 'Tanpa Gula', 'price' => 0],
                ],
            ],
        ];

        $groups = [];
        $groupOrder = 0;
        foreach ($groupDefs as $groupName => $def) {
            $group = CustomizationGroup::firstOrCreate(
                ['name' => $groupName],
                [
                    'selection_type' => $def['selection_type'],
                    'is_required' => $def['is_required'],
                    'min_select' => $def['min_select'],
                    'max_select' => $def['max_select'],
                    'sort_order' => $groupOrder++,
                ]
            );

            foreach ($def['options'] as $i => $opt) {
                CustomizationOption::firstOrCreate(
                    ['customization_group_id' => $group->id, 'name' => $opt['name']],
                    [
                        'extra_price' => $opt['price'],
                        'is_default' => $opt['default'] ?? false,
                        'is_available' => true,
                        'sort_order' => $i,
                    ]
                );
            }

            $groups[$groupName] = $group;
        }

        // ---------- 2. Kategori & menu ----------
        // Format menu: [nama, harga, deskripsi, [grup kustomisasi], unggulan?]
        $menu = [
            'Burger' => [
                ['Deluxe Beef Burger', 45000, 'Patty sapi premium, keju cheddar, selada, tomat, dan saus spesial.', ['Level Pedas', 'Tambahan Topping'], true],
                ['Crispy Chicken Burger', 38000, 'Ayam crispy renyah dengan saus mayo dan selada segar.', ['Level Pedas', 'Tambahan Topping'], true],
                ['Double Cheese Burger', 52000, 'Dua patty sapi dengan dua lapis keju leleh.', ['Level Pedas', 'Tambahan Topping'], false],
            ],
            'Camilan' => [
                ['French Fries', 20000, 'Kentang goreng renyah dengan taburan garam.', ['Pilihan Saus', 'Ukuran'], false],
                ['Chicken Wings', 32000, 'Sayap ayam goreng berbumbu, isi 6 potong.', ['Level Pedas', 'Pilihan Saus'], false],
                ['Onion Rings', 22000, 'Bawang bombay goreng tepung krispi.', ['Pilihan Saus'], false],
            ],
            'Minuman' => [
                ['Iced Lemon Tea', 15000, 'Teh dingin dengan perasan lemon segar.', ['Ukuran', 'Level Gula'], false],
                ['Chocolate Milkshake', 28000, 'Milkshake cokelat kental dengan whipped cream.', ['Ukuran', 'Level Gula'], true],
                ['Mineral Water', 7000, 'Air mineral botol 600 ml.', [], false],
            ],
            'Dessert' => [
                ['Chocolate Lava Cake', 30000, 'Kue cokelat hangat dengan isian cokelat cair.', [], false],
                ['Vanilla Ice Cream', 18000, 'Es krim vanila dua scoop.', [], false],
            ],
        ];

        $catOrder = 0;
        foreach ($menu as $categoryName => $items) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'sort_order' => $catOrder++, 'is_active' => true]
            );

            foreach ($items as $i => [$name, $price, $description, $groupNames, $featured]) {
                $product = Product::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'base_price' => $price,
                        'is_available' => true,
                        'is_featured' => $featured,
                        'sort_order' => $i,
                    ]
                );

                $attach = [];
                foreach ($groupNames as $order => $groupName) {
                    $attach[$groups[$groupName]->id] = ['sort_order' => $order];
                }
                // syncWithoutDetaching: tidak membuat relasi dobel kalau seeder dijalankan ulang.
                $product->customizationGroups()->syncWithoutDetaching($attach);
            }
        }
    }
}
