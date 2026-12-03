@extends('layouts.app')

@section('title', $store->name . ' — Toko Mahasiswa mabitpreneur')

@section('content')
<div style="max-width: 76rem; margin: 0 auto;">
    {{-- Navigasi Kembali --}}
    <div style="margin-bottom: 1.25rem;">
        <a href="{{ route('home') }}"
           style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.78rem; font-weight: 600; color: #52525b; text-decoration: none;">
            <span>&larr;</span>
            <span>Kembali ke Katalog Utama</span>
        </a>
    </div>

    {{-- Header Profil Toko --}}
    <div style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; overflow: hidden; box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04); margin-bottom: 2rem;">
        {{-- Banner Atas --}}
        <div style="height: 6.5rem; background: linear-gradient(120deg, #18181b 0%, #064e3b 65%, #10b981 100%);"></div>

        {{-- Area Informasi Toko (Sepenuhnya di Latar Putih) --}}
        <div style="padding: 0 1.75rem 1.75rem;">
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem; padding-top: 1.15rem;">
                {{-- Avatar & Identitas Toko --}}
                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 1.1rem;">
                    <div style="width: 5.25rem; height: 5.25rem; margin-top: -3.25rem; border-radius: 1.35rem; background: #18181b; border: 4px solid #ffffff; color: #ffffff; font-size: 1.75rem; font-weight: 800; display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: 0 8px 18px -4px rgba(0,0,0,0.14); flex-shrink: 0;">
                        @if($store->logo)
                            <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <span>{{ strtoupper(substr($store->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <div>
                        <div style="display: flex; align-items: center; gap: 0.55rem; flex-wrap: wrap;">
                            <h1 style="font-size: 1.45rem; font-weight: 800; color: #18181b; margin: 0; line-height: 1.2; letter-spacing: -0.015em;">
                                {{ $store->name }}
                            </h1>
                            <span style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background-color: #10b981;"></span>
                                Toko Terverifikasi
                            </span>
                        </div>
                        <p style="font-size: 0.78rem; color: #71717a; margin: 0.35rem 0 0;">
                            Dikelola oleh <strong style="color: #3f3f46;">{{ $store->user->name }}</strong>
                            <span style="margin: 0 0.4rem; color: #d4d4d8;">&bull;</span>
                            Bergabung {{ $store->created_at->format('M Y') }}
                        </p>
                    </div>
                </div>

                {{-- Statistik Toko --}}
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="padding: 0.65rem 1.15rem; border-radius: 1rem; background-color: #fafafa; border: 1px solid #e4e4e7; text-align: center; min-width: 5.5rem;">
                        <span style="display: block; font-size: 1.15rem; font-weight: 800; color: #18181b; line-height: 1.15;">{{ $products->count() }}</span>
                        <span style="font-size: 0.68rem; color: #71717a; font-weight: 600;">Produk Aktif</span>
                    </div>
                    <div style="padding: 0.65rem 1.15rem; border-radius: 1rem; background-color: #fafafa; border: 1px solid #e4e4e7; text-align: center; min-width: 5.5rem;">
                        <span style="display: block; font-size: 1.15rem; font-weight: 800; color: #059669; line-height: 1.15;">{{ $storeCategories->count() }}</span>
                        <span style="font-size: 0.68rem; color: #71717a; font-weight: 600;">Kategori</span>
                    </div>
                </div>
            </div>

            {{-- Deskripsi & Alamat Toko --}}
            @if($store->description || $store->address)
                <div style="margin-top: 1.35rem; padding-top: 1.25rem; border-top: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                    @if($store->description)
                        <p style="font-size: 0.8125rem; color: #52525b; line-height: 1.6; margin: 0; max-width: 44rem;">
                            {{ $store->description }}
                        </p>
                    @endif
                    @if($store->address)
                        <div style="font-size: 0.75rem; color: #71717a; background-color: #fafafa; border: 1px solid #e4e4e7; padding: 0.55rem 0.95rem; border-radius: 0.85rem;">
                            <strong style="color: #3f3f46;">Lokasi Toko:</strong> {{ $store->address }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Filter Kategori & Pencarian Produk Toko --}}
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem;">
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            <button type="button" data-category="all" class="store-cat-pill"
                    style="padding: 0.5rem 1rem; border-radius: 9999px; background-color: #18181b; color: #ffffff; border: 1px solid #18181b; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
                Semua Etalase ({{ $products->count() }})
            </button>

            @foreach($storeCategories as $cat)
                <button type="button" data-category="{{ $cat->id }}" class="store-cat-pill"
                        style="padding: 0.5rem 1rem; border-radius: 9999px; background-color: #ffffff; color: #3f3f46; border: 1px solid #e4e4e7; font-size: 0.75rem; font-weight: 600; cursor: pointer;">
                    {{ $cat->name }} ({{ $products->where('category_id', $cat->id)->count() }})
                </button>
            @endforeach
        </div>

        <input type="text" id="storeProductSearch" placeholder="Cari di toko {{ $store->name }}..."
               style="padding: 0.55rem 1rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; font-size: 0.75rem; color: #18181b; outline: none; min-width: 15rem;">
    </div>

    {{-- Grid Produk Toko --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
        @forelse($products as $product)
            <div class="store-product-card group bg-white rounded-3xl border border-zinc-200/80 overflow-hidden flex flex-col justify-between hover:-translate-y-1 hover:shadow-xl hover:shadow-zinc-200/50 transition-all duration-300"
                 data-category="{{ $product->category_id }}"
                 data-search="{{ strtolower($product->name . ' ' . $product->category->name) }}">
                <div>
                    <a href="{{ route('products.show', $product) }}" class="relative aspect-16/10 bg-linear-to-br from-zinc-100 to-emerald-50/70 overflow-hidden flex items-center justify-center border-b border-zinc-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="text-center p-4">
                                <div class="w-11 h-11 mx-auto mb-2 rounded-2xl bg-white shadow-xs border border-zinc-200/60 flex items-center justify-center text-emerald-600 font-bold text-base">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                                <span class="text-[11px] font-medium text-zinc-400">Foto belum tersedia</span>
                            </div>
                        @endif

                        <span class="absolute top-3.5 left-3.5 bg-white/90 backdrop-blur-xs text-zinc-800 text-[11px] font-semibold px-3 py-1 rounded-full shadow-xs border border-zinc-200/60">
                            {{ $product->category->name }}
                        </span>
                        <span class="absolute top-3.5 right-3.5 bg-zinc-900/75 backdrop-blur-xs text-white text-[11px] font-medium px-2.5 py-1 rounded-full">
                            Stok {{ $product->stock }}
                        </span>
                    </a>

                    <div class="p-6 pb-4">
                        <a href="{{ route('products.show', $product) }}" class="block">
                            <h2 class="font-bold text-lg text-zinc-900 leading-snug mb-2 group-hover:text-emerald-700 transition">
                                {{ $product->name }}
                            </h2>
                        </a>
                        <p class="text-sm text-zinc-500 line-clamp-2 leading-relaxed">
                            {{ $product->description }}
                        </p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-zinc-50/70 border-t border-zinc-100 flex items-center justify-between">
                    <div>
                        <span class="block text-[11px] text-zinc-400 font-medium">Harga</span>
                        <span class="font-extrabold text-zinc-900 text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    @auth
                        @if(auth()->user()->isCustomer())
                            @if($product->stock > 0)
                                <form action="{{ route('cart.store', $product) }}" method="POST" class="add-to-cart-form">
                                    @csrf
                                    <button type="submit" class="px-4 py-2.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-xs cursor-pointer active:scale-95">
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
                        <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-semibold transition">
                            Beli Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-3xl border border-zinc-200/80 p-14 text-center">
                <p class="text-zinc-500 text-sm">Toko ini belum memiliki produk aktif.</p>
            </div>
        @endforelse
    </div>

    {{-- Empty State Pencarian Toko --}}
    <div id="emptyStoreFilterState"
         style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; padding: 3rem 1.5rem; text-align: center;">
        <p style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0 0 0.3rem;">Produk tidak ditemukan di toko ini</p>
        <p style="font-size: 0.75rem; color: #71717a; margin: 0;">Coba pilih kategori lain atau ubah kata kunci pencarian.</p>
    </div>
</div>

<script>
    let activeStoreCat = 'all';
    const storeCatPills = document.querySelectorAll('.store-cat-pill');
    const storeProductCards = document.querySelectorAll('.store-product-card');
    const storeSearchInput = document.getElementById('storeProductSearch');
    const emptyStoreFilterState = document.getElementById('emptyStoreFilterState');

    function filterStoreCatalog() {
        const keyword = (storeSearchInput ? storeSearchInput.value : '').trim().toLowerCase();
        let visible = 0;

        storeCatPills.forEach((pill) => {
            const selected = pill.dataset.category === activeStoreCat;
            pill.style.backgroundColor = selected ? '#18181b' : '#ffffff';
            pill.style.color = selected ? '#ffffff' : '#3f3f46';
            pill.style.borderColor = selected ? '#18181b' : '#e4e4e7';
            pill.style.fontWeight = selected ? '700' : '600';
        });

        storeProductCards.forEach((card) => {
            const matchCat = activeStoreCat === 'all' || card.dataset.category === activeStoreCat;
            const matchKey = !keyword || (card.dataset.search || '').includes(keyword);
            if (matchCat && matchKey) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyStoreFilterState && storeProductCards.length > 0) {
            emptyStoreFilterState.style.display = visible === 0 ? 'block' : 'none';
        }
    }

    storeCatPills.forEach((pill) => {
        pill.addEventListener('click', () => {
            activeStoreCat = pill.dataset.category;
            filterStoreCatalog();
        });
    });

    if (storeSearchInput) {
        storeSearchInput.addEventListener('input', filterStoreCatalog);
    }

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
                    window.showToast && window.showToast(data.message || 'Gagal menambahkan produk.', true);
                    return;
                }

                const badge = document.getElementById('cartCountBadge');
                if (badge && data.cart_count !== undefined) {
                    badge.textContent = data.cart_count;
                    badge.classList.remove('hidden');
                }
                window.showToast && window.showToast(data.message);
            } catch (err) {
                window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
            } finally {
                button.disabled = false;
                button.textContent = originalText;
            }
        });
    });
</script>
@endsection