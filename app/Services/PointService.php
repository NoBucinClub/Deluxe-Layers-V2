<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PointTransaction;
use App\Models\Promotion;
use App\Models\StoreSetting;
use App\Models\User;

/**
 * Aturan poin:
 *  - Poin didapat saat pesanan SELESAI (bukan saat dibuat), supaya tidak bisa dicurangi
 *    dengan memesan lalu membatalkan.
 *  - Besar poin = bonus per pesanan + 1 poin untuk setiap kelipatan harga makanan
 *    (subtotal dikurangi diskon; ongkir dan pajak tidak dihitung).
 *  - Memakai promo berbayar poin mengurangi saldo; kalau pesanan dibatalkan, poin dikembalikan.
 * Angka bonus dan kelipatan bisa diubah di tabel store_settings.
 */
class PointService
{
    public function balance(User $user): int
    {
        return (int) PointTransaction::where('user_id', $user->id)->sum('points');
    }

    public function pointsFor(Order $order): int
    {
        $bonus = (int) StoreSetting::get('points_order_bonus', 5);
        $step = max(1, (int) StoreSetting::get('points_amount_step', 1000));
        $food = max(0, (float) $order->subtotal - (float) $order->discount_amount);

        return $bonus + (int) floor($food / $step);
    }

    public function awardForOrder(Order $order): ?PointTransaction
    {
        $points = $this->pointsFor($order);

        if ($points <= 0) {
            return null;
        }

        // firstOrCreate + unique(order_id, type) = poin untuk satu pesanan tidak mungkin dobel.
        return PointTransaction::firstOrCreate(
            ['order_id' => $order->id, 'type' => 'earn'],
            [
                'user_id' => $order->user_id,
                'points' => $points,
                'description' => "Poin dari pesanan {$order->order_number}",
            ]
        );
    }

    public function redeemForOrder(User $user, Order $order, Promotion $promo): void
    {
        if ($promo->points_cost <= 0) {
            return;
        }

        PointTransaction::create([
            'user_id' => $user->id,
            'order_id' => $order->id,
            'type' => 'redeem',
            'points' => -$promo->points_cost,
            'description' => "Tukar poin untuk promo {$promo->code} (pesanan {$order->order_number})",
        ]);
    }

    public function refundForOrder(Order $order): void
    {
        $redeem = PointTransaction::where('order_id', $order->id)->where('type', 'redeem')->first();

        if (! $redeem) {
            return;
        }

        PointTransaction::firstOrCreate(
            ['order_id' => $order->id, 'type' => 'refund'],
            [
                'user_id' => $order->user_id,
                'points' => abs($redeem->points),
                'description' => "Poin dikembalikan (pesanan {$order->order_number} dibatalkan)",
            ]
        );
    }
}
