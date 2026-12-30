<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// Publik: daftar menu dan detail menu.
Route::get('/', [MenuController::class, 'index'])->name('home');
Route::get('/menu/{product:slug}', [MenuController::class, 'show'])->name('menu.show');

// Dashboard: menu unggulan.
Route::get('/dashboard', function () {
    $featured = Product::with('category')
        ->where('is_available', true)
        ->where('is_featured', true)
        ->orderBy('sort_order')
        ->get();

    return view('dashboard', compact('featured'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Keranjang (wajib login).
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');
});

Route::middleware('auth')->controller(\App\Http\Controllers\OrderController::class)->group(function () {
    Route::get('/checkout', 'checkout')->name('checkout');
    Route::post('/ongkir', 'quote')->name('ongkir');
    Route::post('/checkout', 'store')->name('checkout.store');
    Route::get('/orders', 'index')->name('orders.index');
    Route::get('/orders/{order}', 'show')->name('orders.show');
    Route::get('/orders/{order}/receipt', 'receipt')->name('orders.receipt');
    Route::get('/orders/{order}/status', 'status')->name('orders.status');
    Route::post('/orders/{order}/received', 'received')->name('orders.received');
    Route::post('/orders/{order}/proof', 'upload')->name('orders.upload');
    Route::get('/orders/{order}/proof', 'proof')->name('orders.proof');
    Route::get('/admin/orders', 'adminIndex')->name('admin.orders');
    Route::patch('/admin/orders/{order}', 'adminUpdate')->name('admin.orders.update');
});

require __DIR__.'/auth.php';
