<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(private CartService $cart)
    {
    }

    public function index(Request $request)
    {
        $cart = $this->cart->activeCart($request->user());

        return view('cart.index', ['summary' => $this->cart->summarize($cart)]);
    }

    public function store(Request $request)
    {
        // Harga TIDAK diterima dari form. Yang diterima hanya id menu, jumlah, dan id pilihan.
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:'.CartService::MAX_QTY],
            'notes' => ['nullable', 'string', 'max:255'],
            'options' => ['nullable', 'array'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if (! $product->is_available) {
            throw ValidationException::withMessages(['product_id' => 'Menu ini sedang tidak tersedia.']);
        }

        // Form mengirim pilihan per grup (satu atau banyak); diratakan jadi daftar id,
        // lalu divalidasi ulang terhadap database di CartService.
        $optionIds = collect($data['options'] ?? [])
            ->flatten()
            ->filter(fn ($value) => is_numeric($value))
            ->all();

        $this->cart->addItem(
            $request->user(),
            $product,
            (int) $data['quantity'],
            $optionIds,
            $data['notes'] ?? null
        );

        return redirect()->route('cart.index')
            ->with('status', 'Menu '.$product->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.CartService::MAX_QTY],
        ]);

        $item->update(['quantity' => (int) $data['quantity']]);

        return redirect()->route('cart.index')->with('status', 'Jumlah diperbarui.');
    }

    public function destroy(Request $request, CartItem $item)
    {
        $this->authorizeItem($request, $item);

        $item->delete();

        return redirect()->route('cart.index')->with('status', 'Menu dihapus dari keranjang.');
    }

    /** Pastikan item ini milik keranjang aktif user yang sedang login. */
    private function authorizeItem(Request $request, CartItem $item): void
    {
        $cart = $item->cart;

        abort_unless(
            $cart && (int) $cart->user_id === (int) $request->user()->id && $cart->status === 'active',
            403
        );
    }
}
