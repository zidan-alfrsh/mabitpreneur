<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['store', 'items.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        foreach ($orders as $order) {
            if ($order->payment_status !== 'paid' && $order->order_status !== 'cancelled') {
                $this->syncMidtransStatus($order);
                $order->refresh();
            }
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->loadMissing('store');
        $isBuyer = (int) $order->user_id === (int) Auth::id();
        $isSeller = $order->store && (int) $order->store->user_id === (int) Auth::id();

        abort_unless($isBuyer || $isSeller, 403);

        if ($order->payment_status !== 'paid' && $order->order_status !== 'cancelled') {
            $this->syncMidtransStatus($order);
            $order->refresh();
        }

        $order->load(['store', 'items.product', 'reviews']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        abort_if((int) $order->user_id !== (int) Auth::id(), 403);

        if ($order->order_status !== 'pending') {
            return back()->with('error', 'Pesanan hanya dapat dibatalkan saat masih berstatus Menunggu Konfirmasi.');
        }

        if ($order->payment_status === 'paid') {
            return back()->with('error', 'Pesanan yang sudah dibayar lunas tidak dapat dibatalkan langsung.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items.product');

            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', (int) $item->quantity);
                }
            }

            $order->update([
                'order_status' => 'cancelled',
            ]);
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan ' . $order->invoice_number . ' berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    public function complete(Request $request, Order $order)
    {
        $order->loadMissing('store');
        $isBuyer = (int) $order->user_id === (int) Auth::id();
        $isSeller = $order->store && (int) $order->store->user_id === (int) Auth::id();

        abort_unless($isBuyer || $isSeller, 403);

        if ($order->order_status === 'cancelled') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak dapat ditandai selesai.');
        }

        if ($order->order_status === 'completed') {
            return back()->with('info', 'Pesanan ini sudah berstatus selesai.');
        }

        $extraAttributes = [];
        if (Schema::hasColumn('orders', 'completed_at')) {
            $extraAttributes['completed_at'] = now();
        }

        $order->update(array_merge([
            'order_status' => 'completed',
        ], $extraAttributes));

        return back()->with('success', 'Pesanan ' . $order->invoice_number . ' telah ditandai selesai / diterima.');
    }

    private function syncMidtransStatus(Order $order): void
    {
        $serverKey = config('services.midtrans.server_key');
        if (empty($serverKey) || empty($order->invoice_number)) {
            return;
        }

        $isProduction = (bool) config('services.midtrans.is_production', false);
        $baseUrl = $isProduction
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(5)
                ->get("{$baseUrl}/v2/{$order->invoice_number}/status");

            if (! $response->successful()) {
                return;
            }

            $txStatus = $response->json('transaction_status');
            $fraudStatus = $response->json('fraud_status');
            $paymentType = $response->json('payment_type');

            $extraAttributes = [];
            if (! empty($paymentType) && Schema::hasColumn('orders', 'payment_method')) {
                $extraAttributes['payment_method'] = strtoupper((string) $paymentType);
            } elseif (! empty($paymentType) && Schema::hasColumn('orders', 'payment_type')) {
                $extraAttributes['payment_type'] = (string) $paymentType;
            }

            if (in_array($txStatus, ['settlement', 'capture'], true) && $fraudStatus !== 'challenge') {
                $order->update(array_merge([
                    'payment_status' => 'paid',
                    'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                ], $extraAttributes));
            } elseif (in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
                $order->update(array_merge([
                    'order_status' => 'cancelled',
                ], $extraAttributes));
            } elseif (! empty($extraAttributes)) {
                $order->update($extraAttributes);
            }
        } catch (\Throwable $e) {
            // Abaikan error jaringan agar halaman pesanan tetap terbuka normal
        }
    }
}
