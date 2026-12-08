<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    private function activeCartQuantity(int $userId): int
    {
        return (int) Cart::where('user_id', $userId)
            ->whereHas('product', fn($q) => $q->where('is_active', true))
            ->sum('quantity');
    }

    public function index(): View
    {
        $carts = Cart::with(['product.store', 'product.category'])
            ->where('user_id', Auth::id())
            ->whereHas('product', fn($q) => $q->where('is_active', true))
            ->get();

        $groupedCarts = $carts->groupBy(fn($item) => $item->product->store_id);

        return view('cart.index', compact('carts', 'groupedCarts'));
    }

    public function store(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        if (! $product->is_active || ! $product->store->is_verified) {
            $message = 'Produk ini sedang tidak tersedia.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        if ($product->stock < 1) {
            $message = 'Stok produk sudah habis.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        $quantity = max(1, (int) $request->input('quantity', 1));

        $cartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQuantity = ($cartItem ? $cartItem->quantity : 0) + $quantity;

        if ($newQuantity > $product->stock) {
            $message = "Stok tidak mencukupi. Maksimal pembelian {$product->stock} item.";

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('error', $message);
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        $cartCount = $this->activeCartQuantity((int) Auth::id());
        $successMessage = "{$product->name} ditambahkan ke keranjang.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $successMessage,
                'cart_count' => $cartCount,
            ]);
        }

        return back()->with('success', $successMessage);
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($validated['quantity'] > $cart->product->stock) {
            return back()->with('error', "Stok tersedia hanya {$cart->product->stock} item.");
        }

        $cart->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Jumlah barang berhasil diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        abort_if($cart->user_id !== Auth::id(), 403);

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
