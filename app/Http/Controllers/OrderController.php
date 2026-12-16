<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PointTransaction;
use App\Services\PointService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private PointService $points)
    {
    }

    /** Riwayat semua pesanan milik user yang login, dengan filter dan ringkasan. */
    public function index(Request $request)
    {
        $user = $request->user();

        $filters = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(Order::STATUS_LABELS))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'q' => ['nullable', 'string', 'max:50'],
        ]);

        $base = Order::query()->where('user_id', $user->id);

        if (! empty($filters['status'])) {
            $base->where('status', $filters['status']);
        }
        if (! empty($filters['from'])) {
            $base->whereDate('created_at', '>=', $filters['from']);
        }
        if (! empty($filters['to'])) {
            $base->whereDate('created_at', '<=', $filters['to']);
        }
        if (! empty($filters['q'])) {
            $base->where('order_number', 'like', '%'.trim($filters['q']).'%');
        }

        $stats = [
            'count' => (clone $base)->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
            'spent' => (float) (clone $base)->where('status', '!=', 'cancelled')->sum('total_amount'),
        ];

        $orders = (clone $base)->withCount('items')->latest()->paginate(10)->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'stats' => $stats,
            'points' => $this->points->balance($user),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        // Pesanan milik orang lain dijawab 404 (bukan 403) agar keberadaannya tidak bocor.
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);

        $order->load(['items.customizations', 'payments', 'promotion']);

        $pointsEarned = PointTransaction::where('order_id', $order->id)->where('type', 'earn')->value('points');

        return view('orders.show', compact('order', 'pointsEarned'));
    }
}
