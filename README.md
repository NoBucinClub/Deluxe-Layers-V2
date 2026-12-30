# Deluxe Layers
Website pemesanan makanan (tugas kampus). Laravel 11, PHP 8.3, MySQL.

## Instalasi
    composer install
    npm install
    copy .env.example .env      (atur DB_DATABASE, DB_USERNAME, DB_PASSWORD)
    php artisan key:generate
    php artisan migrate --seed
    npm run build
    php artisan serve

## Akun demo
admin@deluxe.test dan customer@deluxe.test. Password ada di database/seeders/UserSeeder.php.

## Fitur
Pelanggan: daftar/login, menu dan kustomisasi, keranjang, checkout, kode promo, ongkir berdasarkan jarak (maks. 8 km), bayar tunai/transfer/QRIS, struk, lacak pesanan.
Admin: kelola pesanan, konfirmasi pembayaran, kelola produk dan foto, laporan penjualan.

## Batasan
Pembayaran dikonfirmasi manual. Jarak memakai server demo OSRM; kemacetan diperkirakan dari jam sibuk.
