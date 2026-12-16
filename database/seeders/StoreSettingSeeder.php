<?php

namespace Database\Seeders;

use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['store_name',          'Deluxe Layers',    'general',  'string'],
            ['contact_phone',       '081200000000',     'general',  'string'],
            ['address',             'Jambi, Indonesia', 'general',  'string'],
            ['opening_time',        '10:00',            'schedule', 'string'],
            ['closing_time',        '22:00',            'schedule', 'string'],
            ['delivery_fee',        '10000',            'delivery', 'number'],
            ['tax_percent',         '11',               'payment',  'number'],
            // Aturan poin: bonus per pesanan selesai + 1 poin tiap kelipatan harga makanan.
            ['points_order_bonus',  '5',                'points',   'number'],
            ['points_amount_step',  '1000',             'points',   'number'],
        ];

        foreach ($settings as [$key, $value, $group, $type]) {
            StoreSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group, 'type' => $type]
            );
        }
    }
}
