<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Store $store, ShippingService $shippingService): View|RedirectResponse
    {
        $items = Cart::with('product')
            ->where('user_id', Auth::id())
            ->whereHas('product', fn ($q) => $q->where('store_id', $store->id)->where('is_active', true))
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tidak ada produk aktif dari toko tersebut di keranjang.');
        }

        $subtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);
        $totalWeight = max(1, $items->sum(fn ($item) => $item->product->weight * $item->quantity));
        $cities = $shippingService->getCities();

        return view('checkout.show', compact('store', 'items', 'subtotal', 'totalWeight', 'cities'));
    }

    public function shippingCost(Request $request, ShippingService $shippingService): JsonResponse
    {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'destination_city_id' => ['required', 'integer'],
            'courier' => ['required', 'string', 'in:pickup,jne,pos,tiki'],
            'weight' => ['required', 'integer', 'min:1'],
        ]);

        $store = Store::findOrFail($validated['store_id']);
        $originCityId = $store->city_id ?? 79; // Default Kabupaten Bogor

        $services = $shippingService->calculateCost(
            $originCityId,
            (int) $validated['destination_city_id'],
            (int) $validated['weight'],
            $validated['courier']
        );

        return response()->json(['services' => $services]);
    }

    public function store(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'destination_city_name' => ['required', 'string', 'max:100'],
            'address_detail' => ['required', 'string', 'max:500'],
            'courier' => ['required', 'string', 'in:pickup,jne,pos,tiki'],
            'shipping_service' => ['required', 'string', 'max:120'],
            'shipping_cost' => ['required', 'numeric', 'min:0'],
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->whereHas('product', fn ($q) => $q->where('store_id', $store->id)->where('is_active', true))
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang untuk toko ini sudah kosong.');
        }

        try {
            $order = DB::transaction(function () use ($validated, $store, $cartItems) {
                $totalPrice = 0;

                foreach ($cartItems as $item) {
                    $product = Product::where('id', $item->product_id)->lockForUpdate()->firstOrFail();

                    if ($product->stock < $item->quantity) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).");
                    }

                    $totalPrice += $product->price * $item->quantity;
                }

                $shippingCost = (float) $validated['shipping_cost'];
                $grandTotal = $totalPrice + $shippingCost;

                $fullAddress = "{$validated['recipient_name']} ({$validated['recipient_phone']}) — {$validated['address_detail']}, {$validated['destination_city_name']}";

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'store_id' => $store->id,
                    'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                    'total_price' => $totalPrice,
                    'shipping_cost' => $shippingCost,
                    'grand_total' => $grandTotal,
                    'courier' => strtoupper($validated['courier']),
                    'shipping_service' => $validated['shipping_service'],
                    'shipping_address' => $fullAddress,
                    'payment_status' => 'unpaid',
                    'order_status' => 'pending',
                ]);

                foreach ($cartItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ]);

                    Product::where('id', $item->product_id)->decrement('stock', $item->quantity);
                    $item->delete();
                }

                return $order;
            });

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan ke pembayaran.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}