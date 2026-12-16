<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Menghitung total pesanan dan membuat pesanan.
 * Semua angka uang dihitung di sini (server), dalam satuan sen (integer).
 */
class CheckoutService
{
    public function __construct(private CartService $carts, private PointService $points)
    {
    }

    /** Ongkir flat dari pengaturan toko (dalam rupiah). */
    public function deliveryFee(): float
    {
        return $this->cents(StoreSetting::get('delivery_fee', 0)) / 100;
    }

    public function taxPercent(): float
    {
        return (float) StoreSetting::get('tax_percent', 0);
    }

    /**
     * Hitung rincian pesanan. Melempar ValidationException kalau kode promo tidak valid.
     *
     * @return array{summary: array, promotion: ?Promotion, cents: array<string,int>, subtotal: float, discount: float, delivery_fee: float, tax: float, total: float}
     */
    public function quote(Cart $cart, string $orderType, ?string $promoCode, User $user, bool $lockPromo = false): array
    {
        $summary = $this->carts->summarize($cart);
        $subtotal = $this->cents($summary['subtotal']);

        $promotion = null;
        $discount = 0;

        if ($promoCode !== null && trim($promoCode) !== '') {
            $promotion = $this->findValidPromotion($promoCode, $user, $subtotal, $lockPromo);
            $discount = $this->discountCents($promotion, $subtotal);
        }

        $deliveryFee = $orderType === 'delivery' ? $this->cents($this->deliveryFee()) : 0;
        $taxable = $subtotal - $discount;
        $tax = (int) round($taxable * $this->taxPercent() / 100);
        $total = $taxable + $deliveryFee + $tax;

        return [
            'summary' => $summary,
            'promotion' => $promotion,
            'cents' => compact('subtotal', 'discount', 'deliveryFee', 'tax', 'total'),
            'subtotal' => $subtotal / 100,
            'discount' => $discount / 100,
            'delivery_fee' => $deliveryFee / 100,
            'tax' => $tax / 100,
            'total' => $total / 100,
        ];
    }

    /**
     * @param  array<string, mixed>  $data  data form yang sudah divalidasi controller
     */
    public function placeOrder(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            // Kunci baris user supaya saldo poin tidak bisa dipakai dua kali secara bersamaan.
            User::whereKey($user->id)->lockForUpdate()->first();

            // Kunci keranjang: kalau tombol diklik dua kali, permintaan kedua akan
            // menunggu, lalu menemukan keranjang sudah "checked_out" (tidak dobel).
            $cart = $user->carts()->where('status', 'active')->lockForUpdate()->first();

            if (! $cart || ! $cart->items()->exists()) {
                throw ValidationException::withMessages(['cart' => ['Keranjang kosong atau sudah diproses.']]);
            }

            $quote = $this->quote($cart, $data['order_type'], $data['promo_code'] ?? null, $user, true);

            if (! $quote['summary']['all_available']) {
                throw ValidationException::withMessages([
                    'cart' => ['Ada menu di keranjang yang sudah tidak tersedia. Hapus dulu dari keranjang.'],
                ]);
            }

            [$address, $deliveryAddress] = $this->resolveAddress($user, $data);

            $c = $quote['cents'];

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'user_address_id' => $address?->id,
                'promotion_id' => $quote['promotion']?->id,
                'order_type' => $data['order_type'],
                'status' => 'pending',
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'delivery_address' => $deliveryAddress,
                'subtotal' => $this->money($c['subtotal']),
                'discount_amount' => $this->money($c['discount']),
                'delivery_fee' => $this->money($c['deliveryFee']),
                'tax_amount' => $this->money($c['tax']),
                'total_amount' => $this->money($c['total']),
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($quote['summary']['lines'] as $line) {
                // Snapshot: nama dan harga disalin, jadi riwayat tidak berubah kalau menu diedit.
                // unit_price = harga satu porsi TERMASUK pilihan kustomisasi.
                $orderItem = $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'unit_price' => $this->money($this->cents($line['unit_price'])),
                    'quantity' => $line['item']->quantity,
                    'subtotal' => $this->money($this->cents($line['line_total'])),
                    'notes' => $line['item']->notes,
                ]);

