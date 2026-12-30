<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StoreSetting;
use App\Services\CartService;
use App\Services\DeliveryFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function checkout(Request $request)
    {
        $summary = $this->cart->summarize($this->cart->activeCart($request->user()));
        if ($summary['lines']->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('orders.checkout', [
            'summary' => $summary,
            'tax' => (float) StoreSetting::get('tax_percent', 0),
        ]);
    }

    public function quote(Request $request, DeliveryFee $delivery)
    {
        $p = $request->validate(['lat' => ['required', 'numeric', 'between:-90,90'], 'lng' => ['required', 'numeric', 'between:-180,180']]);

        return response()->json($delivery->quote((float) $p['lat'], (float) $p['lng']));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_type' => ['required', 'in:delivery,pickup'],
            'method' => ['required', 'in:cash,bank_transfer,qris'],
            'recipient_name' => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'delivery_address' => ['required_if:order_type,delivery', 'nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:255'],
            'lat' => ['required_if:order_type,delivery', 'nullable', 'numeric', 'between:-90,90'],
            'lng' => ['required_if:order_type,delivery', 'nullable', 'numeric', 'between:-180,180'],
        ]);
        $user = $request->user();
        // Ongkir dihitung ulang di server, bukan dari browser.
        $quote = $data['order_type'] === 'delivery'
            ? app(DeliveryFee::class)->quote((float) $data['lat'], (float) $data['lng'])
            : null;

        $order = DB::transaction(function () use ($data, $user, $quote) {
            // Dikunci supaya klik ganda tidak membuat dua pesanan.
            $cart = $user->carts()->where('status', 'active')->lockForUpdate()->first();
            $summary = $cart ? $this->cart->summarize($cart) : null;

            if (! $summary || $summary['lines']->isEmpty() || ! $summary['all_available']) {
                throw ValidationException::withMessages(['cart' => 'Keranjang kosong atau ada menu yang tidak tersedia.']);
            }

            $delivery = $data['order_type'] === 'delivery';
            $subtotal = $summary['subtotal'];
            $fee = $quote['fee'] ?? 0;
            $tax = round($subtotal * (float) StoreSetting::get('tax_percent', 0) / 100);

            $order = $user->orders()->create([
                'order_number' => 'DL-'.now()->format('ymd').'-'.Str::upper(Str::random(6)),
                'order_type' => $data['order_type'],
                'status' => 'pending',
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'delivery_address' => $delivery ? $data['delivery_address']."\nPeta ({$quote['km']} km): https://maps.google.com/?q={$data['lat']},{$data['lng']}" : null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'delivery_fee' => $fee,
                'tax_amount' => $tax,
                'total_amount' => $subtotal + $fee + $tax,
            ]);

            foreach ($summary['lines'] as $line) {
                $item = $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'unit_price' => $line['unit_price'],
                    'quantity' => $line['item']->quantity,
                    'subtotal' => $line['line_total'],
                    'notes' => $line['item']->notes,
                ]);
                foreach ($line['options'] as $o) {
                    $item->customizations()->create([
                        'customization_option_id' => $o->id,
                        'group_name' => $o->group->name,
                        'option_name' => $o->name,
                        'extra_price' => $o->extra_price,
                    ]);
                }
            }

            $order->payments()->create(['method' => $data['method'], 'amount' => $order->total_amount]);
            $cart->update(['status' => 'checked_out']);

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('status', 'Pesanan berhasil dibuat.');
    }

    public function index(Request $request)
    {
        return view('orders.index', ['orders' => $request->user()->orders()->latest()->paginate(10), 'admin' => false]);
    }

    public function show(Request $request, Order $order)
    {
        $this->allow($request, $order);
        $order->load('items.customizations', 'payments');

        return view('orders.show', compact('order'));
    }

    public function receipt(Request $request, Order $order)
    {
        $this->allow($request, $order);
        $order->load('items.customizations', 'payments');

        return view('orders.receipt', compact('order'));
    }

    public function status(Request $request, Order $order)
    {
        $this->allow($request, $order);
        $pay = $order->payments()->first();

        return response()->json(['key' => $order->status.'|'.$pay?->status.'|'.($pay?->proof_image ? 1 : 0)]);
    }

    public function received(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        abort_unless($order->status === ($order->order_type === 'delivery' ? 'on_delivery' : 'ready'), 422);
        $order->update(['status' => 'completed', 'completed_at' => now()]);

        return back()->with('status', 'Terima kasih, pesanan selesai.');
    }

    public function upload(Request $request, Order $order)
    {
        abort_unless($order->user_id == $request->user()->id, 403);
        $request->validate(['proof' => ['required', 'image', 'max:2048']]);
        $payment = $order->payments()->whereIn('method', ['bank_transfer', 'qris'])->where('status', 'pending')->firstOrFail();
        $payment->update(['proof_image' => $request->file('proof')->store('proofs', 'local')]);

        return back()->with('status', 'Bukti terkirim, menunggu dicek admin.');
    }

    public function proof(Request $request, Order $order)
    {
        $this->allow($request, $order);
        $path = $order->payments()->whereNotNull('proof_image')->value('proof_image');
        abort_unless($path, 404);

        return Storage::disk('local')->response($path);
    }

    public function adminIndex(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);

        return view('orders.index', ['orders' => Order::latest()->paginate(15), 'admin' => true]);
    }

    public function adminUpdate(Request $request, Order $order)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'status' => ['required', 'in:pending,confirmed,preparing,ready,on_delivery,completed,cancelled'],
            'paid' => ['nullable', 'boolean'],
        ]);
        $order->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'completed' ? now() : null,
            'cancelled_at' => $data['status'] === 'cancelled' ? now() : null,
        ]);
        if ($request->boolean('paid')) {
            $order->payments()->where('status', 'pending')->update(['status' => 'paid', 'paid_at' => now()]);
        }

        return back()->with('status', 'Pesanan diperbarui.');
    }

    private function allow(Request $request, Order $order): void
    {
        abort_unless($order->user_id == $request->user()->id || $request->user()->isAdmin(), 403);
    }
}
