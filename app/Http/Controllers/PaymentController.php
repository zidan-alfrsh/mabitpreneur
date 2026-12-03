<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function createSnapToken(Order $order): JsonResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->payment_status === 'paid') {
            return response()->json(['message' => 'Pesanan ini sudah dibayar.'], 422);
        }

        $serverKey = config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        // Jika MIDTRANS_SERVER_KEY belum diatur di .env, aktifkan mode simulasi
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
            'item_details' => $order->items->map(fn ($item) => [
                'id' => (string) $item->product_id,
                'price' => (int) round($item->price),
                'quantity' => (int) $item->quantity,
                'name' => mb_substr($item->product->name ?? 'Produk', 0, 50),
            ])->push([
                'id' => 'SHIPPING',
                'price' => (int) round($order->shipping_cost),
                'quantity' => 1,
                'name' => 'Ongkos Kirim (' . $order->courier . ')',
            ])->values()->all(),
            'callbacks' => [
                'finish' => route('orders.index'),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post($snapUrl, $payload);

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Gagal terhubung ke Midtrans: ' . ($response->json('error_messages.0') ?? 'Periksa Server Key.'),
            ], 502);
        }

        $snapToken = $response->json('token');
        $order->update(['snap_token' => $snapToken]);

        return response()->json([
            'mode' => 'midtrans',
            'snap_token' => $snapToken,
        ]);
    }

    /**
     * Konfirmasi pembayaran berhasil (dipanggil setelah Snap selesai atau mode simulasi).
     */
    public function markAsPaid(Order $order): JsonResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->payment_status !== 'paid') {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => 'processing',
            ]);
        }

        return response()->json([
            'message' => 'Pembayaran berhasil dikonfirmasi!',
        ]);
    }

    /**
     * Webhook resmi notifikasi transaksi dari server Midtrans (opsional untuk produksi).
     */
    public function notification(Request $request): JsonResponse
    {
        $serverKey = config('services.midtrans.server_key');
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        if ($signatureKey !== $expectedSignature) {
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
            $order->update(['payment_status' => 'expired', 'order_status' => 'cancelled']);
        } elseif (in_array($transactionStatus, ['cancel', 'deny'], true)) {
            $order->update(['payment_status' => 'failed', 'order_status' => 'cancelled']);
        }

        return response()->json(['message' => 'OK']);
    }

    
}