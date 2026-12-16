<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserAddress;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    // ⚠️ PASSWORD SEMENTARA — hanya untuk development di laptop sendiri.
    // GANTI sebelum proyek ini dipublikasikan atau dipakai orang lain.
    private const TEMP_PASSWORD = 'GantiPassword123!';

    public function run(): void
    {
        // 'role' dan 'is_active' tidak ada di $fillable (sengaja, demi keamanan),
        // jadi seeder memakai unguarded() agar kolom itu bisa diisi dari kode server.
        $admin = User::unguarded(fn () => User::firstOrCreate(
            ['email' => 'admin@deluxe.test'],
            [
                'name' => 'Admin Deluxe',
                'phone' => '081200000001',
                'password' => self::TEMP_PASSWORD, // di-hash otomatis oleh cast 'hashed'
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        ));

        $customer = User::unguarded(fn () => User::firstOrCreate(
            ['email' => 'customer@deluxe.test'],
            [
                'name' => 'Pelanggan Contoh',
                'phone' => '081200000002',
                'password' => self::TEMP_PASSWORD,
                'role' => 'customer',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        ));

        // Satu alamat contoh untuk pelanggan.
        UserAddress::firstOrCreate(
            ['user_id' => $customer->id, 'label' => 'Rumah'],
            [
                'recipient_name' => $customer->name,
                'phone' => $customer->phone,
                'address_line' => 'Jl. Contoh No. 1',
                'city' => 'Jambi',
                'postal_code' => '36111',
                'is_default' => true,
            ]
        );

        $this->command?->warn('Akun contoh dibuat. Password sementara: ' . self::TEMP_PASSWORD);
    }
}
