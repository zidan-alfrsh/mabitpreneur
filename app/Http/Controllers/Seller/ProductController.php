<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    private function getSellerStore(): Store
    {
        return Store::where('user_id', Auth::id())->firstOrFail();
    }

    private function deletePublicFile(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        $cleanPath = ltrim((string) preg_replace('#^/?storage/#', '', $path), '/');

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }

    public function create(): View
    {
        $store = $this->getSellerStore();
        $categories = Category::orderBy('name')->get();

        return view('seller.products.create', compact('store', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $store = $this->getSellerStore();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:100', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'weight' => ['required', 'integer', 'min:1', 'max:1000000'],
            'description' => ['required', 'string', 'min:3', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $cleanName = strip_tags(trim($validated['name']));
        $cleanDescription = strip_tags(trim($validated['description']));

        Product::create([
            'store_id' => $store->id,
            'category_id' => (int) $validated['category_id'],
            'name' => $cleanName,
            'slug' => Str::slug($cleanName) . '-' . Str::lower(Str::random(5)),
            'description' => $cleanDescription,
            'price' => $validated['price'],
            'stock' => (int) $validated['stock'],
            'weight' => (int) $validated['weight'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Produk baru berhasil ditambahkan ke toko.');
    }

    public function edit(Product $product): View
    {
        $store = $this->getSellerStore();
        abort_if((int) $product->store_id !== (int) $store->id, 403);

        $categories = Category::orderBy('name')->get();

        return view('seller.products.edit', compact('store', 'product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $store = $this->getSellerStore();
        abort_if((int) $product->store_id !== (int) $store->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'price' => ['required', 'numeric', 'min:100', 'max:100000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'weight' => ['required', 'integer', 'min:1', 'max:1000000'],
            'description' => ['required', 'string', 'min:3', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = $product->image;

        if ($request->boolean('remove_image') && ! empty($imagePath)) {
            $this->deletePublicFile($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('image')) {
            if (! empty($imagePath)) {
                $this->deletePublicFile($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $cleanName = strip_tags(trim($validated['name']));
        $cleanDescription = strip_tags(trim($validated['description']));

        $product->update([
            'category_id' => (int) $validated['category_id'],
            'name' => $cleanName,
            'slug' => $product->name !== $cleanName
                ? Str::slug($cleanName) . '-' . Str::lower(Str::random(5))
                : $product->slug,
            'description' => $cleanDescription,
            'price' => $validated['price'],
            'stock' => (int) $validated['stock'],
            'weight' => (int) $validated['weight'],
            'image' => $imagePath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $store = $this->getSellerStore();
        abort_if((int) $product->store_id !== (int) $store->id, 403);

        $this->deletePublicFile($product->image);
        $product->delete();

        return redirect()->route('seller.dashboard')
            ->with('success', 'Produk berhasil dihapus dari toko.');
    }
}
