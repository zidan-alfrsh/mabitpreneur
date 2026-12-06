<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();
        abort_if((int) $order->store_id !== (int) $store->id, 403);

        $validated = $request->validate([
            'order_status' => ['required', 'string', 'in:processing,shipped,completed'],
            'tracking_number' => ['nullable', 'string', 'max:120'],
        ]);

        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Pesanan hanya dapat diproses/dikirim setelah pembayaran lunas.');
        }

        if ($order->order_status === 'cancelled') {
            return back()->with('error', 'Pesanan yang dibatalkan tidak dapat diperbarui.');
        }

        $trackingNumber = isset($validated['tracking_number'])
            ? strip_tags(trim($validated['tracking_number']))
            : '';

        // Otomatis buatkan kode serah-terima khusus PICKUP jika dikosongkan
        if ($trackingNumber === '' && strtoupper((string) $order->courier) === 'PICKUP' && $validated['order_status'] === 'shipped') {
            $trackingNumber = 'PKP-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4));
        }

        $order->update([
            'order_status' => $validated['order_status'],
            'tracking_number' => $trackingNumber !== '' ? $trackingNumber : $order->tracking_number,
        ]);

        return redirect()
            ->to(route('seller.dashboard') . '#orders')
            ->with('success', 'Status dan nomor resi / catatan pesanan ' . $order->invoice_number . ' berhasil diperbarui.');
    }
}
