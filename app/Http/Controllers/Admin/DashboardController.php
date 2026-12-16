<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'orders_total' => Order::count(),
            'orders_pending' => Order::where('status', 'pending')->count(),
            'revenue_today' => Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('total_amount'),
            'products' => Product::count(),
            'customers' => User::where('role', 'customer')->count(),
        ];

        $recent = Order::with('user')->latest()->limit(10)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
