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

        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items.product')
                ->where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status === 'paid') {
                return ['ok' => false, 'message' => 'Pesanan yang sudah dibayar lunas tidak dapat dibatalkan langsung.'];
            }

            if ($lockedOrder->order_status !== 'pending') {
                return ['ok' => false, 'message' => 'Pesanan hanya dapat dibatalkan saat masih berstatus Menunggu Konfirmasi.'];
            }

            foreach ($lockedOrder->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', (int) $item->quantity);
                }
            }

            $lockedOrder->update([
                'order_status' => 'cancelled',
            ]);

            return ['ok' => true, 'invoice' => $lockedOrder->invoice_number];
        });

        if (! $result['ok']) {
            return back()->with('error', $result['message']);
        }

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Pesanan ' . $result['invoice'] . ' berhasil dibatalkan dan stok produk telah dikembalikan.');
    }

    public function complete(Request $request, Order $order)
    {
        $order->loadMissing('store');
        $isBuyer = (int) $order->user_id === (int) Auth::id();
        $isSeller = $order->store && (int) $order->store->user_id === (int) Auth::id();

        abort_unless($isBuyer || $isSeller, 403);

        $result = DB::transaction(function () use ($order) {
            $lockedOrder = Order::where('id', $order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->order_status === 'cancelled') {
                return ['type' => 'error', 'message' => 'Pesanan yang dibatalkan tidak dapat ditandai selesai.'];
            }

            if ($lockedOrder->order_status === 'completed') {
                return ['type' => 'info', 'message' => 'Pesanan ini sudah berstatus selesai.'];
            }

            $extraAttributes = [];
            if (Schema::hasColumn('orders', 'completed_at')) {
                $extraAttributes['completed_at'] = now();
            }

            $lockedOrder->update(array_merge([
                'order_status' => 'completed',
            ], $extraAttributes));

            return ['type' => 'success', 'message' => 'Pesanan ' . $lockedOrder->invoice_number . ' telah ditandai selesai / diterima.'];
        });

        return back()->with($result['type'], $result['message']);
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
                DB::transaction(function () use ($order, $extraAttributes) {
                    $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->first();
                    if (! $lockedOrder) {
                        return;
                    }

                    $lockedOrder->update(array_merge([
                        'payment_status' => 'paid',
                        'order_status' => $lockedOrder->order_status === 'pending' ? 'processing' : $lockedOrder->order_status,
                    ], $extraAttributes));
                });
            } elseif (in_array($txStatus, ['expire', 'cancel', 'deny'], true)) {
                DB::transaction(function () use ($order, $extraAttributes, $txStatus) {
                    $lockedOrder = Order::with('items.product')
                        ->where('id', $order->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $lockedOrder || $lockedOrder->payment_status === 'paid') {
                        return;
                    }

                    if ($lockedOrder->order_status !== 'cancelled') {
                        foreach ($lockedOrder->items as $item) {
                            if ($item->product) {
                                $item->product->increment('stock', (int) $item->quantity);
                            }
                        }
                    }

                    $updateData = array_merge([
                        'order_status' => 'cancelled',
                    ], $extraAttributes);

                    if (Schema::hasColumn('orders', 'payment_status')) {
                        $updateData['payment_status'] = $txStatus === 'expire' ? 'expired' : 'failed';
                    }

                    $lockedOrder->update($updateData);
                });
            } elseif (! empty($extraAttributes)) {
                $order->update($extraAttributes);
            }
        } catch (\Throwable $e) {
            // Abaikan error jaringan agar halaman pesanan tetap terbuka normal
        }
    }
}
