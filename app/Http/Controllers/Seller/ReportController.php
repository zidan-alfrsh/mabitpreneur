<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $orders = $this->filteredOrdersQuery($store->id, $request)
            ->with(['user', 'items.product'])
            ->latest()
            ->get();

        $paidOrders = $orders->filter(
            fn(Order $order) => strtolower((string) $order->payment_status) === 'paid'
        );

        $grossSales = (int) $paidOrders->sum('total_price');
        $shippingCollected = (int) $paidOrders->sum('shipping_cost');
        $netRevenue = (int) $paidOrders->sum('grand_total');
        $paidCount = $paidOrders->count();

        $filters = [
            'payment_status' => strtolower(trim($request->string('payment_status')->toString())),
            'order_status' => strtolower(trim($request->string('order_status')->toString())),
            'from_date' => trim($request->string('from_date')->toString()),
            'to_date' => trim($request->string('to_date')->toString()),
        ];

        return view('seller.reports.index', compact(
            'store',
            'orders',
            'grossSales',
            'shippingCollected',
            'netRevenue',
            'paidCount',
            'filters'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();
        $orders = $this->filteredOrdersQuery($store->id, $request)
            ->with(['user', 'items.product'])
            ->latest()
            ->get();

        $filename = 'laporan-penjualan-' . $store->slug . '-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Tanggal',
                'No. Invoice',
                'Pembeli',
                'Produk',
                'Kurir',
                'Status Pembayaran',
                'Status Pesanan',
                'Subtotal Produk (Rp)',
                'Ongkos Kirim (Rp)',
                'Total Pendapatan (Rp)',
            ]);

            foreach ($orders as $order) {
                $itemSummary = $order->items
                    ->map(fn($item) => ($item->product->name ?? 'Produk') . ' (x' . $item->quantity . ')')
                    ->implode(', ');

                fputcsv($handle, [
                    $order->created_at->format('Y-m-d H:i'),
                    $order->invoice_number,
                    $order->user->name ?? '-',
                    $itemSummary,
                    $order->courier . ' - ' . $order->shipping_service,
                    strtoupper((string) $order->payment_status),
                    strtoupper((string) $order->order_status),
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

    private function filteredOrdersQuery(int $storeId, Request $request): Builder
    {
        $paymentStatus = strtolower(trim($request->string('payment_status')->toString()));
        $orderStatus = strtolower(trim($request->string('order_status')->toString()));
        $fromDate = trim($request->string('from_date')->toString());
        $toDate = trim($request->string('to_date')->toString());

        return Order::query()
            ->where('store_id', $storeId)
            ->when(
                in_array($paymentStatus, ['paid', 'unpaid'], true),
                fn(Builder $q) => $q->whereRaw('LOWER(payment_status) = ?', [$paymentStatus])
            )
            ->when(
                in_array($orderStatus, ['pending', 'processing', 'shipped', 'completed', 'cancelled'], true),
                fn(Builder $q) => $q->whereRaw('LOWER(order_status) = ?', [$orderStatus])
            )
            ->when(
                $fromDate !== '',
                fn(Builder $q) => $q->whereDate('created_at', '>=', $fromDate)
            )
            ->when(
                $toDate !== '',
                fn(Builder $q) => $q->whereDate('created_at', '<=', $toDate)
            );
    }
}