                foreach ($line['options'] as $option) {
                    $orderItem->customizations()->create([
                        'customization_option_id' => $option->id,
                        'group_name' => $option->group->name,
                        'option_name' => $option->name,
                        'extra_price' => $option->extra_price,
                    ]);
                }
            }

            $order->payments()->create([
                'method' => $data['payment_method'],
                'status' => 'pending',
                'amount' => $this->money($c['total']),
                'expires_at' => $data['payment_method'] === 'cash' ? null : now()->addHours(24),
            ]);

            if ($quote['promotion']) {
                PromotionUsage::create([
                    'promotion_id' => $quote['promotion']->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'discount_amount' => $this->money($c['discount']),
                ]);
            }

            if ($quote['promotion']) {
                $this->points->redeemForOrder($user, $order, $quote['promotion']);
            }

            $cart->update(['status' => 'checked_out']);

            return $order;
        });
    }

    /** @return array{0: ?\App\Models\UserAddress, 1: ?string} alamat dan teks alamat untuk pesanan */
    private function resolveAddress(User $user, array $data): array
    {
        if ($data['order_type'] !== 'delivery') {
            return [null, null];
        }

        $choice = $data['user_address_id'] ?? 'new';

        if ($choice !== 'new') {
            // Lewat relasi user: alamat milik orang lain tidak akan ditemukan.
            $address = $user->addresses()->find($choice);

            if (! $address) {
                throw ValidationException::withMessages(['user_address_id' => ['Alamat tidak ditemukan.']]);
            }
        } else {
            $address = $user->addresses()->create([
                'label' => 'Alamat '.($user->addresses()->count() + 1),
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['recipient_phone'],
                'address_line' => $data['address_line'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'notes' => $data['address_notes'] ?? null,
                'is_default' => ! $user->addresses()->exists(),
            ]);
        }

        $text = trim($address->address_line.', '.$address->city.' '.$address->postal_code);
        if ($address->notes) {
            $text .= ' ('.$address->notes.')';
        }

        return [$address, $text];
    }

    public function findValidPromotion(string $code, User $user, int $subtotalCents, bool $lock = false): Promotion
    {
        $query = Promotion::query()->where('code', strtoupper(trim($code)));
        if ($lock) {
            $query->lockForUpdate();
        }
        $promo = $query->first();

        if (! $promo || ! $promo->is_active) {
            $this->failPromo('Kode promo tidak ditemukan atau tidak aktif.');
        }
        if ($promo->starts_at && $promo->starts_at->isFuture()) {
            $this->failPromo('Promo ini belum dimulai.');
        }
        if ($promo->ends_at && $promo->ends_at->isPast()) {
            $this->failPromo('Promo ini sudah berakhir.');
        }
        if ($subtotalCents < $this->cents($promo->min_order_amount)) {
            $min = number_format((float) $promo->min_order_amount, 0, ',', '.');
            $this->failPromo("Minimal belanja Rp {$min} untuk memakai promo ini.");
        }
        if ($promo->usage_limit !== null && $promo->usages()->count() >= $promo->usage_limit) {
            $this->failPromo('Kuota promo ini sudah habis.');
        }
        if ($promo->usage_limit_per_user !== null
            && $promo->usages()->where('user_id', $user->id)->count() >= $promo->usage_limit_per_user) {
            $this->failPromo('Kamu sudah mencapai batas pemakaian promo ini.');
        }
        if ($promo->points_cost > 0) {
            $balance = $this->points->balance($user);
            if ($balance < $promo->points_cost) {
                $this->failPromo("Promo ini butuh {$promo->points_cost} poin, poinmu baru {$balance}.");
            }
        }

        return $promo;
    }

    private function discountCents(Promotion $promo, int $subtotalCents): int
    {
        if ($promo->discount_type === 'percentage') {
            $discount = (int) round($subtotalCents * (float) $promo->discount_value / 100);
            if ($promo->max_discount_amount !== null) {
                $discount = min($discount, $this->cents($promo->max_discount_amount));
            }
        } else {
            $discount = $this->cents($promo->discount_value);
        }

        return min($discount, $subtotalCents);
    }

    private function failPromo(string $message): never
    {
        throw ValidationException::withMessages(['promo_code' => [$message]]);
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'DL'.now()->format('ymd').strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    private function cents(mixed $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    private function money(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
