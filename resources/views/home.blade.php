@extends('layouts.app')

@section('title', 'mabitpreneur — Marketplace Mahasiswa')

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
        <div class="mp-search-wrap relative w-full md:max-w-sm">
            <svg class="mp-search-icon"
                style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 0.95rem; height: 0.95rem; min-width: 0.95rem; max-width: 0.95rem; color: #71717a; pointer-events: none;"
                fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
            </svg>
            <input type="text" id="catalogSearchInput" placeholder="Cari produk atau toko..." autocomplete="off"
                class="mp-search-input w-full box-border rounded-full border border-zinc-300 bg-white text-zinc-900 text-sm outline-none transition focus:border-emerald-600"
                style="padding: 0.7rem 2.35rem 0.7rem 2.55rem;">
            <button type="button" id="clearSearchBtn" aria-label="Hapus pencarian"
                class="hidden items-center justify-center w-6 h-6 rounded-full bg-zinc-100 hover:bg-zinc-200 text-zinc-600 hover:text-zinc-900 cursor-pointer transition"
                style="position: absolute; right: 0.7rem; top: 50%; transform: translateY(-50%);">
                <svg style="width: 0.8rem; height: 0.8rem;" fill="none" stroke="currentColor" stroke-width="2.4"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Dropdown Kategori (Mobile) --}}
        <div class="relative w-full md:hidden" id="categoryDropdownMobileWrap">
            {{-- Tetap pertahankan elemen select tersembunyi agar skrip filter existing tetap membaca value & event change --}}
            <select id="categorySelectMobile" aria-hidden="true" tabindex="-1" style="display: none;">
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
                aria-controls="categoryDropdownMobileMenu"
                style="width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.7rem 1.05rem; border-radius: 9999px; background-color: #ffffff; border: 1.5px solid #10b981; color: #18181b; font-size: 13px; font-weight: 700; cursor: pointer; box-shadow: 0 1px 2px rgba(0,0,0,0.03);">
                <span id="categoryDropdownMobileLabel"
                    style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    Semua Kategori ({{ $products->count() }})
                </span>
                <svg id="categoryDropdownMobileChevron"
                    style="width: 1rem; height: 1rem; color: #52525b; flex-shrink: 0; transition: transform 0.15s ease;"
                    fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div id="categoryDropdownMobileMenu"
                style="display: none; position: absolute; left: 0; right: 0; margin-top: 0.45rem; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.15rem; box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.12), 0 4px 10px -4px rgba(0, 0, 0, 0.06); padding: 0.35rem; z-index: 60;">
                <button type="button" data-category-value="all"
                    data-category-label="Semua Kategori ({{ $products->count() }})" class="mp-cat-option is-active"
                    style="width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.6rem 0.85rem; border-radius: 0.8rem; border: none; background-color: #ecfdf5; color: #047857; font-size: 12.5px; font-weight: 700; text-align: left; cursor: pointer;">
                    <span>Semua Kategori ({{ $products->count() }})</span>
                    <span class="mp-cat-check" style="color: #059669; font-size: 12px;">&#10003;</span>
                </button>

                @foreach ($categories as $category)
                    @php
                        $activeCategoryCount = $products->where('category_id', $category->id)->count();
                        $optionText = $category->name . ' (' . $activeCategoryCount . ')';
                    @endphp
                    @if ($activeCategoryCount > 0)
                        <button type="button" data-category-value="{{ $category->id }}"
                            data-category-label="{{ $optionText }}" class="mp-cat-option"
                            style="width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; padding: 0.6rem 0.85rem; border-radius: 0.8rem; border: none; background-color: transparent; color: #3f3f46; font-size: 12.5px; font-weight: 600; text-align: left; cursor: pointer;">
                            <span>{{ $optionText }}</span>
                            <span class="mp-cat-check"
                                style="display: none; color: #059669; font-size: 12px;">&#10003;</span>
                        </button>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Pills Kategori (Desktop) --}}
        <div id="categoryFilterBar" class="hidden md:flex flex-wrap items-center gap-2">
            <button type="button" data-category="all"
                class="category-pill is-active inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-zinc-900 text-white border border-zinc-900 text-xs font-bold cursor-pointer transition">
                <span>Semua Produk</span>
                <span
                    class="pill-count px-1.5 py-0.5 rounded-full bg-white/15 text-zinc-200 text-[11px] font-bold">{{ $products->count() }}</span>
            </button>

            @foreach ($categories as $category)
                @php
                    $activeCategoryCount = $products->where('category_id', $category->id)->count();
                @endphp
                @if ($activeCategoryCount > 0)
                    <button type="button" data-category="{{ $category->id }}"
                        class="category-pill inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white text-zinc-700 border border-zinc-200 hover:border-emerald-300 hover:bg-emerald-50/60 hover:text-emerald-800 text-xs font-semibold cursor-pointer transition">
                        <span>{{ $category->name }}</span>
                        <span
                            class="pill-count px-1.5 py-0.5 rounded-full bg-zinc-100 text-zinc-600 text-[11px] font-bold">{{ $activeCategoryCount }}</span>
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

    <script>
        // 1. Filter Kategori & Pencarian Katalog
        let selectedCategory = 'all';
        const categoryPills = document.querySelectorAll('.category-pill');
        const categorySelectMobile = document.getElementById('categorySelectMobile');
        const productCards = document.querySelectorAll('.product-card');
        const searchInput = document.getElementById('catalogSearchInput');
        const clearSearchBtn = document.getElementById('clearSearchBtn');
        const emptyFilterState = document.getElementById('emptyFilterState');
        const resetFilterBtn = document.getElementById('resetFilterBtn');

        // Custom Dropdown Kategori (Mobile)
        const mobileCatWrap = document.getElementById('categoryDropdownMobileWrap');
        const mobileCatBtn = document.getElementById('categoryDropdownMobileBtn');
        const mobileCatMenu = document.getElementById('categoryDropdownMobileMenu');
        const mobileCatLabel = document.getElementById('categoryDropdownMobileLabel');
        const mobileCatChevron = document.getElementById('categoryDropdownMobileChevron');
        const mobileCatOptions = mobileCatMenu ? Array.from(mobileCatMenu.querySelectorAll('.mp-cat-option')) : [];

        function setMobileCatMenuOpen(open) {
            if (!mobileCatMenu || !mobileCatBtn) return;
            mobileCatMenu.style.display = open ? 'block' : 'none';
            mobileCatBtn.setAttribute('aria-expanded', String(open));
            if (mobileCatChevron) {
                mobileCatChevron.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
            }
        }

        function syncMobileCategoryDropdown(val) {
            const matched = mobileCatOptions.find((opt) => opt.dataset.categoryValue === String(val));
            if (matched && mobileCatLabel) {
                mobileCatLabel.textContent = matched.dataset.categoryLabel || matched.textContent.trim();
            }

            mobileCatOptions.forEach((opt) => {
                const isSelected = opt.dataset.categoryValue === String(val);
                const check = opt.querySelector('.mp-cat-check');
                if (isSelected) {
                    opt.style.backgroundColor = '#ecfdf5';
                    opt.style.color = '#047857';
                    opt.style.fontWeight = '700';
                    if (check) check.style.display = 'inline';
                } else {
                    opt.style.backgroundColor = 'transparent';
                    opt.style.color = '#3f3f46';
                    opt.style.fontWeight = '600';
                    if (check) check.style.display = 'none';
                }
            });
        }

        function syncCategoryControls() {
            categoryPills.forEach((pill) => {
                const isActive = pill.dataset.category === selectedCategory;
                const countSpan = pill.querySelector('.pill-count');

                pill.classList.toggle('is-active', isActive);

                if (isActive) {
                    pill.style.backgroundColor = '#18181b';
                    pill.style.color = '#ffffff';
                    pill.style.borderColor = '#18181b';
                    pill.style.fontWeight = '700';
                    if (countSpan) {
                        countSpan.style.backgroundColor = 'rgba(255,255,255,0.16)';
                        countSpan.style.color = '#e4e4e7';
                    }
                } else {
                    pill.style.backgroundColor = '#ffffff';
                    pill.style.color = '#3f3f46';
                    pill.style.borderColor = '#e4e4e7';
                    pill.style.fontWeight = '600';
                    if (countSpan) {
                        countSpan.style.backgroundColor = '#f4f4f5';
                        countSpan.style.color = '#71717a';
                    }
                }
            });

            if (categorySelectMobile && categorySelectMobile.value !== selectedCategory) {
                categorySelectMobile.value = selectedCategory;
            }

            syncMobileCategoryDropdown(selectedCategory);
        }

        function syncSearchClearButton() {
            if (!clearSearchBtn || !searchInput) return;
            const hasKeyword = searchInput.value.trim().length > 0;
            clearSearchBtn.classList.toggle('hidden', !hasKeyword);
            clearSearchBtn.classList.toggle('flex', hasKeyword);
        }

        function applyCatalogFilter() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            syncSearchClearButton();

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
                const isEmpty = visibleCount === 0;
                emptyFilterState.classList.toggle('hidden', !isEmpty);
                emptyFilterState.classList.toggle('block', isEmpty);
            }
        }

        if (mobileCatBtn && mobileCatMenu) {
            mobileCatBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = mobileCatMenu.style.display === 'block';
                setMobileCatMenuOpen(!isOpen);
            });

            mobileCatOptions.forEach((opt) => {
                opt.addEventListener('mouseenter', () => {
                    if (opt.dataset.categoryValue !== selectedCategory) {
                        opt.style.backgroundColor = '#f4f4f5';
                    }
                });
                opt.addEventListener('mouseleave', () => {
                    if (opt.dataset.categoryValue !== selectedCategory) {
                        opt.style.backgroundColor = 'transparent';
                    }
                });
                opt.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const val = opt.dataset.categoryValue;
                    selectedCategory = val;

                    if (categorySelectMobile) {
                        categorySelectMobile.value = val;
                    }

                    syncCategoryControls();
                    applyCatalogFilter();
                    setMobileCatMenuOpen(false);
                });
            });

            document.addEventListener('click', (e) => {
                if (mobileCatWrap && !mobileCatWrap.contains(e.target)) {
                    setMobileCatMenuOpen(false);
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    setMobileCatMenuOpen(false);
                }
            });
        }

        categoryPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                selectedCategory = pill.dataset.category;
                syncCategoryControls();
                applyCatalogFilter();
            });
        });

        if (categorySelectMobile) {
            categorySelectMobile.addEventListener('change', () => {
                selectedCategory = categorySelectMobile.value;
                syncCategoryControls();
                applyCatalogFilter();
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', applyCatalogFilter);
        }

        if (clearSearchBtn && searchInput) {
            clearSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                searchInput.focus();
                applyCatalogFilter();
            });
        }

        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', () => {
                selectedCategory = 'all';
                if (searchInput) searchInput.value = '';
                syncCategoryControls();
                applyCatalogFilter();
            });
        }

        // 2. Tambah ke Keranjang via AJAX (Tanpa Scroll ke Atas)
        function updateCartBadges(count) {
            if (count === undefined || count === null) return;

            const badges = document.querySelectorAll(
                '#cartCountBadge, #mobileCartCountBadge, [data-cart-badge]'
            );

            badges.forEach((badge) => {
                badge.textContent = count;
                badge.classList.remove('hidden', 'invisible', 'opacity-0');
                if (badge.style.display === 'none') {
                    badge.style.display = 'inline-flex';
                }
                badge.style.visibility = 'visible';
                badge.style.opacity = '1';
            });
        }

        document.querySelectorAll('.add-to-cart-form').forEach((form) => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const button = form.querySelector('button[type="submit"]');
                const originalHtml = button.innerHTML;
                button.disabled = true;
                button.innerHTML =
                    '<span style="font-size:0.75rem;font-weight:700;line-height:1;">…</span>';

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

                    const nextCount = data.cart_count ?? data.count ?? data.total_items;
                    if (nextCount !== undefined && typeof window.updateCartBadge === 'function') {
                        window.updateCartBadge(nextCount);
                    } else if (typeof window.updateCartBadge === 'function') {
                        const badge = document.getElementById('mobileCartCountBadge') || document
                            .getElementById('cartCountBadge');
                        const current = parseInt(badge?.textContent?.trim() || '0', 10) || 0;
                        window.updateCartBadge(current + 1);
                    }

                    window.showToast && window.showToast(data.message);
                } catch (error) {
                    window.showToast && window.showToast(
                        'Terjadi kesalahan koneksi. Silakan coba lagi.', true);
                } finally {
                    button.disabled = false;
                    button.innerHTML = originalHtml;
                }
            });
        });
    </script>
@endsection
