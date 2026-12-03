@extends('layouts.app')

@section('title', 'Dashboard Toko — Mabitpreneur')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">{{ $store->name }}</h1>
        <p class="text-sm text-slate-500">{{ $store->address }}</p>
    </div>

    <div>
        @if($store->is_verified)
            <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-semibold">Toko Terverifikasi</span>
        @else
            <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Menunggu Verifikasi Super Admin</span>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Produk Toko</p>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $store->products->count() }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl border border-slate-200">
        <p class="text-sm text-slate-500">Total Pesanan Masuk</p>
        <p class="text-3xl font-bold text-slate-900 mt-1">{{ $store->orders->count() }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h2 class="font-bold text-slate-900">Daftar Produk Anda</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse($store->products as $product)
            <div class="px-6 py-4 flex items-center justify-between text-sm">
                <div>
                    <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                    <p class="text-slate-500">Stok: {{ $product->stock }} &bull; Berat: {{ $product->weight }} gr</p>
                </div>
                <span class="font-bold text-emerald-700">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
            </div>
        @empty
            <p class="p-6 text-sm text-slate-500">Belum ada produk di toko ini.</p>
        @endforelse
    </div>
</div>
@endsection