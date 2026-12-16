<?php

namespace Database\Seeders;

use App\Models\PromoBanner;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        // [kode, nama, deskripsi, jenis, nilai, min belanja, maks diskon, kuota total, kuota per user, biaya poin]
        $promos = [
            ['WELCOME10', 'Diskon Pelanggan Baru 10%', 'Diskon 10% untuk pesanan minimal Rp50.000 (maksimal potongan Rp20.000).', 'percentage', 10, 50000, 20000, null, 1, 0],
            ['HEMAT15K',  'Potongan Rp15.000', 'Potongan langsung Rp15.000 untuk pesanan minimal Rp100.000.', 'fixed', 15000, 100000, null, 100, null, 50],
            ['ONGKIR10K', 'Potongan Rp10.000', 'Potongan Rp10.000 untuk pesanan minimal Rp40.000.', 'fixed', 10000, 40000, null, null, 5, 30],
            ['DISKON20',  'Diskon 20%', 'Diskon 20% untuk pesanan minimal Rp80.000 (maksimal potongan Rp30.000).', 'percentage', 20, 80000, 30000, null, 3, 150],
            ['GOLD50K',   'Gold Member Rp50.000', 'Potongan Rp50.000 untuk pesanan minimal Rp200.000.', 'fixed', 50000, 200000, null, null, 2, 400],
        ];

        $welcome = null;

        foreach ($promos as [$code, $name, $desc, $type, $value, $min, $max, $limit, $perUser, $cost]) {
            $promo = Promotion::firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'description' => $desc,
                    'discount_type' => $type,
                    'discount_value' => $value,
                    'min_order_amount' => $min,
                    'max_discount_amount' => $max,
                    'usage_limit' => $limit,
                    'usage_limit_per_user' => $perUser,
                    'starts_at' => now(),
                    'ends_at' => now()->addMonths(6),
                    'is_active' => true,
                ]
            );

            // Biaya poin selalu disinkronkan, termasuk untuk promo yang sudah ada.
            $promo->update(['points_cost' => $cost]);

            if ($code === 'WELCOME10') {
                $welcome = $promo;
            }
        }

        PromoBanner::firstOrCreate(
            ['title' => 'Welcome to Deluxe Layers'],
            [
                'promotion_id' => $welcome?->id,
                'subtitle' => 'Pakai kode WELCOME10 dan dapatkan diskon 10%',
                'image' => 'banners/welcome.jpg',
                'sort_order' => 0,
                'is_active' => true,
            ]
        );
    }
}
