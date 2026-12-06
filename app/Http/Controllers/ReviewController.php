<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Order $order): RedirectResponse
    {
        abort_if((int) $order->user_id !== (int) Auth::id(), 403);

        if ($order->order_status !== 'completed') {
            return back()->with('error', 'Ulasan hanya dapat diberikan setelah pesanan berstatus Selesai.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $productId = (int) $validated['product_id'];

        $isPurchasedInOrder = $order->items()
            ->where('product_id', $productId)
            ->exists();

        abort_if(! $isPurchasedInOrder, 403);

        $cleanComment = isset($validated['comment'])
            ? strip_tags(trim($validated['comment']))
            : null;

        Review::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'order_id' => $order->id,
            ],
            [
                'rating' => (int) $validated['rating'],
                'comment' => $cleanComment !== '' ? $cleanComment : null,
            ]
        );

        return back()->with('success', 'Terima kasih! Ulasan dan rating produk berhasil disimpan.');
    }
}
