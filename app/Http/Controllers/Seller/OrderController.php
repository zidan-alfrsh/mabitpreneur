<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        abort_if($order->store_id !== $store->id, 403);

        if ($order->payment_status !== 'paid') {
            return back()->with('error', 'Pesanan belum dibayar oleh pembeli.');
        }

        $validated = $request->validate([
            'order_status' => ['required', 'in:processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validated['order_status'] === 'shipped' && empty($validated['tracking_number']) && $order->courier !== 'PICKUP') {
            return back()->with('error', 'Masukkan nomor resi pengiriman terlebih dahulu.');
        }

        $order->update([
            'order_status' => $validated['order_status'],
            'tracking_number' => $validated['tracking_number'] ?? $order->tracking_number,
        ]);

        return back()->with('success', "Status pesanan {$order->invoice_number} berhasil diperbarui.");
    }
}