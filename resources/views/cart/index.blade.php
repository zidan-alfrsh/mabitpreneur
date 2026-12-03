@extends('layouts.app')

@section('title', 'Keranjang Belanja — mabitpreneur')

@section('content')
<style>
    .cart-wrap {
        max-width: 72rem;
        margin: 0 auto;
    }
    .cart-store-card {
        background-color: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 1.75rem;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    }
    .qty-stepper {
        display: inline-flex;
        align-items: center;
        border: 1px solid #d4d4d8;
        border-radius: 9999px;
        background-color: #ffffff;
        overflow: hidden;
        height: 2.5rem;
    }
    .qty-stepper button {
        width: 2.35rem;
        height: 100%;
        border: none;
        background: transparent;
        font-size: 1rem;
        font-weight: 700;
        color: #18181b;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    .qty-stepper button:hover:not(:disabled) {
        background-color: #f4f4f5;
    }
    .qty-stepper button:disabled {
        color: #d4d4d8;
        cursor: not-allowed;
    }
    .qty-stepper input {
        width: 2.4rem;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 0.875rem;
        font-weight: 700;
        color: #18181b;
        outline: none;
        -moz-appearance: textfield;
    }
    .qty-stepper input::-webkit-outer-spin-button,
    .qty-stepper input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
</style>

@php
    $rawGroups = $groupedCarts ?? $cartsByStore ?? null;
    $cartGroups = $rawGroups !== null
        ? $rawGroups
        : ($carts ?? collect())->groupBy(fn ($item) => $item->product->store_id);
@endphp

<div class="cart-wrap">
    {{-- Header Halaman --}}
    <div style="margin-bottom: 1.75rem;">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
            Keranjang Belanja
        </h1>
        <p style="font-size: 0.8125rem; color: #71717a; margin: 0.35rem 0 0;">
            Periksa kembali jumlah produk sebelum melanjutkan ke pembayaran.
        </p>
    </div>

    @if($cartGroups->isEmpty())
        {{-- Empty State Keranjang --}}
        <div style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; padding: 3.5rem 1.5rem; text-align: center;">
            <p style="font-size: 0.95rem; font-weight: 700; color: #18181b; margin: 0 0 0.35rem;">
                Keranjang belanjamu masih kosong
            </p>
            <p style="font-size: 0.8125rem; color: #71717a; margin: 0 0 1.35rem;">
                Jelajahi produk kreatif dan kuliner mahasiswa di katalog utama.
            </p>
            <a href="{{ route('home') }}"
               style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.75rem 1.5rem; border-radius: 9999px; text-decoration: none; font-size: 0.8125rem; font-weight: 700;"
               class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                <span>Mulai Belanja</span>
                <span>&rarr;</span>
            </a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            @foreach($cartGroups as $storeId => $items)
                @php
                    $firstItem = $items->first();
                    $store = $firstItem->product->store;
                    $storeSubtotal = $items->sum(fn ($item) => $item->product->price * $item->quantity);
                    $totalWeight = $items->sum(fn ($item) => ($item->product->weight ?? 0) * $item->quantity);
                @endphp

                <div class="cart-store-card">
                    {{-- Header Toko --}}
                    <div style="padding: 1.15rem 1.65rem; border-bottom: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <a href="{{ route('stores.show', $store->slug) }}"
                           style="display: inline-flex; align-items: center; gap: 0.55rem; text-decoration: none;">
                            <span style="width: 0.55rem; height: 0.55rem; border-radius: 9999px; background-color: #10b981;"></span>
                            <span style="font-size: 0.9375rem; font-weight: 800; color: #18181b;">{{ $store->name }}</span>
                        </a>

                        <span style="font-size: 0.78rem; color: #71717a;">
                            Total berat: <strong style="color: #3f3f46;">{{ number_format($totalWeight, 0, ',', '.') }} gr</strong>
                        </span>
                    </div>

                    {{-- Daftar Produk dalam Toko --}}
                    <div>
                        @foreach($items as $cart)
                            @php
                                $maxStock = max(1, (int) $cart->product->stock);
                            @endphp
                            <div style="padding: 1.25rem 1.65rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; {{ ! $loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                                {{-- Info Produk --}}
                                <div style="display: flex; align-items: center; gap: 1rem; min-width: 14rem; flex: 1;">
                                    <a href="{{ route('products.show', $cart->product) }}"
                                       style="width: 3.5rem; height: 3.5rem; border-radius: 0.95rem; background-color: #f4f4f5; border: 1px solid #e4e4e7; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0; text-decoration: none;">
                                        @if($cart->product->image)
                                            <img src="{{ asset('storage/' . $cart->product->image) }}" alt="{{ $cart->product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <span style="font-weight: 800; color: #059669; font-size: 1rem;">
                                                {{ strtoupper(substr($cart->product->name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </a>

                                    <div style="min-width: 0;">
                                        <a href="{{ route('products.show', $cart->product) }}" style="text-decoration: none;">
                                            <h2 style="font-size: 0.9375rem; font-weight: 800; color: #18181b; margin: 0; line-height: 1.35;">
                                                {{ $cart->product->name }}
                                            </h2>
                                        </a>
                                        <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                                            Rp {{ number_format($cart->product->price, 0, ',', '.') }} &bull; Sisa stok: {{ $cart->product->stock }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Stepper Jumlah (- 1 +), Subtotal Item & Hapus --}}
                                <div style="display: flex; align-items: center; gap: 1.15rem; flex-wrap: wrap;">
                                    <form action="{{ route('cart.update', $cart) }}" method="POST" class="cart-qty-form" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <div class="qty-stepper">
                                            <button type="button" class="cart-qty-minus" {{ $cart->quantity <= 1 ? 'disabled' : '' }}>&minus;</button>
                                            <input type="number" name="quantity" class="cart-qty-input"
                                                   value="{{ $cart->quantity }}" min="1" max="{{ $maxStock }}" readonly>
                                            <button type="button" class="cart-qty-plus" {{ $cart->quantity >= $maxStock ? 'disabled' : '' }}>+</button>
                                        </div>
                                    </form>

                                    <span style="font-size: 0.9rem; font-weight: 800; color: #18181b; min-width: 5.5rem; text-align: right;">
                                        Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}
                                    </span>

                                    <form action="{{ route('cart.destroy', $cart) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus dari keranjang"
                                                style="background: none; border: none; padding: 0.35rem; color: #a1a1aa; cursor: pointer; display: inline-flex; align-items: center; justify-content: center;"
                                                class="hover:text-red-600 transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6"></polyline>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer Subtotal & Checkout per Toko --}}
                    <div style="padding: 1.15rem 1.65rem; background-color: #fafafa; border-top: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                        <div>
                            <span style="display: block; font-size: 0.72rem; color: #71717a; font-weight: 600;">Subtotal Toko</span>
                            <span style="font-size: 1.2rem; font-weight: 800; color: #059669;">
                                Rp {{ number_format($storeSubtotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('checkout.show', $store) }}"
                           style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.78rem 1.55rem; border-radius: 9999px; text-decoration: none; font-size: 0.8125rem; font-weight: 700;"
                           class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-xs">
                            <span>Checkout Toko Ini</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<script>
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
</script>
@endsection