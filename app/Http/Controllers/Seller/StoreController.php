<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Services\ShippingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StoreController extends Controller
{
    public function edit(ShippingService $shippingService): View
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();
        $cities = $shippingService->getCities();

        return view('seller.store.edit', compact('store', 'cities'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = Store::where('user_id', Auth::id())->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', Rule::unique('stores', 'name')->ignore($store->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'city_id' => ['required', 'integer', 'min:1'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $cleanName = strip_tags(trim($validated['name']));
        $cleanDescription = isset($validated['description'])
            ? strip_tags(trim($validated['description']))
            : null;
        $cleanAddress = strip_tags(trim($validated['address']));

        $slug = $this->resolveUniqueSlug($cleanName, $store);
        $logoPath = $this->resolveLogoPath($request, $store);

        $store->update([
            'name' => $cleanName,
            'slug' => $slug,
            'description' => $cleanDescription !== '' ? $cleanDescription : null,
            'city_id' => (int) $validated['city_id'],
            'address' => $cleanAddress,
            'logo' => $logoPath,
        ]);

        return redirect()->route('seller.store.edit')
            ->with('success', 'Profil toko dan pengaturan pengiriman berhasil disimpan!');
    }

    private function resolveUniqueSlug(string $cleanName, Store $store): string
    {
        if ($cleanName === $store->name) {
            return $store->slug;
        }

        $baseSlug = Str::slug($cleanName);
        $slug = $baseSlug;
        $counter = 1;

        while (Store::where('slug', $slug)->where('id', '!=', $store->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function resolveLogoPath(Request $request, Store $store): ?string
    {
        $logoPath = $store->logo;

        if ($request->boolean('remove_logo') && ! empty($logoPath)) {
            $this->deletePublicFile($logoPath);
            $logoPath = null;
        }

        if ($request->hasFile('logo')) {
            if (! empty($logoPath)) {
                $this->deletePublicFile($logoPath);
            }

            $logoPath = $request->file('logo')->store('stores', 'public');
        }

        return $logoPath;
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
}
