<?php

use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductPhotoController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoController;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Product;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Publik: daftar menu dan detail menu.
Route::get('/', [MenuController::class, 'index'])->name('home');
Route::get('/menu/{product:slug}', [MenuController::class, 'show'])->name('menu.show');

// Dashboard pelanggan: menu unggulan dan saldo poin.
Route::get('/dashboard', function (Request $request, PointService $points) {
    $featured = Product::with('category')
        ->where('is_available', true)
        ->where('is_featured', true)
        ->orderBy('sort_order')
        ->get();

    return view('dashboard', [
        'featured' => $featured,
        'points' => $points->balance($request->user()),
    ]);
})->middleware(['auth', 'verified', EnsureUserIsActive::class])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Area pelanggan (wajib login dan akun aktif).
Route::middleware(['auth', EnsureUserIsActive::class])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
    Route::patch('/cart/items/{item}', [CartController::class, 'update'])->name('cart.items.update');
    Route::delete('/cart/items/{item}', [CartController::class, 'destroy'])->name('cart.items.destroy');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/promo', [CheckoutController::class, 'applyPromo'])->name('checkout.promo.store');
    Route::delete('/checkout/promo', [CheckoutController::class, 'removePromo'])->name('checkout.promo.destroy');

    Route::get('/promo', [PromoController::class, 'index'])->name('promos.index');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:order_number}', [OrderController::class, 'show'])->name('orders.show');
});

// Area admin: login khusus admin + panel.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminLoginController::class, 'create'])->name('login');
    Route::post('login', [AdminLoginController::class, 'store'])->name('login.store');

    Route::middleware(EnsureUserIsAdmin::class)->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order:order_number}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order:order_number}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::post('orders/{order:order_number}/paid', [AdminOrderController::class, 'markPaid'])->name('orders.paid');

        Route::get('rekap', [ReportController::class, 'index'])->name('report.index');
        Route::get('rekap/export', [ReportController::class, 'export'])->name('report.export');

        Route::get('foto-menu', [ProductPhotoController::class, 'index'])->name('photos.index');
        Route::post('foto-menu/{product}', [ProductPhotoController::class, 'update'])->name('photos.update');
        Route::delete('foto-menu/{product}', [ProductPhotoController::class, 'destroy'])->name('photos.destroy');
    });
});

require __DIR__.'/auth.php';
