<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private CartService $carts, private CheckoutService $checkout)
    {
    }

    public function create(Request $request)
    {
        $user = $request->user();
        $cart = $this->carts->activeCart($user);

        if ($cart->items()->doesntExist()) {
            return redirect()->route('cart.index')->with('status', 'Keranjang masih kosong.');
        }

        $promoCode = session('checkout_promo');

        try {
            // Diskon dan pajak tidak bergantung jenis pesanan; ongkir ditambahkan terpisah.
            $quote = $this->checkout->quote($cart, 'pickup', $promoCode, $user);
        } catch (ValidationException $e) {
            // Promo yang tersimpan di sesi sudah tidak valid (kedaluwarsa, kuota habis, dll).
            session()->forget('checkout_promo');
            $promoCode = null;
            $quote = $this->checkout->quote($cart, 'pickup', null, $user);
            session()->flash('status', 'Promo dilepas: '.collect($e->errors())->flatten()->first());
        }

        return view('checkout.create', [
            'quote' => $quote,
            'promoCode' => $promoCode,
            'deliveryFee' => $this->checkout->deliveryFee(),
            'taxPercent' => $this->checkout->taxPercent(),
            'addresses' => $user->addresses()->orderByDesc('is_default')->get(),
        ]);
    }

    public function applyPromo(Request $request)
    {
        $data = $request->validate(['promo_code' => ['required', 'string', 'max:50']]);

        $user = $request->user();
        $cart = $this->carts->activeCart($user);

        // Kalau tidak valid, quote() melempar ValidationException (pesan tampil di halaman).
        $this->checkout->quote($cart, 'pickup', $data['promo_code'], $user);

        session(['checkout_promo' => strtoupper(trim($data['promo_code']))]);

        return redirect()->route('checkout.create')->with('status', 'Kode promo diterapkan.');
    }

    public function removePromo()
    {
        session()->forget('checkout_promo');

        return redirect()->route('checkout.create')->with('status', 'Promo dilepas.');
    }

    public function store(Request $request)
    {
        $needsNewAddress = fn () => $request->input('order_type') === 'delivery'
            && $request->input('user_address_id', 'new') === 'new';

        $data = $request->validate([
            'order_type' => ['required', Rule::in(array_keys(Order::TYPE_LABELS))],
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHOD_LABELS))],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'notes' => ['nullable', 'string', 'max:500'],
            'user_address_id' => ['nullable', 'string', 'max:20'],
            'address_line' => [Rule::requiredIf($needsNewAddress), 'nullable', 'string', 'max:500'],
            'city' => [Rule::requiredIf($needsNewAddress), 'nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'address_notes' => ['nullable', 'string', 'max:255'],
        ], [
            'recipient_phone.regex' => 'Nomor telepon tidak valid.',
            'address_line.required' => 'Alamat lengkap wajib diisi untuk pesanan antar.',
            'city.required' => 'Kota wajib diisi untuk pesanan antar.',
        ]);

        $order = $this->checkout->placeOrder(
            $request->user(),
            $data + ['promo_code' => session('checkout_promo')]
        );

        session()->forget('checkout_promo');

        return redirect()->route('orders.show', $order->order_number)
            ->with('status', 'Pesanan berhasil dibuat. Terima kasih!');
    }
}
