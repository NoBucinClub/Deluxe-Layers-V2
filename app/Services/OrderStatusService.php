<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusService
{
    /** Alur status yang diperbolehkan. completed dan cancelled bersifat final. */
    public const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['preparing', 'cancelled'],
        'preparing' => ['ready', 'on_delivery', 'cancelled'],
        'ready' => ['completed', 'cancelled'],
        'on_delivery' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function __construct(private PointService $points)
    {
    }

    /** @return array<int, string> */
    public function allowedNext(Order $order): array
    {
        return self::TRANSITIONS[$order->status] ?? [];
    }

    public function transition(Order $order, string $to, ?string $reason = null): Order
    {
        return DB::transaction(function () use ($order, $to, $reason) {
            // Baca ulang dengan kunci, supaya dua admin tidak mengubah status bersamaan.
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($to, $this->allowedNext($order), true)) {
                throw ValidationException::withMessages([
                    'status' => ['Perubahan status itu tidak diperbolehkan dari status saat ini.'],
                ]);
            }

            $data = ['status' => $to];

            if ($to === 'completed') {
                $data['completed_at'] = now();
            }
            if ($to === 'cancelled') {
                $data['cancelled_at'] = now();
                $data['cancel_reason'] = $reason;
            }

            $order->update($data);

            if ($to === 'completed') {
                $this->points->awardForOrder($order);
                // Pembayaran tunai dianggap lunas saat pesanan diserahkan.
                $order->payments()->where('method', 'cash')->where('status', 'pending')
                    ->update(['status' => 'paid', 'paid_at' => now()]);
            }

            if ($to === 'cancelled') {
                $this->points->refundForOrder($order);
                $order->payments()->where('status', 'pending')->update(['status' => 'failed']);
            }

            return $order;
        });
    }

    public function markPaid(Order $order): void
    {
        $payment = $order->payments()->where('status', 'pending')->latest()->first();

        if (! $payment || $order->status === 'cancelled') {
            throw ValidationException::withMessages(['payment' => ['Tidak ada pembayaran yang menunggu untuk pesanan ini.']]);
        }

        $payment->update(['status' => 'paid', 'paid_at' => now()]);
    }
}
