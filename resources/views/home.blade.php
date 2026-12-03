@extends('layouts.app')

@section('title', 'Mabitpreneur — Marketplace Mahasiswa Bina Tauhid')

@section('content')
<div class="bg-emerald-700 text-white rounded-2xl p-8 mb-8">
    <h1 class="text-3xl font-bold mb-2">Dukung Karya & Usaha Mahasiswa Bina Tauhid</h1>
    <p class="text-emerald-100 max-w-2xl text-sm sm:text-base">
        Temukan beragam produk kuliner, fashion, buku, dan kebutuhan harian langsung dari mahasiswa wirausaha Mabitpreneur.
    </p>
</div>

<div class="flex flex-wrap gap-2 mb-6">
    @foreach($categories as $category)
        <span class="px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-sm font-medium text-slate-700">
            {{ $category->name }} ({{ $category->products_count }})
        </span>
    @endforeach
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($products as $product)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between shadow-sm">
            <div class="p-5">
                <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                    <span class="bg-emerald-50 text-emerald-700 font-medium px-2.5 py-0.5 rounded-md">
                        {{ $product->category->name }}
                    </span>
                    <span>Stok: {{ $product->stock }}</span>
                </div>
                <h2 class="font-bold text-lg text-slate-900 mb-1">{{ $product->name }}</h2>
                <p class="text-xs text-slate-500 mb-3">Toko: <strong class="text-slate-700">{{ $product->store->name }}</strong></p>
                <p class="text-sm text-slate-600 line-clamp-2 mb-4">{{ $product->description }}</p>
            </div>

            <div class="px-5 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                <span class="font-bold text-emerald-700 text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>

                @auth
                    @if(auth()->user()->isCustomer())
                        <button type="button" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-medium transition">
                            + Keranjang
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium transition">
                        Login untuk Beli
                    </a>
                @endauth
            </div>
        </div>
    @empty
        <p class="text-slate-500 col-span-3 text-center py-12">Belum ada produk yang tersedia.</p>
    @endforelse
</div>
@endsection