<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Aman dijalankan berulang kali: semua seeder memakai firstOrCreate/updateOrCreate,
     * jadi data tidak akan dobel.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MenuSeeder::class,
            PromotionSeeder::class,
            StoreSettingSeeder::class,
        ]);
    }
}
