<?php

namespace Database\Seeders;

use App\Models\PromoBanner;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $welcome = Promotion::firstOrCreate(
            ['code' => 'WELCOME10'],
            [
                'name' => 'Diskon Pelanggan Baru 10%',
                'description' => 'Diskon 10% untuk pesanan minimal Rp50.000 (maksimal potongan Rp20.000).',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'min_order_amount' => 50000,
                'max_discount_amount' => 20000,
                'usage_limit_per_user' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
            ]
        );

        Promotion::firstOrCreate(
            ['code' => 'HEMAT15K'],
            [
                'name' => 'Potongan Rp15.000',
                'description' => 'Potongan langsung Rp15.000 untuk pesanan minimal Rp100.000.',
                'discount_type' => 'fixed',
                'discount_value' => 15000,
                'min_order_amount' => 100000,
                'usage_limit' => 100,
                'starts_at' => now(),
                'ends_at' => now()->addMonth(),
                'is_active' => true,
            ]
        );

        // Path gambar hanya contoh; file aslinya belum ada. Ganti dengan gambar banner kamu nanti.
        PromoBanner::firstOrCreate(
            ['title' => 'Welcome to Deluxe Layers'],
            [
                'promotion_id' => $welcome->id,
                'subtitle' => 'Pakai kode WELCOME10 dan dapatkan diskon 10%',
                'image' => 'banners/welcome.jpg',
                'sort_order' => 0,
                'is_active' => true,
            ]
        );
    }
}
