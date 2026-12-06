<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Store;
use App\Services\RajaOngkirService;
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
            ->whereHas('product', fn($q) => $q->where('store_id', $store->id)->where('is_active', true))
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tidak ada produk aktif dari toko tersebut di keranjang.');
        }

        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        $totalWeight = max(1, $items->sum(fn($item) => $item->product->weight * $item->quantity));
        $cities = $shippingService->getCities();

        return view('checkout.show', compact('store', 'items', 'subtotal', 'totalWeight', 'cities'));
    }

    public function shippingCost(
        Request $request,
        ShippingService $shippingService,
        RajaOngkirService $rajaOngkirService
    ): JsonResponse {
        $validated = $request->validate([
            'store_id' => ['required', 'exists:stores,id'],
            'destination_city_id' => ['required', 'integer'],
            'courier' => ['required', 'string', 'in:pickup,jne,pos,tiki,jnt,sicepat,anteraja'],
            'weight' => ['required', 'integer', 'min:1'],
        ]);

        $store = Store::findOrFail($validated['store_id']);
        $originId = (string) ($store->city_id ?? $rajaOngkirService->getDefaultOrigin() ?? '79');
        $destinationId = (string) $validated['destination_city_id'];
        $weight = (int) $validated['weight'];
        $courier = strtolower($validated['courier']);

        if ($courier !== 'pickup' && $rajaOngkirService->isConfigured()) {
            $apiResponse = $rajaOngkirService->getCost($originId, $destinationId, $weight, $courier);
            $parsedServices = $this->extractServicesFromRajaOngkir($apiResponse);

            if (! empty($parsedServices)) {
                return response()->json(['services' => $parsedServices]);
            }
        }

        $services = $shippingService->calculateCost(
            (int) $originId,
            (int) $validated['destination_city_id'],
            $weight,
            $courier
        );

        return response()->json(['services' => $services]);
    }

    public function store(Request $request, Store $store): RedirectResponse
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'destination_city_name' => ['required_unless:courier,pickup', 'nullable', 'string', 'max:100'],
            'address_detail' => ['required', 'string', 'max:500'],
            'courier' => ['required', 'string', 'in:pickup,jne,pos,tiki,jnt,sicepat,anteraja'],
            'shipping_service' => ['required', 'string', 'max:120'],
            'shipping_cost' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'payment_method' => ['nullable', 'string', 'in:midtrans,cod'],
        ]);

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->whereHas('product', fn($q) => $q->where('store_id', $store->id)->where('is_active', true))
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

                $recipientName = strip_tags(trim($validated['recipient_name']));
                $recipientPhone = trim($validated['recipient_phone']);
                $addressDetail = strip_tags(trim($validated['address_detail']));
                $cityName = strip_tags(trim((string) ($validated['destination_city_name'] ?? '')));

                $recipientName = strip_tags(trim($validated['recipient_name']));
                $recipientPhone = trim($validated['recipient_phone']);
                $addressDetail = strip_tags(trim($validated['address_detail']));
                $cityName = strip_tags(trim((string) ($validated['destination_city_name'] ?? '')));

                $isPickup = strtolower($validated['courier']) === 'pickup';
                $isCod = $isPickup && ($validated['payment_method'] ?? 'midtrans') === 'cod';
                $shippingCost = $isPickup ? 0 : (float) $validated['shipping_cost'];
                $grandTotal = $totalPrice + $shippingCost;

                $fullAddress = $isPickup
                    ? "{$recipientName} ({$recipientPhone}) — [AMBIL DI KAMPUS] {$addressDetail}"
                    : "{$recipientName} ({$recipientPhone}) — {$addressDetail}, {$cityName}";

                $shippingServiceLabel = $isCod
                    ? 'Ambil di Kampus (COD / Bayar di Tempat)'
                    : $validated['shipping_service'];

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'store_id' => $store->id,
                    'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5)),
                    'total_price' => $totalPrice,
                    'shipping_cost' => $shippingCost,
                    'grand_total' => $grandTotal,
                    'courier' => strtoupper($validated['courier']),
                    'shipping_service' => $shippingServiceLabel,
                    'shipping_address' => $fullAddress,
                    'payment_status' => 'unpaid',
                    'order_status' => $isCod ? 'processing' : 'pending',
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

    /**
     * Normalisasi respons API RajaOngkir ke format layanan yang diharapkan frontend checkout.
     */
    private function extractServicesFromRajaOngkir(?array $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }

        $services = [];

        // Format klasik RajaOngkir: rajaongkir.results[0].costs[]
        $legacyCosts = data_get($payload, 'rajaongkir.results.0.costs', []);
        if (is_array($legacyCosts) && ! empty($legacyCosts)) {
            foreach ($legacyCosts as $costItem) {
                $firstCost = data_get($costItem, 'cost.0');
                if (! is_array($firstCost) || ! isset($firstCost['value'])) {
                    continue;
                }

                $etd = (string) ($firstCost['etd'] ?? '');
                $etdText = $etd !== '' ? " ({$etd} hari)" : '';

                $services[] = [
                    'service' => (string) ($costItem['service'] ?? 'REG'),
                    'description' => (string) ($costItem['description'] ?? 'Layanan Reguler') . $etdText,
                    'cost' => (int) $firstCost['value'],
                    'etd' => $etd,
                ];
            }

            return $services;
        }

        // Format respons data/list bila endpoint mengembalikan array layanan langsung
        $listItems = data_get($payload, 'data', []);
        if (is_array($listItems) && ! empty($listItems)) {
            foreach ($listItems as $item) {
                $costValue = $item['cost'] ?? $item['shipping_cost'] ?? $item['price'] ?? null;
                if (! is_numeric($costValue)) {
                    continue;
                }

                $serviceCode = (string) ($item['service'] ?? $item['service_name'] ?? $item['name'] ?? 'REG');
                $etd = (string) ($item['etd'] ?? '');
                $desc = (string) ($item['description'] ?? $serviceCode) . ($etd !== '' ? " ({$etd} hari)" : '');

                $services[] = [
                    'service' => $serviceCode,
                    'description' => $desc,
                    'cost' => (int) $costValue,
                    'etd' => $etd,
                ];
            }
        }

        return $services;
    }
}
