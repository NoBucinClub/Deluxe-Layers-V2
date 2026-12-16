<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Semua logika keranjang ada di sini, termasuk perhitungan harga.
 * Harga SELALU dihitung dari database, tidak pernah dari input browser.
 * Checkout nanti memakai service yang sama.
 */
class CartService
{
    public const MAX_QTY = 20;

    public function activeCart(User $user): Cart
    {
        // Lewat relasi, sehingga user_id terisi otomatis oleh Laravel.
        return $user->carts()->firstOrCreate(['status' => 'active']);
    }

    /** Total jumlah porsi di keranjang aktif (untuk lencana di navbar). */
    public function count(User $user): int
    {
        return (int) CartItem::query()
            ->whereHas('cart', fn ($q) => $q->where('user_id', $user->id)->where('status', 'active'))
            ->sum('quantity');
    }

    /**
     * @param  array<int, int|string>  $optionIds
     */
    public function addItem(User $user, Product $product, int $quantity, array $optionIds, ?string $notes): CartItem
    {
        $optionIds = collect($optionIds)->map(fn ($id) => (int) $id)->filter()->unique()->sort()->values();

        $this->assertValidSelection($product, $optionIds);

        $notes = ($notes !== null && trim($notes) !== '') ? trim($notes) : null;

        return DB::transaction(function () use ($user, $product, $quantity, $optionIds, $notes) {
            $cart = $this->activeCart($user);

            // Menu + pilihan + catatan yang sama digabung, bukan jadi baris baru.
            $existing = $cart->items()
                ->where('product_id', $product->id)
                ->with('customizations')
                ->get()
                ->first(function (CartItem $item) use ($optionIds, $notes) {
                    $current = $item->customizations
                        ->pluck('customization_option_id')
                        ->map(fn ($id) => (int) $id)
                        ->sort()->values();

                    return $item->notes === $notes && $current->all() == $optionIds->all();
                });

            if ($existing) {
                $existing->update(['quantity' => min(self::MAX_QTY, $existing->quantity + $quantity)]);

                return $existing;
            }

            $item = $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'notes' => $notes,
            ]);

            foreach ($optionIds as $optionId) {
                $item->customizations()->create(['customization_option_id' => $optionId]);
            }

            return $item;
        });
    }

    /**
     * Hitung isi keranjang. Uang dihitung dalam satuan sen (integer) supaya tidak ada galat pecahan.
     *
     * @return array{lines: Collection, subtotal: float, count: int, all_available: bool}
     */
    public function summarize(Cart $cart): array
    {
        $cart->load(['items.product', 'items.customizations.option.group']);

        $subtotalCents = 0;

        $lines = $cart->items->map(function (CartItem $item) use (&$subtotalCents) {
            $options = $item->customizations->pluck('option')->filter()->values();

            $unitCents = $this->cents($item->product->base_price);
            foreach ($options as $option) {
                $unitCents += $this->cents($option->extra_price);
            }

            $lineCents = $unitCents * $item->quantity;
            $subtotalCents += $lineCents;

            return [
                'item' => $item,
                'product' => $item->product,
                'options' => $options,
                'unit_price' => $unitCents / 100,
                'line_total' => $lineCents / 100,
                'available' => $item->product->is_available && $options->every(fn ($o) => $o->is_available),
            ];
        });

        return [
            'lines' => $lines,
            'subtotal' => $subtotalCents / 100,
            'count' => (int) $cart->items->sum('quantity'),
            'all_available' => $lines->every(fn ($line) => $line['available']),
        ];
    }

    private function cents(mixed $amount): int
    {
        return (int) round(((float) $amount) * 100);
    }

    /** Pastikan pilihan sesuai aturan grup (wajib/opsional, satu/banyak, batas maksimal). */
    private function assertValidSelection(Product $product, Collection $optionIds): void
    {
        $product->loadMissing([
            'customizationGroups.options' => fn ($q) => $q->where('is_available', true),
        ]);

        $allowed = $product->customizationGroups
            ->flatMap(fn ($group) => $group->options)
            ->pluck('id')
            ->map(fn ($id) => (int) $id);

        if ($optionIds->diff($allowed)->isNotEmpty()) {
            throw ValidationException::withMessages([
                'options' => ['Ada pilihan yang tidak valid atau sudah tidak tersedia untuk menu ini.'],
            ]);
        }

        $errors = [];

        foreach ($product->customizationGroups as $group) {
            $selected = $group->options->whereIn('id', $optionIds->all())->count();
            $min = max((int) $group->min_select, $group->is_required ? 1 : 0);
            $max = $group->selection_type === 'single' ? 1 : ((int) $group->max_select ?: PHP_INT_MAX);

            if ($selected < $min) {
                $errors[] = "Pilih minimal {$min} opsi untuk \"{$group->name}\".";
            }
            if ($selected > $max) {
                $errors[] = "Pilih maksimal {$max} opsi untuk \"{$group->name}\".";
            }
        }

        if ($errors) {
            throw ValidationException::withMessages(['options' => $errors]);
        }
    }
}
