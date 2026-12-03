@extends('layouts.app')

@section('title', 'Dashboard Toko — mabitpreneur')

@section('content')
{{-- Header Toko --}}
<div class="bg-white rounded-3xl border border-zinc-200/80 p-6 sm:p-8 mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
    <div>
        <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900">{{ $store->name }}</h1>
            @if($store->is_verified)
                <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold">
                    Terverifikasi
                </span>
            @else
                <span class="px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold">
                    Menunggu Verifikasi Admin
                </span>
            @endif
        </div>
        <p class="text-sm text-zinc-500">{{ $store->address }}</p>
    </div>

    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem;">
    <a href="{{ route('seller.store.edit') }}"
       style="padding: 0.7rem 1.2rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #18181b; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
       class="hover:border-emerald-500 hover:text-emerald-700 transition">
        Pengaturan Toko
    </a>

    <a href="{{ route('seller.products.create') }}"
       class="inline-flex items-center gap-1.5 px-5 py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition shadow-xs">
        + Tambah Produk
    </a>
</div>
</div>

@if(! $store->is_verified)
    <div class="mb-8 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-amber-800 text-xs sm:text-sm">
        Toko kamu sedang dalam peninjauan Super Admin. Kamu sudah bisa menambahkan produk sekarang, dan produk akan otomatis tampil di katalog publik setelah toko diverifikasi.
    </div>
@endif

{{-- Ringkasan Statistik --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-6 rounded-3xl border border-zinc-200/80">
        <p class="text-xs font-medium text-zinc-500">Total Produk</p>
        <p class="text-3xl font-extrabold text-zinc-900 mt-1">{{ $store->products->count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-zinc-200/80">
        <p class="text-xs font-medium text-zinc-500">Produk Aktif</p>
        <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $store->products->where('is_active', true)->count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-zinc-200/80">
        <p class="text-xs font-medium text-zinc-500">Pesanan Masuk</p>
        <p class="text-3xl font-extrabold text-zinc-900 mt-1">{{ $store->orders->count() }}</p>
    </div>
</div>

{{-- Daftar Produk Toko --}}
<div class="bg-white rounded-3xl border border-zinc-200/80 overflow-hidden shadow-xs">
    <div class="px-6 py-5 border-b border-zinc-100 flex items-center justify-between">
        <h2 class="font-bold text-base text-zinc-900">Katalog Produk Toko</h2>
        <span class="text-xs text-zinc-400">{{ $store->products->count() }} item</span>
    </div>

    <div class="divide-y divide-zinc-100">
        @forelse($store->products as $product)
            <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-zinc-50/60 transition">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-zinc-100 border border-zinc-200/70 overflow-hidden shrink-0 flex items-center justify-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="font-bold text-zinc-400 text-lg">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-zinc-100 text-zinc-700">
                                {{ $product->category->name }}
                            </span>
                            @if(! $product->is_active)
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-red-50 text-red-600">
                                    Nonaktif
                                </span>
                            @endif
                        </div>
                        <h3 class="font-bold text-zinc-900 text-base">{{ $product->name }}</h3>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            Harga: <strong class="text-zinc-800">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                            &bull; Stok: {{ $product->stock }}
                            &bull; Berat: {{ $product->weight }} gr
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2 self-end sm:self-center">
                    <a href="{{ route('seller.products.edit', $product) }}"
                       class="px-4 py-2 rounded-full border border-zinc-200 bg-white hover:bg-zinc-100 text-zinc-700 text-xs font-semibold transition">
                        Edit
                    </a>

                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 rounded-full border border-red-200 bg-red-50/60 hover:bg-red-600 hover:text-white text-red-600 text-xs font-semibold transition cursor-pointer">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-12 text-center">
                <p class="text-sm text-zinc-500 mb-4">Toko kamu belum memiliki produk.</p>
                <a href="{{ route('seller.products.create') }}"
                   class="inline-block px-5 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition">
                    + Tambah Produk Pertama
                </a>
            </div>
        @endforelse
    </div>
</div>
@endsection