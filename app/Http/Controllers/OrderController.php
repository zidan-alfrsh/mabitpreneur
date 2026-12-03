<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['store', 'items.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_if($order->user_id !== Auth::id(), 403);

        $order->load(['store', 'items.product', 'reviews']);

        return view('orders.show', compact('order'));
    }

    public function complete(Order $order): RedirectResponse
    {
        abort_if($order->user_id !== Auth::id(), 403);

        if ($order->order_status !== 'shipped') {
            return back()->with('error', 'Pesanan hanya bisa diselesaikan setelah dikirim oleh penjual.');
        }

        $order->update(['order_status' => 'completed']);

        return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
    }
}
