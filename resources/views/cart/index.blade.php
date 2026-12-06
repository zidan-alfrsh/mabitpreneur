@extends('layouts.app')

@section('title', 'Keranjang Belanja — mabitpreneur')

@section('content')
    @php
        $rawGroups = $groupedCarts ?? ($cartsByStore ?? null);
        $cartGroups =
            $rawGroups !== null ? $rawGroups : ($carts ?? collect())->groupBy(fn($item) => $item->product->store_id);
    @endphp

    <div class="cart-wrap">
        {{-- Header Halaman Ringkas --}}
        <div
            style="margin-bottom: 0.75rem; display: flex; align-items: center; justify-content: space-between; gap: 0.6rem;">
            <div style="display: flex; align-items: flex-start; gap: 0.5rem; min-width: 0;">
                <a href="{{ route('home') }}" id="cartBackBtn" title="Kembali" aria-label="Kembali"
                    style="display: inline-flex; align-items: center; justify-content: center; width: 1.75rem; height: 1.75rem; margin-top: 0.1rem; border: none; background: transparent; color: #18181b; text-decoration: none; flex-shrink: 0; border-radius: 0.45rem;"
                    class="hover:bg-zinc-100 hover:text-emerald-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                    </svg>
                </a>

                <div style="min-width: 0;">
                    <h1 class="text-lg sm:text-2xl font-extrabold tracking-tight text-zinc-900"
                        style="margin: 0; line-height: 1.2;">
                        Keranjang <span style="color: #059669;">Belanja</span>
                    </h1>
                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.2rem 0 0; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                        class="sm:text-xs">
                        Periksa kembali jumlah produk sebelum melanjutkan ke pembayaran.
                    </p>
                </div>
            </div>
        </div>

        @if ($cartGroups->isEmpty())
            {{-- Empty State Keranjang --}}
            <div
                style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.5rem; padding: 3rem 1.25rem; text-align: center;">
                <p style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0 0 0.35rem;">
                    Keranjang belanjamu masih kosong
                </p>
                <p style="font-size: 0.78rem; color: #71717a; margin: 0 0 1.35rem;">
                    Jelajahi produk kreatif dan kuliner mahasiswa di katalog utama.
                </p>
                <a href="{{ route('home') }}"
                    style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.7rem 1.4rem; border-radius: 9999px; text-decoration: none; font-size: 0.78rem; font-weight: 700;"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white transition">
                    <span>Mulai Belanja</span>
                    <span>&rarr;</span>
                </a>
            </div>
        @else
            <div style="display: flex; flex-direction: column; gap: 0.9rem;">
                @foreach ($cartGroups as $storeId => $items)
                    @php
                        $firstItem = $items->first();
                        $store = $firstItem->product->store;
                        $storeSubtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
                        $totalWeight = $items->sum(fn($item) => ($item->product->weight ?? 0) * $item->quantity);
                    @endphp

                    <div class="cart-store-card" data-store-card data-checkout-url="{{ route('checkout.show', $store) }}"
                        data-store-name="{{ $store->name }}">
                        {{-- Header Toko --}}
                        <div class="cart-store-header">
                            <label
                                style="display: inline-flex; align-items: center; gap: 0.45rem; min-width: 0; cursor: pointer; margin: 0;">
                                <input type="checkbox" class="mp-checkbox store-select-all" checked
                                    aria-label="Pilih semua produk di {{ $store->name }}">
                                <a href="{{ route('stores.show', $store->slug) }}"
                                    style="display: inline-flex; align-items: center; gap: 0.4rem; text-decoration: none; min-width: 0;">
                                    <span
                                        style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981; flex-shrink: 0;"></span>
                                    <span
                                        style="font-size: 0.78rem; font-weight: 800; color: #065f46; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                        class="sm:text-[0.9375rem]">{{ $store->name }}</span>
                                    <span
                                        style="font-size: 0.75rem; color: #059669; font-weight: 700; flex-shrink: 0;">&rsaquo;</span>
                                </a>
                            </label>

                            <span style="font-size: 0.6875rem; color: #047857; font-weight: 600; white-space: nowrap;"
                                class="sm:text-xs">
                                {{ number_format($totalWeight, 0, ',', '.') }} gr
                            </span>
                        </div>

                        {{-- Daftar Produk dalam Toko --}}
                        <div>
                            @foreach ($items as $cart)
                                @php
                                    $maxStock = max(1, (int) $cart->product->stock);
                                    $lineTotal = $cart->product->price * $cart->quantity;
                                @endphp
                                <div class="cart-item-row"
                                    style="{{ !$loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                                    <div style="display: flex; align-items: center; gap: 0.55rem; flex: 1; min-width: 0;">
                                        <input type="checkbox" class="mp-checkbox cart-item-checkbox"
                                            data-price="{{ (int) $cart->product->price }}"
                                            data-qty="{{ (int) $cart->quantity }}"
                                            data-weight="{{ (int) ($cart->product->weight ?? 0) }}" checked
                                            aria-label="Pilih {{ $cart->product->name }}">

                                        {{-- Gambar Produk --}}
                                        <a href="{{ route('products.show', $cart->product) }}" class="cart-item-thumb">
                                            @if ($cart->product->image)
                                                <img src="{{ asset('storage/' . $cart->product->image) }}"
                                                    alt="{{ $cart->product->name }}"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <span style="font-weight: 800; color: #059669; font-size: 1.2rem;">
                                                    {{ strtoupper(substr($cart->product->name, 0, 1)) }}
                                                </span>
                                            @endif
                                        </a>

                                        {{-- Detail Produk + Harga + Kontrol Qty & Hapus --}}
                                        <div class="cart-item-body">
                                            <div style="min-width: 0;">
                                                <a href="{{ route('products.show', $cart->product) }}"
                                                    style="text-decoration: none; display: block; min-width: 0;">
                                                    <h2 class="cart-product-title" title="{{ $cart->product->name }}">
                                                        {{ $cart->product->name }}
                                                    </h2>
                                                </a>
                                                <p style="font-size: 0.6875rem; color: #71717a; margin: 0.2rem 0 0; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                                    class="sm:text-xs">
                                                    @ Rp {{ number_format($cart->product->price, 0, ',', '.') }} &bull;
                                                    <span style="color: #059669; font-weight: 600;">Stok
                                                        {{ $cart->product->stock }}</span>
                                                </p>
                                            </div>

                                            <div class="cart-item-bottom">
                                                <span
                                                    style="font-size: 0.8125rem; font-weight: 800; color: #047857; white-space: nowrap;"
                                                    class="sm:text-sm">
                                                    Rp {{ number_format($lineTotal, 0, ',', '.') }}
                                                </span>

                                                <div
                                                    style="display: inline-flex; align-items: center; gap: 0.3rem; flex-shrink: 0;">
                                                    <form action="{{ route('cart.update', $cart) }}" method="POST"
                                                        class="cart-qty-form" style="margin: 0;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="qty-stepper">
                                                            <button type="button" class="cart-qty-minus"
                                                                aria-label="Kurangi jumlah"
                                                                {{ $cart->quantity <= 1 ? 'disabled' : '' }}>&minus;</button>
                                                            <input type="number" name="quantity" class="cart-qty-input"
                                                                value="{{ $cart->quantity }}" min="1"
                                                                max="{{ $maxStock }}" readonly>
                                                            <button type="button" class="cart-qty-plus"
                                                                aria-label="Tambah jumlah"
                                                                {{ $cart->quantity >= $maxStock ? 'disabled' : '' }}>+</button>
                                                        </div>
                                                    </form>

                                                    <form action="{{ route('cart.destroy', $cart) }}" method="POST"
                                                        style="margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" title="Hapus dari keranjang"
                                                            aria-label="Hapus dari keranjang"
                                                            style="background: none; border: none; padding: 0.25rem; color: #a1a1aa; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.5rem;"
                                                            class="hover:text-red-600 hover:bg-red-50 transition">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="15"
                                                                height="15" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                                <path
                                                                    d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Ringkasan Per Toko --}}
                        <div
                            style="padding: 0.65rem 0.95rem; background-color: #fafafa; border-top: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                            <span style="font-size: 0.72rem; color: #71717a; font-weight: 600;" class="sm:text-xs">
                                Subtotal Toko
                            </span>
                            <span style="font-size: 0.84rem; font-weight: 800; color: #059669;" class="sm:text-sm">
                                Rp {{ number_format($storeSubtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Panel Bawah Bergaya Voucher + Info Berat + Checkout (Nuansa Hijau) --}}
            <div class="cart-bottom-panel">
                <div class="max-w-7xl mx-auto">
                    {{-- Baris 1: Voucher / Kode --}}
                    <button type="button" id="voucherNoticeBtn"
                        style="width: 100%; background: transparent; border: none; cursor: pointer; text-align: left;"
                        class="cart-panel-row hover:bg-emerald-50/40 transition">
                        <span
                            style="display: inline-flex; align-items: center; gap: 0.45rem; font-weight: 700; color: #065f46; white-space: nowrap;">
                            <svg style="width: 0.95rem; height: 0.95rem; color: #059669; flex-shrink: 0;" fill="none"
                                stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                            </svg>
                            <span>Voucher</span>
                        </span>
                        <span
                            style="display: inline-flex; align-items: center; gap: 0.2rem; font-size: 0.6875rem; color: #059669; font-weight: 600; white-space: nowrap;"
                            class="sm:text-xs">
                            <span>Gunakan/masukkan kode</span>
                            <span>&rsaquo;</span>
                        </span>
                    </button>

                    {{-- Baris 2: Total Berat Terpilih & Info Ongkir --}}
                    <div class="cart-panel-row" style="background-color: #ffffff;">
                        <span
                            style="display: inline-flex; align-items: center; gap: 0.35rem; color: #3f3f46; font-weight: 600; white-space: nowrap;">
                            <svg style="width: 0.875rem; height: 0.875rem; color: #059669; flex-shrink: 0;" fill="none"
                                stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>
                            <span>Berat: <strong id="selectedWeightDisplay" style="color: #065f46;">0 gr</strong></span>
                        </span>

                        <span
                            style="font-size: 0.625rem; font-weight: 700; color: #047857; background-color: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.18rem 0.5rem; border-radius: 9999px; white-space: nowrap;"
                            class="sm:text-[0.7rem]">
                            Ongkir dihitung saat checkout
                        </span>
                    </div>

                    {{-- Baris 3: Pilih Semua + Total Rupiah + Tombol Checkout --}}
                    <div class="cart-panel-main">
                        <label
                            style="display: inline-flex; align-items: center; gap: 0.45rem; margin: 0; cursor: pointer;">
                            <input type="checkbox" id="selectAllGlobal" class="mp-checkbox" checked
                                aria-label="Pilih semua produk">
                            <span style="font-size: 0.78rem; font-weight: 700; color: #064e3b;"
                                class="sm:text-sm">Semua</span>
                        </label>

                        <div style="display: flex; align-items: center; gap: 0.6rem;">
                            <span id="selectedTotalDisplay"
                                style="font-size: 0.85rem; font-weight: 800; color: #047857; white-space: nowrap;"
                                class="sm:text-lg">
                                Rp0
                            </span>

                            <a href="#" id="cartCheckoutActionBtn"
                                style="display: inline-flex; align-items: center; justify-content: center; padding: 0.62rem 1.05rem; border-radius: 0.6rem; text-decoration: none; font-size: 0.78rem; font-weight: 800; white-space: nowrap; transition: background-color 0.15s ease, opacity 0.15s ease;"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs sm:px-6 sm:py-3 sm:text-sm">
                                Checkout (<span id="selectedCountDisplay">0</span>)
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        (function() {
            const cartBackBtn = document.getElementById('cartBackBtn');
            if (cartBackBtn) {
                cartBackBtn.addEventListener('click', (e) => {
                    if (window.history.length > 1) {
                        e.preventDefault();
                        window.history.back();
                    }
                });
            }

            const selectAllGlobal = document.getElementById('selectAllGlobal');
            const storeCards = Array.from(document.querySelectorAll('[data-store-card]'));
            const totalDisplay = document.getElementById('selectedTotalDisplay');
            const countDisplay = document.getElementById('selectedCountDisplay');
            const weightDisplay = document.getElementById('selectedWeightDisplay');
            const checkoutBtn = document.getElementById('cartCheckoutActionBtn');
            const voucherBtn = document.getElementById('voucherNoticeBtn');

            function formatRupiah(num) {
                return 'Rp' + Number(num || 0).toLocaleString('id-ID');
            }

            function syncSelectionState() {
                const allItemBoxes = Array.from(document.querySelectorAll('.cart-item-checkbox'));
                if (!allItemBoxes.length) return;

                let totalPrice = 0;
                let totalQty = 0;
                let totalWeight = 0;
                let checkedCount = 0;
                const activeStores = [];

                storeCards.forEach((card) => {
                    const storeBox = card.querySelector('.store-select-all');
                    const itemBoxes = Array.from(card.querySelectorAll('.cart-item-checkbox'));
                    const checkedInStore = itemBoxes.filter((cb) => cb.checked);

                    if (storeBox) {
                        storeBox.checked = itemBoxes.length > 0 && checkedInStore.length === itemBoxes.length;
                        storeBox.indeterminate = checkedInStore.length > 0 && checkedInStore.length < itemBoxes
                            .length;
                    }

                    if (checkedInStore.length > 0) {
                        activeStores.push({
                            name: card.getAttribute('data-store-name') || 'Toko',
                            url: card.getAttribute('data-checkout-url') || '#'
                        });
                    }

                    checkedInStore.forEach((cb) => {
                        const price = parseInt(cb.getAttribute('data-price') || '0', 10);
                        const qty = parseInt(cb.getAttribute('data-qty') || '1', 10);
                        const weight = parseInt(cb.getAttribute('data-weight') || '0', 10);

                        totalPrice += price * qty;
                        totalQty += qty;
                        totalWeight += weight * qty;
                        checkedCount += 1;
                    });
                });

                if (selectAllGlobal) {
                    selectAllGlobal.checked = checkedCount === allItemBoxes.length;
                    selectAllGlobal.indeterminate = checkedCount > 0 && checkedCount < allItemBoxes.length;
                }

                if (totalDisplay) totalDisplay.textContent = formatRupiah(totalPrice);
                if (countDisplay) countDisplay.textContent = String(totalQty);
                if (weightDisplay) weightDisplay.textContent = Number(totalWeight).toLocaleString('id-ID') + ' gr';

                if (checkoutBtn) {
                    if (checkedCount === 0) {
                        checkoutBtn.setAttribute('href', '#');
                        checkoutBtn.style.opacity = '0.5';
                        checkoutBtn.style.pointerEvents = 'none';
                    } else {
                        checkoutBtn.setAttribute('href', activeStores[0].url);
                        checkoutBtn.style.opacity = '1';
                        checkoutBtn.style.pointerEvents = 'auto';
                    }
                }
            }

            if (selectAllGlobal) {
                selectAllGlobal.addEventListener('change', () => {
                    document.querySelectorAll('.store-select-all, .cart-item-checkbox').forEach((cb) => {
                        cb.checked = selectAllGlobal.checked;
                    });
                    syncSelectionState();
                });
            }

            storeCards.forEach((card) => {
                const storeBox = card.querySelector('.store-select-all');
                const itemBoxes = Array.from(card.querySelectorAll('.cart-item-checkbox'));

                if (storeBox) {
                    storeBox.addEventListener('change', () => {
                        itemBoxes.forEach((cb) => {
                            cb.checked = storeBox.checked;
                        });
                        syncSelectionState();
                    });
                }

                itemBoxes.forEach((cb) => {
                    cb.addEventListener('change', syncSelectionState);
                });
            });

            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', (e) => {
                    const activeStoreNames = storeCards
                        .filter((card) => Array.from(card.querySelectorAll('.cart-item-checkbox')).some((cb) =>
                            cb.checked))
                        .map((card) => card.getAttribute('data-store-name'));

                    if (activeStoreNames.length > 1) {
                        e.preventDefault();
                        const msg = 'Checkout diproses per toko. Melanjutkan ke ' + activeStoreNames[0] + '?';
                        if (window.confirm(msg)) {
                            window.location.href = checkoutBtn.getAttribute('href');
                        }
                    }
                });
            }

            if (voucherBtn) {
                voucherBtn.addEventListener('click', () => {
                    if (typeof window.showToast === 'function') {
                        window.showToast('Kode voucher dapat diterapkan pada halaman checkout.', false);
                    } else {
                        alert('Kode voucher dapat diterapkan pada halaman checkout.');
                    }
                });
            }

            document.querySelectorAll('.cart-qty-form').forEach((form) => {
                const minusBtn = form.querySelector('.cart-qty-minus');
                const plusBtn = form.querySelector('.cart-qty-plus');
                const input = form.querySelector('.cart-qty-input');
                const maxStock = parseInt(input.getAttribute('max') || '1', 10);

                function updateQuantity(nextVal) {
                    if (nextVal < 1 || nextVal > maxStock) return;
                    input.value = nextVal;
                    minusBtn.disabled = true;
                    plusBtn.disabled = true;
                    form.submit();
                }

                if (minusBtn) {
                    minusBtn.addEventListener('click', () => {
                        const current = parseInt(input.value || '1', 10);
                        if (current > 1) updateQuantity(current - 1);
                    });
                }

                if (plusBtn) {
                    plusBtn.addEventListener('click', () => {
                        const current = parseInt(input.value || '1', 10);
                        if (current < maxStock) updateQuantity(current + 1);
                    });
                }
            });

            syncSelectionState();
        })();
    </script>
@endsection
