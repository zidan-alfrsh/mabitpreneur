@extends('layouts.app')

@section('title', 'mabitpreneur — Marketplace Mahasiswa')

@section('content')
    {{-- Hero Section --}}
    <div
        class="relative overflow-hidden rounded-3xl bg-linear-to-br from-zinc-900 via-zinc-900 to-emerald-950 text-white p-8 sm:p-12 mb-10 shadow-lg">
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-emerald-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 left-1/3 w-72 h-72 bg-teal-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl">
            <span
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-emerald-300 text-xs font-medium mb-4">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                marketplace kreatif mahasiswa
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight mb-4">
                Temukan & Dukung Karya Terbaik Mahasiswa.
            </h1>
            <p class="text-zinc-300 text-sm sm:text-base leading-relaxed mb-7">
                Jelajahi pilihan kuliner, fashion, buku, dan produk kreatif lokal yang dikelola langsung oleh wirausaha muda
                mabitpreneur.
            </p>
            <div class="flex flex-wrap items-center gap-3">
                <a href="#katalog"
                    class="px-6 py-3 rounded-full bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-bold text-sm transition shadow-md">
                    Mulai Belanja
                </a>
                @guest
                    <a href="{{ route('register') }}"
                        class="px-6 py-3 rounded-full bg-white/10 hover:bg-white/20 text-white font-semibold text-sm backdrop-blur-xs border border-white/15 transition">
                        Buka Toko Gratis
                    </a>
                @endguest
            </div>
        </div>
    </div>

    {{-- Filter Kategori & Kolom Pencarian --}}
    <div id="katalog"
        style="scroll-margin-top: 6rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem;">
        <div id="categoryFilterBar" style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <button type="button" data-category="all" class="category-pill"
                style="padding: 0.55rem 1.05rem; border-radius: 9999px; background-color: #18181b; color: #ffffff; border: 1px solid #18181b; font-size: 0.75rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;">
                Semua Produk ({{ $products->count() }})
            </button>

            @foreach ($categories as $category)
                @php
                    $activeCategoryCount = $products->where('category_id', $category->id)->count();
                @endphp
                @if ($activeCategoryCount > 0)
                    <button type="button" data-category="{{ $category->id }}" class="category-pill"
                        style="padding: 0.55rem 1.05rem; border-radius: 9999px; background-color: #ffffff; color: #3f3f46; border: 1px solid #e4e4e7; font-size: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.15s ease;">
                        <span>{{ $category->name }}</span>
                        <span class="pill-count"
                            style="color: #a1a1aa; margin-left: 0.25rem;">{{ $activeCategoryCount }}</span>
                    </button>
                @endif
            @endforeach
        </div>

        {{-- Pencarian Cepat --}}
        <div style="position: relative; width: 100%; max-width: 17rem;">
            <svg style="position: absolute; left: 0.9rem; top: 50%; transform: translateY(-50%); width: 0.95rem; height: 0.95rem; color: #a1a1aa; pointer-events: none;"
                fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="text" id="catalogSearchInput" placeholder="Cari produk atau toko..."
                style="width: 100%; padding: 0.55rem 1rem 0.55rem 2.35rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; font-size: 0.75rem; color: #18181b; outline: none;">
        </div>
    </div>

    {{-- Grid Produk --}}
    <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse($products as $product)
            <div class="product-card group bg-white rounded-3xl border border-zinc-200/80 overflow-hidden flex flex-col justify-between hover:-translate-y-1 hover:shadow-xl hover:shadow-zinc-200/50 transition-all duration-300"
                data-category="{{ $product->category_id }}"
                data-search="{{ strtolower($product->name . ' ' . $product->store->name . ' ' . $product->category->name) }}">
                <div>
                    {{-- Thumbnail Produk (Klik ke Detail Produk) --}}
                    <a href="{{ route('products.show', $product) }}"
                        class="relative aspect-16/10 bg-linear-to-br from-zinc-100 to-emerald-50/70 overflow-hidden flex items-center justify-center border-b border-zinc-100">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="text-center p-4">
                                <div
                                    class="w-11 h-11 mx-auto mb-2 rounded-2xl bg-white shadow-xs border border-zinc-200/60 flex items-center justify-center text-emerald-600 font-bold text-base">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                                <span class="text-[11px] font-medium text-zinc-400">Foto belum tersedia</span>
                            </div>
                        @endif

                        <span
                            class="absolute top-3.5 left-3.5 bg-white/90 backdrop-blur-xs text-zinc-800 text-[11px] font-semibold px-3 py-1 rounded-full shadow-xs border border-zinc-200/60">
                            {{ $product->category->name }}
                        </span>
                        <span
                            class="absolute top-3.5 right-3.5 bg-zinc-900/75 backdrop-blur-xs text-white text-[11px] font-medium px-2.5 py-1 rounded-full">
                            Stok {{ $product->stock }}
                        </span>
                    </a>

                    {{-- Detail Produk --}}
                    <div class="p-6 pb-4">
                        {{-- Klik Nama Toko ke Profil Toko Publik --}}
                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            class="inline-flex items-center gap-1.5 text-xs text-zinc-500 hover:text-emerald-700 mb-2 transition">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span
                                class="font-medium text-zinc-700 hover:text-emerald-700">{{ $product->store->name }}</span>
                        </a>

                        <a href="{{ route('products.show', $product) }}" class="block">
                            <h2
                                class="font-bold text-lg text-zinc-900 leading-snug mb-2 group-hover:text-emerald-700 transition">
                                {{ $product->name }}
                            </h2>
                        </a>

                        <p class="text-sm text-zinc-500 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                {{-- Harga & Tombol Aksi --}}
                <div class="px-6 py-4 bg-zinc-50/70 border-t border-zinc-100 flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] text-zinc-400 font-medium">Harga</span>
                        <span class="font-extrabold text-zinc-900 text-lg">Rp
                            {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    @auth
                        @if (auth()->user()->isCustomer())
                            @if ($product->stock > 0)
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <button type="submit"
                                        class="px-4 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-xs cursor-pointer active:scale-95">
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <span class="px-4 py-2.5 rounded-full bg-zinc-200 text-zinc-500 text-xs font-semibold">
                                    Stok Habis
                                </span>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="px-4 py-2.5 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-semibold transition">
                            Beli Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-3xl border border-zinc-200/80 p-14 text-center">
                <p class="text-zinc-500 text-sm">Belum ada produk yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    {{-- Empty State Saat Filter / Pencarian Tidak Ditemukan --}}
    <div id="emptyFilterState"
        style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; padding: 3.5rem 1.5rem; text-align: center;">
        <p style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0 0 0.35rem;">Produk tidak ditemukan</p>
        <p style="font-size: 0.75rem; color: #71717a; margin: 0 0 1.15rem;">Coba pilih kategori lain atau ubah kata kunci
            pencarianmu.</p>
        <button type="button" id="resetFilterBtn"
            style="padding: 0.6rem 1.25rem; border-radius: 9999px; border: none; background-color: #18181b; color: #ffffff; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
            Tampilkan Semua Produk
        </button>
    </div>

    <script>
        // 1. Filter Kategori & Pencarian Katalog
        let selectedCategory = 'all';
        const categoryPills = document.querySelectorAll('.category-pill');
        const productCards = document.querySelectorAll('.product-card');
        const searchInput = document.getElementById('catalogSearchInput');
        const emptyFilterState = document.getElementById('emptyFilterState');
        const resetFilterBtn = document.getElementById('resetFilterBtn');

        function updatePillStyles() {
            categoryPills.forEach((pill) => {
                const isActive = pill.dataset.category === selectedCategory;
                const countSpan = pill.querySelector('.pill-count');

                if (isActive) {
                    pill.style.backgroundColor = '#18181b';
                    pill.style.color = '#ffffff';
                    pill.style.borderColor = '#18181b';
                    pill.style.fontWeight = '700';
                    if (countSpan) countSpan.style.color = '#a1a1aa';
                } else {
                    pill.style.backgroundColor = '#ffffff';
                    pill.style.color = '#3f3f46';
                    pill.style.borderColor = '#e4e4e7';
                    pill.style.fontWeight = '600';
                    if (countSpan) countSpan.style.color = '#a1a1aa';
                }
            });
        }

        function applyCatalogFilter() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            productCards.forEach((card) => {
                const matchCategory = selectedCategory === 'all' || card.dataset.category === selectedCategory;
                const matchKeyword = !keyword || (card.dataset.search || '').includes(keyword);

                if (matchCategory && matchKeyword) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (emptyFilterState && productCards.length > 0) {
                emptyFilterState.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        categoryPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                selectedCategory = pill.dataset.category;
                updatePillStyles();
                applyCatalogFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyCatalogFilter);
        }

        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', () => {
                selectedCategory = 'all';
                if (searchInput) searchInput.value = '';
                updatePillStyles();
                applyCatalogFilter();
            });
        }

        // 2. Tambah ke Keranjang via AJAX (Tanpa Scroll ke Atas)
        document.querySelectorAll('.add-to-cart-form').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const button = form.querySelector('button[type="submit"]');
                const originalText = button.textContent.trim();
                button.disabled = true;
                button.textContent = 'Menambahkan...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json',
                        },
                        body: new FormData(form),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        window.showToast && window.showToast(data.message ||
                            'Gagal menambahkan produk.', true);
                        return;
                    }

                    const badge = document.getElementById('cartCountBadge');
                    if (badge && data.cart_count !== undefined) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                    }

                    window.showToast && window.showToast(data.message);
                } catch (error) {
                    window.showToast && window.showToast(
                        'Terjadi kesalahan koneksi. Silakan coba lagi.', true);
                } finally {
                    button.disabled = false;
                    button.textContent = originalText;
                }
            });
        });
    </script>
@endsection
