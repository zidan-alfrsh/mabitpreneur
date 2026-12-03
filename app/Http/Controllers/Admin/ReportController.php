<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $stores = Store::orderBy('name')->get();
        $orders = (clone $this->filteredOrdersQuery($request))
            ->with(['user', 'store', 'items.product'])
            ->latest()
            ->get();

        $paidOrders = $orders->where('payment_status', 'paid');
        $netRevenue = (int) $paidOrders->sum('grand_total');
        $grossSales = (int) $paidOrders->sum('total_price');
        $shippingTotal = (int) $paidOrders->sum('shipping_cost');
        $paidCount = $paidOrders->count();

        $filters = [
            'store_id' => $request->string('store_id')->toString(),
            'payment_status' => $request->string('payment_status')->toString(),
            'order_status' => $request->string('order_status')->toString(),
            'from_date' => $request->string('from_date')->toString(),
            'to_date' => $request->string('to_date')->toString(),
        ];

        return view('admin.reports.index', compact(
            'stores',
            'orders',
            'netRevenue',
            'grossSales',
            'shippingTotal',
            'paidCount',
            'filters'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $orders = $this->filteredOrdersQuery($request)
            ->with(['user', 'store', 'items.product'])
            ->latest()
            ->get();

        $filename = 'rekap-transaksi-mabitpreneur-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Tanggal',
                'No. Invoice',
                'Toko Mahasiswa',
                'Pembeli',
                'Produk',
                'Status Pembayaran',
                'Status Pesanan',
                'Subtotal Produk (Rp)',
                'Ongkos Kirim (Rp)',
                'Grand Total (Rp)',
            ]);

            foreach ($orders as $order) {
                $itemSummary = $order->items
                    ->map(fn ($item) => ($item->product->name ?? 'Produk') . ' (x' . $item->quantity . ')')
                    ->implode(', ');

                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->invoice_number,
                    $order->store->name ?? '-',
                    $order->user->name ?? '-',
                    $itemSummary,
                    strtoupper($order->payment_status),
                    strtoupper($order->order_status),
                    (int) $order->total_price,
                    (int) $order->shipping_cost,
                    (int) $order->grand_total,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredOrdersQuery(Request $request)
    {
        $query = Order::query();

        if ($request->filled('store_id')) {
            $query->where('store_id', (int) $request->store_id);
        }

        if ($request->filled('payment_status') && in_array($request->payment_status, ['paid', 'unpaid'], true)) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('order_status') && in_array($request->order_status, ['pending', 'processing', 'shipped', 'completed', 'cancelled'], true)) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        return $query;
    }
}