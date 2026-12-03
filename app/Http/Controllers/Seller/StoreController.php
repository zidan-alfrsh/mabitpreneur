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
            'name' => ['required', 'string', 'max:100', Rule::unique('stores', 'name')->ignore($store->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'city_id' => ['required', 'integer'],
            'address' => ['required', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        // Perbarui slug hanya jika nama toko berubah
        $slug = $store->slug;
        if ($validated['name'] !== $store->name) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Store::where('slug', $slug)->where('id', '!=', $store->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $logoPath = $store->logo;

        // Hapus logo lama jika user mencentang hapus logo
        if ($request->boolean('remove_logo') && $logoPath) {
            Storage::disk('public')->delete($logoPath);
            $logoPath = null;
        }

        // Upload logo baru jika dipilih
        if ($request->hasFile('logo')) {
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('stores', 'public');
        }

        $store->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'city_id' => (int) $validated['city_id'],
            'address' => $validated['address'],
            'logo' => $logoPath,
        ]);

        return redirect()->route('seller.store.edit')
            ->with('success', 'Profil toko dan pengaturan pengiriman berhasil disimpan!');
    }
}