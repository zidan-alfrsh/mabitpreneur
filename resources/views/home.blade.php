@extends('layouts.app')

@section('title', 'mabitpreneur — Marketplace Mahasiswa')

@push('styles')
    @vite('resources/css/pages/home.css')
@endpush

@section('content')
    {{-- Hero Section --}}
    <div
        class="relative overflow-hidden rounded-3xl bg-linear-to-br from-zinc-900 via-zinc-900 to-emerald-950 text-white p-6 sm:p-12 mb-9 shadow-lg">
        <div
            class="absolute top-0 right-0 sm:-top-24 sm:-right-24 w-36 h-36 sm:w-80 sm:h-80 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none">
        </div>
        <div
            class="absolute bottom-0 left-1/3 sm:-bottom-24 w-32 h-32 sm:w-72 sm:h-72 bg-teal-500/10 rounded-full blur-3xl pointer-events-none">
        </div>

        <div class="relative z-10 max-w-2xl">
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-2.5 sm:mb-4">
                Temukan &amp; Dukung Karya Terbaik Mahasiswa.
            </h1>
            <p class="text-zinc-300 text-xs sm:text-base leading-relaxed mb-5 sm:mb-7">
                Jelajahi pilihan kuliner, fashion, buku, dan produk kreatif lokal yang dikelola langsung oleh wirausaha muda
                mabitpreneur.
            </p>
            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                <a href="#katalog"
                    class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-full bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-bold text-xs sm:text-sm transition shadow-md">
                    Mulai Belanja
                </a>
                @guest
                    <a href="{{ route('register') }}"
                        class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold text-xs sm:text-sm backdrop-blur-xs border border-white/15 transition">
                        Buka Toko Gratis
                    </a>
                @endguest
            </div>
        </div>
    </div>

    {{-- Pencarian Cepat & Filter Kategori --}}
    <div id="katalog" class="mp-filter-bar flex flex-col gap-4 mb-9">
        {{-- Pencarian Cepat --}}
        <div class="mp-search-wrap w-full md:max-w-sm">
            <svg class="mp-search-icon" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="text" id="catalogSearchInput" placeholder="Cari produk atau toko..." autocomplete="off"
                class="mp-search-input w-full box-border rounded-full border border-zinc-300 bg-white text-zinc-900 text-sm outline-none transition focus:border-emerald-600">
            <button type="button" id="clearSearchBtn" aria-label="Hapus pencarian"
                class="mp-search-clear-btn hidden items-center justify-center w-6 h-6 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-600 hover:text-zinc-900 cursor-pointer transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Dropdown Kategori (Mobile) --}}
        <div class="relative w-full md:hidden" id="categoryDropdownMobileWrap">
            <select id="categorySelectMobile" aria-hidden="true" tabindex="-1" class="hidden">
                <option value="all" selected>Semua Kategori ({{ $products->count() }})</option>
                @foreach ($categories as $category)
                    @php
                        $activeCategoryCount = $products->where('category_id', $category->id)->count();
                    @endphp
                    @if ($activeCategoryCount > 0)
                        <option value="{{ $category->id }}">
                            {{ $category->name }} ({{ $activeCategoryCount }})
                        </option>
                    @endif
                @endforeach
            </select>

            <button type="button" id="categoryDropdownMobileBtn" aria-expanded="false"
                aria-controls="categoryDropdownMobileMenu" class="mp-cat-mobile-btn">
                <span id="categoryDropdownMobileLabel" class="mp-cat-mobile-label">
                    Semua Kategori ({{ $products->count() }})
                </span>
                <svg id="categoryDropdownMobileChevron" class="mp-cat-mobile-chevron" fill="none" stroke="currentColor"
                    stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div id="categoryDropdownMobileMenu" class="mp-cat-mobile-menu">
                <button type="button" data-category-value="all"
                    data-category-label="Semua Kategori ({{ $products->count() }})" class="mp-cat-option is-active">
                    <span>Semua Kategori ({{ $products->count() }})</span>
                    <span class="mp-cat-check">&#10003;</span>
                </button>

                @foreach ($categories as $category)
                    @php
                        $activeCategoryCount = $products->where('category_id', $category->id)->count();
                        $optionText = $category->name . ' (' . $activeCategoryCount . ')';
                    @endphp
                    @if ($activeCategoryCount > 0)
                        <button type="button" data-category-value="{{ $category->id }}"
                            data-category-label="{{ $optionText }}" class="mp-cat-option">
                            <span>{{ $optionText }}</span>
                            <span class="mp-cat-check">&#10003;</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Pills Kategori (Desktop) --}}
        <div id="categoryFilterBar" class="hidden md:flex flex-wrap items-center gap-2">
            <button type="button" data-category="all"
                class="category-pill is-active inline-flex items-center gap-1.5 px-4 py-2 rounded-full border text-xs cursor-pointer transition">
                <span>Semua Produk</span>
                <span class="pill-count px-1.5 py-0.5 rounded-full text-[11px] font-bold">{{ $products->count() }}</span>
            </button>

            @foreach ($categories as $category)
                @php
                    $activeCategoryCount = $products->where('category_id', $category->id)->count();
                @endphp
                @if ($activeCategoryCount > 0)
                    <button type="button" data-category="{{ $category->id }}"
                        class="category-pill inline-flex items-center gap-1.5 px-4 py-2 rounded-full border hover:border-emerald-300 hover:bg-emerald-50/60 hover:text-emerald-800 text-xs cursor-pointer transition">
                        <span>{{ $category->name }}</span>
                        <span
                            class="pill-count px-1.5 py-0.5 rounded-full text-[11px] font-bold">{{ $activeCategoryCount }}</span>
                    </button>
                @endif
            @endforeach
        </div>
    </div>

    {{-- Grid Produk --}}
    <div id="productGrid" class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-7">
        @forelse($products as $product)
            <div class="product-card group bg-white rounded-2xl sm:rounded-3xl border border-zinc-200/80 overflow-hidden flex flex-col justify-between hover:-translate-y-1 hover:shadow-xl hover:shadow-zinc-200/50 transition-all duration-300"
                data-category="{{ $product->category_id }}"
                data-search="{{ strtolower($product->name . ' ' . $product->store->name . ' ' . $product->category->name) }}">
                <div>
                    {{-- Thumbnail Produk --}}
                    <a href="{{ route('products.show', $product) }}"
                        class="relative aspect-square sm:aspect-16/10 bg-linear-to-br from-zinc-100 to-emerald-50/70 overflow-hidden flex items-center justify-center border-b border-zinc-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="text-center p-3 sm:p-4">
                                <div
                                    class="w-9 h-9 sm:w-11 sm:h-11 mx-auto mb-1.5 sm:mb-2 rounded-xl sm:rounded-2xl bg-white shadow-xs border border-zinc-200/60 flex items-center justify-center text-emerald-600 font-bold text-sm sm:text-base">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                                <span class="text-[10px] sm:text-[11px] font-medium text-zinc-400">Foto belum
                                    tersedia</span>
                            </div>
                        @endif

                        <span
                            class="absolute top-2 left-2 sm:top-3.5 sm:left-3.5 bg-white/90 backdrop-blur-xs text-zinc-800 text-[9px] sm:text-[11px] font-semibold px-2 py-0.5 sm:px-3 sm:py-1 rounded-full shadow-xs border border-zinc-200/60 max-w-[58%] truncate">
                            {{ $product->category->name }}
                        </span>
                        <span
                            class="absolute top-2 right-2 sm:top-3.5 sm:right-3.5 bg-zinc-900/75 backdrop-blur-xs text-white text-[9px] sm:text-[11px] font-medium px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full shrink-0">
                            Stok {{ $product->stock }}
                        </span>
                    </a>

                    {{-- Detail Produk --}}
                    <div class="p-3 sm:p-6 pb-2.5 sm:pb-4">
                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            class="inline-flex items-center gap-1.5 text-[10px] sm:text-xs text-zinc-500 hover:text-emerald-700 mb-1 sm:mb-2 transition max-w-full">
                            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-500 shrink-0"></span>
                            <span
                                class="font-medium text-zinc-700 hover:text-emerald-700 truncate">{{ $product->store->name }}</span>
                        </a>

                        <a href="{{ route('products.show', $product) }}" class="block">
                            <h2
                                class="font-bold text-xs sm:text-lg text-zinc-900 leading-snug sm:mb-2 line-clamp-2 group-hover:text-emerald-700 transition">
                                {{ $product->name }}
                            </h2>
                        </a>

                        <p class="hidden sm:block text-sm text-zinc-500 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                {{-- Harga di Kiri --}}
                <div
                    class="px-3 py-2.5 sm:px-6 sm:py-4 bg-zinc-50/70 border-t border-zinc-100 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <span class="font-extrabold text-emerald-600 text-base sm:text-2xl block truncate leading-tight">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>

                    @auth
                        @if (auth()->user()->isCustomer() && $product->stock <= 0)
                            <span class="px-2 py-1 rounded-full bg-zinc-200 text-zinc-500 text-[10px] font-semibold shrink-0">
                                Habis
                            </span>
                        @endif
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-2 sm:col-span-3 bg-white rounded-3xl border border-zinc-200/80 p-14 text-center">
                <p class="text-zinc-500 text-sm">Belum ada produk yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    {{-- Empty State Saat Filter / Pencarian Tidak Ditemukan --}}
    <div id="emptyFilterState" class="hidden bg-white border border-zinc-200 rounded-3xl py-12 px-6 text-center">
        <p class="text-sm font-bold text-zinc-900 mb-1">Produk tidak ditemukan</p>
        <p class="text-xs text-zinc-500 mb-4">Coba pilih kategori lain atau ubah kata kunci pencarianmu.</p>
        <button type="button" id="resetFilterBtn"
            class="px-5 py-2.5 rounded-full bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-bold cursor-pointer transition">
            Tampilkan Semua Produk
        </button>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush
