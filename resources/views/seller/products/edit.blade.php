@extends('layouts.app')

@section('title', 'Edit Produk — mabitpreneur')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-zinc-500 hover:text-zinc-900 mb-4 transition">
        &larr; Kembali ke Dashboard Toko
    </a>

    <div class="bg-white p-8 sm:p-10 rounded-3xl border border-zinc-200/80 shadow-xs">
        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 mb-1">Edit Produk</h1>
        <p class="text-sm text-zinc-500 mb-7">Perbarui informasi atau foto untuk <strong>{{ $product->name }}</strong>.</p>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kategori</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Harga (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', (int) $product->price) }}" required min="100" step="100"
                        class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Stok Tersedia</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0"
                        class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Berat Produk (gram)</label>
                    <input type="number" name="weight" value="{{ old('weight', $product->weight) }}" required min="1"
                        class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Deskripsi Produk</label>
                <textarea name="description" rows="4" required
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20">{{ old('description', $product->description) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Ganti Foto Produk (Opsional)</label>
                @if($product->image)
                    <div class="mb-3 flex items-center gap-3">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-xl object-cover border border-zinc-200">
                        <span class="text-xs text-zinc-500">Foto saat ini</span>
                    </div>
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                    class="w-full text-xs text-zinc-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-zinc-100 file:text-zinc-800 hover:file:bg-zinc-200 cursor-pointer">
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="rounded border-zinc-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Produk aktif (tampil di etalase)</span>
                </label>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('seller.dashboard') }}" class="px-5 py-2.5 rounded-full border border-zinc-200 text-xs font-semibold text-zinc-600 hover:bg-zinc-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection