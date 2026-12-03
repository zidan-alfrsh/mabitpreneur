@extends('layouts.app')

@section('title', 'Keranjang Belanja — mabitpreneur')

@section('content')
<div class="mb-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900">Keranjang Belanja</h1>
    <p class="text-sm text-zinc-500 mt-1">Periksa kembali jumlah produk sebelum melanjutkan ke pembayaran.</p>
</div>

@if($groupedCarts->isEmpty())
    <div class="bg-white rounded-3xl border border-zinc-200/80 p-14 text-center shadow-xs">
        <p class="text-zinc-500 text-sm mb-5">Keranjang belanja kamu masih kosong.</p>
        <a href="{{ route('home') }}#katalog"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
            Jelajahi Katalog Produk
        </a>
    </div>
@else
    <div class="space-y-8">
        @foreach($groupedCarts as $storeId => $items)
            @php
                $store = $items->first()->product->store;
                $storeSubtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);
                $storeWeight = $items->sum(fn ($item) => $item->product->weight * $item->quantity);
            @endphp

            <div class="bg-white rounded-3xl border border-zinc-200/80 overflow-hidden shadow-xs">
                {{-- Header Toko --}}
                <div class="px-6 py-4 bg-zinc-50/80 border-b border-zinc-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <h2 class="font-bold text-zinc-900 text-sm sm:text-base">{{ $store->name }}</h2>
                    </div>
                    <span class="text-xs text-zinc-500">Total berat: {{ number_format($storeWeight, 0, ',', '.') }} gr</span>
                </div>

                {{-- Daftar Item Toko --}}
                <div class="divide-y divide-zinc-100">
                    @foreach($items as $item)
                        <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 rounded-2xl bg-zinc-100 border border-zinc-200/70 overflow-hidden shrink-0 flex items-center justify-center">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <span class="font-bold text-zinc-400 text-lg">{{ strtoupper(substr($item->product->name, 0, 1)) }}</span>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="font-bold text-zinc-900 text-sm sm:text-base">{{ $item->product->name }}</h3>
                                    <p class="text-xs text-zinc-500 mt-0.5">
                                        Rp {{ number_format($item->product->price, 0, ',', '.') }} &bull; Sisa stok: {{ $item->product->stock }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between sm:justify-end gap-4">
                                {{-- Form Update Jumlah --}}
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                           class="w-16 px-2.5 py-1.5 rounded-xl border border-zinc-300 text-center text-xs font-semibold focus:outline-none focus:border-emerald-600">
                                    <button type="submit"
                                            class="px-3 py-1.5 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-semibold transition cursor-pointer">
                                        Ubah
                                    </button>
                                </form>

                                <span class="font-extrabold text-zinc-900 text-sm min-w-[100px] text-right">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>

                                {{-- Hapus Item --}}
                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus produk"
                                            class="p-2 rounded-full text-zinc-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer Subtotal & Tombol Checkout per Toko --}}
                <div class="px-6 py-4 bg-zinc-50 border-t border-zinc-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="text-xs text-zinc-500 block">Subtotal Toko</span>
                        <span class="text-lg font-extrabold text-emerald-700">Rp {{ number_format($storeSubtotal, 0, ',', '.') }}</span>
                    </div>

                    <button type="button"
                            class="px-6 py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                        Checkout Toko Ini &rarr;
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection