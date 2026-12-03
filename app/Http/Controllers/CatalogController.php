<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function showProduct(Product $product): View
    {
        abort_if(! $product->is_active, 404);
        abort_if(! $product->store || ! $product->store->is_verified, 404);

        $product->load([
            'category',
            'store.user',
            'reviews' => fn ($q) => $q->with('user')->latest(),
        ]);
        $product->loadCount('reviews')->loadAvg('reviews', 'rating');

        $product->store->loadCount([
            'products' => fn ($q) => $q->where('is_active', true),
        ]);

        $otherProducts = Product::with(['category', 'store'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('store_id', $product->store_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'otherProducts'));
    }

    public function showStore(Store $store): View
    {
        abort_if(! $store->is_verified, 404);

        $store->load('user');

        $products = Product::with(['category', 'store'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->where('store_id', $store->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        $storeCategories = $products
            ->pluck('category')
            ->filter()
            ->unique('id')
            ->values();

        return view('stores.show', compact('store', 'products', 'storeCategories'));
    }
}