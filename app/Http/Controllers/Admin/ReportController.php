<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\PointTransaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /** @return array{0: Carbon, 1: Carbon} */
    private function range(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from') ? Carbon::parse($request->input('from')) : today()->subDays(29);
        $to = $request->filled('to') ? Carbon::parse($request->input('to')) : today();

        return [$from->startOfDay(), $to->startOfDay()];
    }

    public function index(Request $request)
    {
        [$from, $to] = $this->range($request);
        $f = $from->toDateString();
        $t = $to->toDateString();

        $inRange = fn ($q, string $col = 'created_at') => $q->whereDate($col, '>=', $f)->whereDate($col, '<=', $t);

        $orders = $inRange(Order::query());
        $valid = (clone $orders)->where('status', '!=', 'cancelled');

        $validCount = (clone $valid)->count();
        $revenue = (float) (clone $valid)->sum('total_amount');

        $summary = [
            'orders' => (clone $orders)->count(),
            'completed' => (clone $orders)->where('status', 'completed')->count(),
            'cancelled' => (clone $orders)->where('status', 'cancelled')->count(),
            'revenue' => $revenue,
            'discount' => (float) (clone $valid)->sum('discount_amount'),
            'average' => $validCount > 0 ? $revenue / $validCount : 0,
            'customers' => (clone $valid)->distinct('user_id')->count('user_id'),
            'paid' => (float) Payment::where('status', 'paid')
                ->whereHas('order', fn ($q) => $inRange($q))->sum('amount'),
        ];

        $byStatus = (clone $orders)->selectRaw('status, COUNT(*) as total, SUM(total_amount) as amount')
            ->groupBy('status')->get();

        $byType = (clone $valid)->selectRaw('order_type, COUNT(*) as total, SUM(total_amount) as amount')
            ->groupBy('order_type')->get();

        $byPayment = Payment::query()
            ->join('orders', 'orders.id', '=', 'payments.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereDate('orders.created_at', '>=', $f)->whereDate('orders.created_at', '<=', $t)
            ->selectRaw('payments.method, payments.status, COUNT(*) as total, SUM(payments.amount) as amount')
            ->groupBy('payments.method', 'payments.status')->get();

        $daily = (clone $valid)->selectRaw('DATE(created_at) as day, COUNT(*) as total, SUM(total_amount) as amount')
            ->groupBy('day')->orderByDesc('day')->get();

        $topProducts = OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereDate('orders.created_at', '>=', $f)->whereDate('orders.created_at', '<=', $t)
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as qty, SUM(order_items.subtotal) as amount')
            ->groupBy('order_items.product_name')->orderByDesc('qty')->limit(10)->get();

        $points = [
            'earned' => (int) $inRange(PointTransaction::where('type', 'earn'))->sum('points'),
            'redeemed' => abs((int) $inRange(PointTransaction::where('type', 'redeem'))->sum('points')),
        ];

        return view('admin.report.index', compact(
            'f', 't', 'summary', 'byStatus', 'byType', 'byPayment', 'daily', 'topProducts', 'points'
        ));
    }

    /** Unduh seluruh pesanan pada rentang tanggal sebagai CSV (bisa dibuka di Excel). */
    public function export(Request $request): StreamedResponse
    {
        [$from, $to] = $this->range($request);
        $filename = 'rekap-pesanan-'.$from->toDateString().'_sd_'.$to->toDateString().'.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8 dengan benar

            fputcsv($out, [
                'No Pesanan', 'Waktu', 'Pelanggan', 'Email', 'Telepon', 'Jenis', 'Status',
                'Metode Bayar', 'Status Bayar', 'Subtotal', 'Diskon', 'Ongkir', 'Pajak', 'Total',
                'Kode Promo', 'Alamat', 'Catatan',
            ]);

            Order::with(['user', 'payments', 'promotion'])
                ->whereDate('created_at', '>=', $from->toDateString())
                ->whereDate('created_at', '<=', $to->toDateString())
                ->chunkById(500, function ($orders) use ($out) {
                    foreach ($orders as $o) {
                        $p = $o->payments->first();
                        fputcsv($out, [
                            $o->order_number,
                            $o->created_at->format('Y-m-d H:i:s'),
                            $this->csvSafe($o->recipient_name),
                            $this->csvSafe($o->user->email ?? ''),
                            $this->csvSafe($o->recipient_phone),
                            $o->typeLabel(),
                            $o->statusLabel(),
                            $p?->methodLabel(),
                            $p?->statusLabel(),
                            $o->subtotal, $o->discount_amount, $o->delivery_fee, $o->tax_amount, $o->total_amount,
                            $o->promotion->code ?? '',
                            $this->csvSafe($o->delivery_address ?? ''),
                            $this->csvSafe($o->notes ?? ''),
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Cegah "CSV injection": teks buatan user yang diawali = + - @ bisa dibaca Excel sebagai rumus. */
    private function csvSafe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
