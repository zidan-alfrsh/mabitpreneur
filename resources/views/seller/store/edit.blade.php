@extends('layouts.app')

@section('title', 'Pengaturan Profil Toko — mabitpreneur')

@section('content')
<style>
    .store-edit-wrap {
        max-width: 56rem;
        margin: 0 auto;
    }
    .store-form-input {
        width: 100%;
        padding: 0.72rem 0.95rem;
        border-radius: 0.85rem;
        border: 1px solid #d4d4d8;
        font-size: 0.875rem;
        color: #18181b;
        background-color: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .store-form-input:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .logo-preview-box {
        width: 5.5rem;
        height: 5.5rem;
        min-width: 5.5rem;
        border-radius: 1.35rem;
        background: linear-gradient(135deg, #18181b, #064e3b);
        color: #ffffff;
        font-size: 1.85rem;
        font-weight: 800;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid #e4e4e7;
    }
    .logo-preview-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
</style>

<div class="store-edit-wrap">
    {{-- Header & Navigasi --}}
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem;">
        <div>
            <a href="{{ route('seller.dashboard') }}"
               style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.78rem; font-weight: 600; color: #52525b; text-decoration: none; margin-bottom: 0.55rem;">
                <span>&larr;</span>
                <span>Kembali ke Dashboard Toko</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                Pengaturan Profil Toko
            </h1>
            <p style="font-size: 0.8125rem; color: #71717a; margin: 0.3rem 0 0;">
                Atur identitas toko, logo, dan kota asal pengiriman untuk perhitungan ongkos kirim.
            </p>
        </div>

        @if($store->is_verified)
            <a href="{{ route('stores.show', $store->slug) }}"
               target="_blank"
               style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1.05rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #18181b; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
               class="hover:border-emerald-500 hover:text-emerald-700 transition">
                <span>Lihat Halaman Toko Publik</span>
                <span>&nearr;</span>
            </a>
        @endif
    </div>

    {{-- Validasi Error --}}
    @if($errors->any())
        <div style="margin-bottom: 1.5rem; padding: 1rem 1.25rem; border-radius: 1rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.8125rem;">
            <strong style="display: block; margin-bottom: 0.3rem;">Periksa kembali isian berikut:</strong>
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.store.update') }}" method="POST" enctype="multipart/form-data"
          style="display: flex; flex-direction: column; gap: 1.5rem;">
        @csrf
        @method('PUT')

        {{-- Kartu 1: Logo & Identitas Toko --}}
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
            <div style="padding-bottom: 1rem; margin-bottom: 1.35rem; border-bottom: 1px solid #f4f4f5;">
                <h2 style="font-size: 1rem; font-weight: 800; color: #18181b; margin: 0;">Identitas &amp; Logo Toko</h2>
                <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                    Logo akan tampil di kartu produk, halaman detail produk, dan profil publik toko.
                </p>
            </div>

            {{-- Upload & Live Preview Logo --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1.25rem; padding: 1.1rem; border-radius: 1.25rem; background-color: #fafafa; border: 1px solid #e4e4e7; margin-bottom: 1.35rem;">
                <div class="logo-preview-box" id="logoPreviewContainer">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" id="logoPreviewImg">
                    @else
                        <span id="logoInitialFallback">{{ strtoupper(substr($store->name, 0, 1)) }}</span>
                    @endif
                </div>

                <div style="flex: 1; min-width: 14rem;">
                    <label for="logoInput" style="display: block; font-size: 0.78rem; font-weight: 700; color: #18181b; margin-bottom: 0.4rem;">
                        Unggah Logo Toko
                    </label>
                    <input type="file" name="logo" id="logoInput" accept="image/png,image/jpeg,image/webp"
                           style="font-size: 0.78rem; color: #52525b;">
                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.35rem 0 0;">
                        Format JPG, PNG, atau WEBP (rasio 1:1 disarankan, maksimal 2 MB).
                    </p>

                    @if($store->logo)
                        <label style="display: inline-flex; align-items: center; gap: 0.4rem; margin-top: 0.6rem; font-size: 0.72rem; font-weight: 600; color: #dc2626; cursor: pointer;">
                            <input type="checkbox" name="remove_logo" value="1" style="accent-color: #dc2626;">
                            <span>Hapus logo saat ini (gunakan inisial huruf)</span>
                        </label>
                    @endif
                </div>
            </div>

            {{-- Nama & Deskripsi Toko --}}
            <div style="display: flex; flex-direction: column; gap: 1.15rem;">
                <div>
                    <label for="storeNameInput" class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Toko</label>
                    <input type="text" name="name" id="storeNameInput" value="{{ old('name', $store->name) }}" required class="store-form-input">
                </div>

                <div>
                    <label for="storeDescInput" class="block text-xs font-semibold text-zinc-700 mb-1.5">Deskripsi Singkat Toko</label>
                    <textarea name="description" id="storeDescInput" rows="3"
                              placeholder="Ceritakan produk unggulan, jam operasional, atau layanan pesan antar di sekitar kampus..."
                              class="store-form-input" style="resize: vertical;">{{ old('description', $store->description) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Kartu 2: Lokasi & Kota Asal Pengiriman --}}
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
            <div style="padding-bottom: 1rem; margin-bottom: 1.35rem; border-bottom: 1px solid #f4f4f5;">
                <h2 style="font-size: 1rem; font-weight: 800; color: #18181b; margin: 0;">Lokasi &amp; Asal Pengiriman</h2>
                <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                    Digunakan sebagai titik asal kalkulasi tarif ongkos kirim dan informasi titik temu pembeli.
                </p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 1.15rem;">
                <div>
                    <label for="storeCitySelect" class="block text-xs font-semibold text-zinc-700 mb-1.5">Kota / Kabupaten Asal Pengiriman</label>
                    <select name="city_id" id="storeCitySelect" required class="store-form-input">
                        @foreach($cities as $city)
                            <option value="{{ $city['id'] }}" {{ (int) old('city_id', $store->city_id ?? 79) === (int) $city['id'] ? 'selected' : '' }}>
                                {{ $city['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="storeAddressInput" class="block text-xs font-semibold text-zinc-700 mb-1.5">Alamat Lengkap Toko / Titik Pickup</label>
                    <textarea name="address" id="storeAddressInput" rows="3" required
                              placeholder="Contoh: Kampus Universitas Djuanda / Asrama Bina Tauhid, Jl. Tol Ciawi No. 1, Bogor"
                              class="store-form-input" style="resize: vertical;">{{ old('address', $store->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Tombol Simpan --}}
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: 0.75rem;">
            <a href="{{ route('seller.dashboard') }}"
               style="padding: 0.8rem 1.4rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #52525b; font-size: 0.8125rem; font-weight: 700; text-decoration: none;">
                Batal
            </a>
            <button type="submit"
                    style="padding: 0.85rem 1.75rem; border-radius: 9999px; border: none; font-size: 0.8125rem; font-weight: 700; cursor: pointer;"
                    class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-sm">
                Simpan Perubahan Toko
            </button>
        </div>
    </form>
</div>

<script>
    const logoInput = document.getElementById('logoInput');
    const previewContainer = document.getElementById('logoPreviewContainer');
    const storeNameInput = document.getElementById('storeNameInput');

    if (logoInput && previewContainer) {
        logoInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                previewContainer.innerHTML = `<img src="${ev.target.result}" alt="Preview Logo">`;
            };
            reader.readAsDataURL(file);
        });
    }

    if (storeNameInput && previewContainer) {
        storeNameInput.addEventListener('input', () => {
            const fallback = document.getElementById('logoInitialFallback');
            if (fallback) {
                const text = storeNameInput.value.trim();
                fallback.textContent = text ? text.charAt(0).toUpperCase() : 'T';
            }
        });
    }
</script>
@endsection