@extends('layouts.app')

@section('title', 'Edit Produk — ' . $product->name . ' — mabitpreneur')

@section('content')
    <style>
        .product-edit-wrapper {
            max-width: 48rem;
            margin: 0 auto;
        }

        .product-edit-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.75rem;
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .product-edit-section {
            padding: 1.5rem 1.75rem;
        }

        @media (min-width: 640px) {
            .product-edit-section {
                padding: 1.85rem 2.25rem;
            }
        }

        .product-input {
            width: 100%;
            padding: 0.7rem 0.95rem;
            border-radius: 0.85rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #18181b;
            font-size: 0.875rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .product-input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        }

        .product-photo-box {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1.1rem;
            padding: 1rem 1.15rem;
            border-radius: 1.15rem;
            border: 1px dashed #cbd5e1;
            background-color: #fafafa;
        }

        .product-photo-preview {
            width: 4.5rem;
            height: 4.5rem;
            min-width: 4.5rem;
            border-radius: 1rem;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
    </style>

    <div class="product-edit-wrapper">
        {{-- Header & Navigasi --}}
        <div style="margin-bottom: 1.4rem;">
            <a href="{{ route('seller.dashboard') }}"
                style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.8125rem; font-weight: 600; color: #52525b; text-decoration: none; margin-bottom: 0.65rem;">
                <span>&larr;</span>
                <span>Kembali ke Dashboard Toko</span>
            </a>

            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                <div>
                    <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                        Edit Produk
                    </h1>
                    <p style="font-size: 0.8rem; color: #71717a; margin: 0.25rem 0 0;">
                        Perbarui informasi, harga, stok, berat, atau foto untuk
                        <strong style="color: #18181b;">{{ $product->name }}</strong>.
                    </p>
                </div>

                <span
                    style="padding: 0.3rem 0.8rem; border-radius: 9999px; background-color: #f4f4f5; color: #52525b; font-size: 0.72rem; font-weight: 700;">
                    {{ $store->name }}
                </span>
            </div>
        </div>

        @if ($errors->any())
            <div
                style="margin-bottom: 1.25rem; padding: 0.9rem 1.15rem; border-radius: 1rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.8rem;">
                <strong style="display: block; margin-bottom: 0.25rem;">Periksa kembali data produk:</strong>
                <ul style="margin: 0; padding-left: 1.15rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            class="product-edit-card">
            @csrf
            @method('PUT')

            <div class="product-edit-section" style="display: flex; flex-direction: column; gap: 1.25rem;">
                <div>
                    <label for="name" class="block text-xs font-bold text-zinc-700 mb-1.5">Nama Produk</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required
                        class="product-input">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category_id" class="block text-xs font-bold text-zinc-700 mb-1.5">Kategori</label>
                        <select id="category_id" name="category_id" required class="product-input">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ (int) old('category_id', $product->category_id) === (int) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="price" class="block text-xs font-bold text-zinc-700 mb-1.5">Harga (Rp)</label>
                        <input type="number" id="price" name="price" min="100" max="100000000" step="1"
                            value="{{ old('price', (int) $product->price) }}" required class="product-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="stock" class="block text-xs font-bold text-zinc-700 mb-1.5">Stok Tersedia</label>
                        <input type="number" id="stock" name="stock" min="0" max="1000000" step="1"
                            value="{{ old('stock', (int) $product->stock) }}" required class="product-input">
                    </div>

                    <div>
                        <label for="weight" class="block text-xs font-bold text-zinc-700 mb-1.5">Berat Produk
                            (gram)</label>
                        <input type="number" id="weight" name="weight" min="1" max="1000000" step="1"
                            value="{{ old('weight', (int) $product->weight) }}" required class="product-input">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold text-zinc-700 mb-1.5">Deskripsi Produk</label>
                    <textarea id="description" name="description" rows="4" required class="product-input" style="resize: vertical;">{{ old('description', $product->description) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold text-zinc-700 mb-1.5">Foto Produk</label>
                    <div class="product-photo-box">
                        <div class="product-photo-preview" id="productPhotoPreviewBox">
                            @if ($product->image)
                                <img id="productPhotoPreviewImg" src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}">
                            @else
                                <img id="productPhotoPreviewImg" src="" alt="{{ $product->name }}"
                                    style="display: none;">
                                <span id="productPhotoInitial" style="font-weight: 800; color: #71717a; font-size: 1.1rem;">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div style="flex: 1; min-width: 12rem;">
                            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp"
                                style="display: block; width: 100%; font-size: 0.78rem; color: #3f3f46; cursor: pointer;">
                            <p style="font-size: 0.7rem; color: #71717a; margin: 0.4rem 0 0;">
                                Format JPG, JPEG, PNG, atau WEBP (maksimal 2 MB).
                                @if ($product->image)
                                    Kosongkan jika tidak ingin mengganti foto saat ini.
                                @else
                                    Pilih foto untuk melengkapi katalog produk.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <div style="padding-top: 0.25rem;">
                    <label
                        style="display: inline-flex; align-items: center; gap: 0.55rem; font-size: 0.8rem; font-weight: 700; color: #27272a; cursor: pointer;">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                            style="width: 1rem; height: 1rem; accent-color: #059669; border-radius: 0.25rem;">
                        <span>Produk aktif dan tampil di katalog toko</span>
                    </label>
                </div>
            </div>

            <div
                style="padding: 1.1rem 1.75rem; background-color: #fafafa; border-top: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: flex-end; gap: 0.65rem;">
                <a href="{{ route('seller.dashboard') }}"
                    style="padding: 0.7rem 1.35rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #52525b; font-size: 0.78rem; font-weight: 700; text-decoration: none;">
                    Batal
                </a>
                <button type="submit"
                    style="padding: 0.72rem 1.5rem; border-radius: 9999px; border: none; font-size: 0.78rem; font-weight: 700; cursor: pointer;"
                    class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('image')?.addEventListener('change', function(e) {
            const file = e.target.files?.[0];
            const previewImg = document.getElementById('productPhotoPreviewImg');
            const initialSpan = document.getElementById('productPhotoInitial');

            if (!file || !previewImg) return;

            const reader = new FileReader();
            reader.onload = function(event) {
                previewImg.src = event.target?.result || '';
                previewImg.style.display = 'block';
                if (initialSpan) {
                    initialSpan.style.display = 'none';
                }
            };
            reader.readAsDataURL(file);
        });
    </script>
@endsection
