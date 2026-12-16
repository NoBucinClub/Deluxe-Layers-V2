<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PointTransaction;
use App\Services\OrderStatusService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function __construct(private OrderStatusService $statuses)
    {
    }

    public function index(Request $request)
    {
        $f = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Order::STATUS_LABELS))],
            'type' => ['nullable', Rule::in(array_keys(Order::TYPE_LABELS))],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $orders = Order::query()
            ->with(['user', 'payments'])
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('order_type', $v))
            ->when($f['from'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['to'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->when($f['q'] ?? null, function ($q, $v) {
                $like = '%'.trim($v).'%';
                $q->where(function ($w) use ($like) {
                    $w->where('order_number', 'like', $like)
                        ->orWhere('recipient_name', 'like', $like)
                        ->orWhere('recipient_phone', 'like', $like)
                        ->orWhereHas('user', fn ($u) => $u->where('email', 'like', $like)->orWhere('name', 'like', $like));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.customizations', 'payments', 'promotion']);

        return view('admin.orders.show', [
            'order' => $order,
            'allowed' => $this->statuses->allowedNext($order),
            'pointsEarned' => PointTransaction::where('order_id', $order->id)->where('type', 'earn')->value('points'),
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUS_LABELS))],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $this->statuses->transition($order, $data['status'], $data['cancel_reason'] ?? null);

        return redirect()->route('admin.orders.show', $order->order_number)
            ->with('status', 'Status pesanan diperbarui.');
    }

    public function markPaid(Order $order)
    {
        $this->statuses->markPaid($order);

        return redirect()->route('admin.orders.show', $order->order_number)
            ->with('status', 'Pembayaran ditandai lunas.');
    }
}
