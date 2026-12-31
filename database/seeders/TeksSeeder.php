<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeksSeeder extends Seeder
{
    public function run(): void
    {
        $teks = [
            'Deluxe Beef Burger' => 'Burger sapi dengan cheddar, selada, tomat, dan saus spesial. Masih bingung? Ambil yang ini.',
            'Crispy Chicken Burger' => 'Ayamnya garing, ketemu mayo dan selada segar.',
            'Double Cheese Burger' => 'Dagingnya dua, kejunya juga dua. Siapkan tisu.',
            'French Fries' => 'Kentang goreng asin gurih, teman wajib burger.',
            'Chicken Wings' => 'Enam potong sayap ayam berbumbu. Bisa dibagi, kalau rela.',
            'Onion Rings' => 'Bawang bombay dibalut tepung, digoreng sampai kriuk.',
            'Iced Lemon Tea' => 'Es teh lemon, pas buat siang Jambi yang panas.',
            'Chocolate Milkshake' => 'Cokelatnya kental, dingin, pakai krim di atasnya.',
            'Mineral Water' => 'Air mineral 600 ml. Sederhana, tapi dicari habis makan pedas.',
            'Chocolate Lava Cake' => 'Kue cokelat hangat, dibelah cokelatnya meleleh.',
            'Vanilla Ice Cream' => 'Dua scoop es krim vanila buat penutup.',
        ];

        foreach ($teks as $nama => $deskripsi) {
            $data = ['description' => $deskripsi];
            // Foto dicari otomatis, contoh: public/images/products/french-fries.jpg
            foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
                $path = 'images/products/'.Str::slug($nama).'.'.$ext;
                if (is_file(public_path($path))) {
                    $data['image'] = $path;
                    break;
                }
            }
            Product::where('name', $nama)->get()->each(fn ($p) => $p->forceFill($data)->save());
        }
    }
}
