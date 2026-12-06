<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function createSnapToken(Order $order): JsonResponse
    {
        abort_if((int) $order->user_id !== (int) Auth::id(), 403);

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Pesanan ini sudah dibayar.'], 422);
        }

        if ($order->order_status === 'cancelled') {
            return response()->json(['message' => 'Pesanan yang dibatalkan tidak dapat dibayar.'], 422);
        }

        $serverKey = config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        if (empty($serverKey)) {
            return response()->json([
                'mode' => 'simulation',
                'message' => 'Mode simulasi aktif karena MIDTRANS_SERVER_KEY belum dikonfigurasi.',
            ]);
        }

        if ($order->snap_token) {
            return response()->json([
                'mode' => 'midtrans',
                'snap_token' => $order->snap_token,
            ]);
        }

        $snapUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $order->loadMissing('items.product');

        $payload = [
            'transaction_details' => [
                'order_id' => $order->invoice_number,
                'gross_amount' => (int) round($order->grand_total),
            ],
            'customer_details' => [
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
                'phone' => Auth::user()->phone ?? '',
            ],
            'item_details' => $order->items->map(fn($item) => [
                'id' => (string) $item->product_id,
                'price' => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name' => mb_substr($item->product->name ?? 'Produk', 0, 50),
            ])->push([
                'id' => 'SHIPPING',
                'price' => (int) round($order->shipping_cost),
                'quantity' => 1,
                'name' => mb_substr('Ongkos Kirim (' . $order->courier . ')', 0, 50),
            ])->values()->all(),
            'callbacks' => [
                'finish' => route('orders.index'),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(10)
            ->post($snapUrl, $payload);

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Gagal terhubung ke Midtrans: ' . ($response->json('error_messages.0') ?? 'Periksa Server Key.'),
            ], 502);
        }

        $snapToken = $response->json('token');
        if (empty($snapToken)) {
            return response()->json([
                'message' => 'Token pembayaran tidak diterima dari Midtrans.',
            ], 502);
        }

        $order->update(['snap_token' => $snapToken]);

        return response()->json([
            'mode' => 'midtrans',
            'snap_token' => $snapToken,
        ]);
    }

    /**
     * Konfirmasi pembayaran berhasil (aktif penuh saat mode simulasi; saat Midtrans aktif, sinkronkan status transaksi).
     */
    public function markAsPaid(Order $order): JsonResponse
    {
        abort_if((int) $order->user_id !== (int) Auth::id(), 403);

        if ($order->order_status === 'cancelled') {
            return response()->json(['message' => 'Pesanan yang dibatalkan tidak dapat dibayar.'], 422);
        }

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Pembayaran sudah terkonfirmasi.']);
        }

        $serverKey = config('services.midtrans.server_key');

        if (! empty($serverKey)) {
            $isProduction = (bool) config('services.midtrans.is_production', false);
            $baseUrl = $isProduction
                ? 'https://api.midtrans.com'
                : 'https://api.sandbox.midtrans.com';

            $statusResponse = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(8)
                ->get("{$baseUrl}/v2/{$order->invoice_number}/status");

            if (! $statusResponse->successful()) {
                return response()->json([
                    'message' => 'Status pembayaran belum terverifikasi di Midtrans.',
                ], 422);
            }

            $txStatus = $statusResponse->json('transaction_status');
            $fraudStatus = $statusResponse->json('fraud_status');

            if (! in_array($txStatus, ['settlement', 'capture'], true) || $fraudStatus === 'challenge') {
                return response()->json([
                    'message' => 'Transaksi masih berstatus: ' . ($txStatus ?? 'pending'),
                ], 422);
            }
        }

        $order->update([
            'payment_status' => 'paid',
            'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
        ]);

        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi!',
        ]);
    }

    /**
     * Webhook resmi notifikasi transaksi dari server Midtrans.
     */
    public function notification(Request $request): JsonResponse
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return response()->json(['message' => 'Midtrans not configured'], 503);
        }

        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if (! hash_equals($expectedSignature, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $order = Order::where('invoice_number', $orderId)->first();
        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
            if ($fraudStatus !== 'challenge') {
                $order->update([
                    'payment_status' => 'paid',
                    'order_status' => $order->order_status === 'pending' ? 'processing' : $order->order_status,
                ]);
            }
        } elseif ($transactionStatus === 'expire') {
            $this->cancelOrderAndRestock($order, 'expired');
        } elseif (in_array($transactionStatus, ['cancel', 'deny'], true)) {
            $this->cancelOrderAndRestock($order, 'failed');
        }

        return response()->json(['message' => 'OK']);
    }

    private function cancelOrderAndRestock(Order $order, string $paymentStatus): void
    {
        DB::transaction(function () use ($order, $paymentStatus) {
            $freshOrder = Order::where('id', $order->id)->lockForUpdate()->first();
            if (! $freshOrder || $freshOrder->payment_status === 'paid') {
                return;
            }

            if ($freshOrder->order_status !== 'cancelled') {
                $freshOrder->load('items.product');
                foreach ($freshOrder->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', (int) $item->quantity);
                    }
                }
            }

            $freshOrder->update([
                'payment_status' => $paymentStatus,
                'order_status' => 'cancelled',
            ]);
        });
    }
}
