@extends('layouts.app')

@section('title', $product->name . ' — mabitpreneur')

@section('content')
    @php
        $avgRating = round((float) ($product->reviews_avg_rating ?? 0), 1);
        $totalReviews = (int) ($product->reviews_count ?? 0);
        $isCustomer = auth()->check() && auth()->user()->isCustomer();
        $canBuy = $isCustomer && $product->stock > 0;
    @endphp

    <style>
        .pdp-page {
            max-width: 68rem;
            margin: 0 auto;
            padding-bottom: 6.25rem;
        }

        @media (min-width: 1024px) {
            .pdp-page {
                padding-bottom: 2rem;
            }
        }

        @media (max-width: 1023px) {
            #toastNotification {
                bottom: 5.5rem !important;
            }
        }

        .pdp-top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.65rem;
        }

        .pdp-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.38rem 0.75rem;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            color: #18181b;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
        }

        .pdp-back-btn:hover {
            border-color: #10b981;
            background-color: #ecfdf5;
            color: #047857;
        }

        .pdp-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.7rem;
        }

        @media (min-width: 1024px) {
            .pdp-grid {
                grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
                gap: 1.25rem;
                align-items: start;
            }
        }

        .pdp-box {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.95rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .pdp-gallery {
            position: relative;
            width: 100%;
            aspect-ratio: 1 / 1;
            background-color: #f4f4f5;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pdp-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .pdp-cat-pill {
            position: absolute;
            top: 0.65rem;
            left: 0.65rem;
            padding: 0.22rem 0.6rem;
            border-radius: 9999px;
            background-color: rgba(255, 255, 255, 0.92);
            border: 1px solid #e4e4e7;
            color: #18181b;
            font-size: 0.65rem;
            font-weight: 700;
        }

        .pdp-stock-pill {
            position: absolute;
            bottom: 0.65rem;
            right: 0.65rem;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            background-color: rgba(24, 24, 27, 0.72);
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 600;
        }

        .pdp-meta-row {
            padding: 0.65rem 0.85rem;
            border-top: 1px solid #f4f4f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.72rem;
        }

        .pdp-qty-control {
            display: inline-flex;
            align-items: center;
            border: 1px solid #d4d4d8;
            border-radius: 0.45rem;
            background-color: #ffffff;
            height: 2rem;
            overflow: hidden;
        }

        .pdp-qty-control button {
            width: 1.85rem;
            height: 100%;
            border: none;
            background: transparent;
            color: #18181b;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
        }

        .pdp-qty-control button:hover {
            background-color: #f4f4f5;
        }

        .pdp-qty-control input {
            width: 2rem;
            border: none;
            text-align: center;
            font-size: 0.78rem;
            font-weight: 700;
            color: #18181b;
            outline: none;
            background: transparent;
        }

        .pdp-accordion-trigger {
            width: 100%;
            background: #ffffff;
            border: none;
            padding: 0.8rem 0.9rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #18181b;
            cursor: pointer;
            text-align: left;
        }

        .pdp-accordion-body {
            padding: 0 0.9rem 0.85rem;
            font-size: 0.78rem;
            color: #3f3f46;
            line-height: 1.55;
            border-top: 1px solid #f4f4f5;
        }

        .pdp-store-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            border-top: 1px solid #f4f4f5;
            text-align: center;
        }

        .pdp-store-stat-item {
            padding: 0.6rem 0.4rem;
        }

        .pdp-store-stat-item:not(:last-child) {
            border-right: 1px solid #f4f4f5;
        }

        .pdp-related-scroll {
            display: flex;
            gap: 0.6rem;
            overflow-x: auto;
            scrollbar-width: none;
            padding-bottom: 0.25rem;
        }

        .pdp-related-scroll::-webkit-scrollbar {
            display: none;
        }

        .pdp-related-card {
            width: 9.25rem;
            min-width: 9.25rem;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.75rem;
            overflow: hidden;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .pdp-related-card:hover {
            border-color: #10b981;
        }

        .pdp-bottom-bar {
            position: fixed;
            left: 0.75rem;
            right: 0.75rem;
            bottom: 1.15rem;
            z-index: 45;
            padding: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            border: 1px solid #e4e4e7;
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        @media (min-width: 1024px) {
            .pdp-bottom-bar {
                position: static;
                left: auto;
                right: auto;
                bottom: auto;
                margin-top: 0.85rem;
                padding: 0.65rem;
                background-color: #fafafa;
                backdrop-filter: none;
                border-radius: 0.95rem;
                box-shadow: none;
            }
        }

        .pdp-cart-icon-btn {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.7rem;
            background-color: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }

        .pdp-cart-icon-btn:hover {
            background-color: #d1fae5;
            border-color: #34d399;
        }

        .pdp-buy-cta-btn {
            flex: 1;
            height: 2.75rem;
            border-radius: 0.7rem;
            background-color: #059669;
            color: #ffffff;
            border: none;
            padding: 0 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 4px 12px -4px rgba(5, 150, 105, 0.45);
            transition: background-color 0.15s ease;
        }

        .pdp-buy-cta-btn:hover {
            background-color: #047857;
        }
    </style>

    <div class="pdp-page">
        {{-- Top Nav --}}
        <div class="pdp-top-nav">
            <a href="{{ route('home') }}#katalog" id="pdpBackBtn" title="Kembali" aria-label="Kembali"
                style="display: inline-flex; align-items: center; justify-content: center; width: 1.75rem; height: 1.75rem; border: none; background: transparent; color: #18181b; text-decoration: none; flex-shrink: 0; border-radius: 0.45rem;"
                class="hover:bg-zinc-100 hover:text-emerald-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
            </a>

            <a href="{{ route('stores.show', $product->store->slug) }}"
                style="font-size: 0.72rem; font-weight: 700; color: #059669; text-decoration: none; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $product->store->name }} &rsaquo;
            </a>
        </div>

        <div class="pdp-grid">
            {{-- Kolom 1: Foto Produk & Info Singkat --}}
            <div style="display: flex; flex-direction: column; gap: 0.7rem;">
                <div class="pdp-box">
                    <div class="pdp-gallery">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div style="text-align: center; padding: 1.5rem;">
                                <div
                                    style="width: 3.5rem; height: 3.5rem; margin: 0 auto 0.5rem; border-radius: 0.9rem; background: #ffffff; border: 1px solid #e4e4e7; display: flex; align-items: center; justify-content: center; font-size: 1.35rem; font-weight: 800; color: #059669;">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                                <span style="font-size: 0.72rem; color: #71717a;">Foto produk belum tersedia</span>
                            </div>
                        @endif

                        <span class="pdp-cat-pill">{{ $product->category->name }}</span>
                        <span class="pdp-stock-pill">
                            {{ $product->stock > 0 ? 'Stok ' . $product->stock : 'Stok Habis' }}
                        </span>
                    </div>

                    {{-- Baris Pengiriman & Berat --}}
                    <div class="pdp-meta-row">
                        <div style="display: flex; align-items: center; gap: 0.4rem; color: #047857; font-weight: 600;">
                            <span>&#128666;</span>
                            <span>Pengiriman Kurir / Pickup</span>
                        </div>
                        <span style="color: #71717a; font-weight: 600;">
                            {{ number_format($product->weight ?? 0, 0, ',', '.') }} gr
                        </span>
                    </div>
                </div>
            </div>

            {{-- Kolom 2: Harga, Judul, Jumlah, Rincian, Ulasan & Toko --}}
            <div style="display: flex; flex-direction: column; gap: 0.7rem; min-width: 0;">
                {{-- Blok Harga, Rating, Judul & Jumlah --}}
                <div class="pdp-box" style="padding: 0.85rem 0.9rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <div style="display: flex; align-items: baseline; gap: 0.45rem;">
                            <span style="font-size: 1.25rem; font-weight: 800; color: #059669;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <span
                                style="padding: 0.14rem 0.45rem; border-radius: 0.35rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.625rem; font-weight: 700;">
                                Produk Kampus
                            </span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.25rem; font-size: 0.72rem; color: #52525b;">
                            <span style="color: #f59e0b;">&#9733;</span>
                            @if ($totalReviews > 0)
                                <strong>{{ number_format($avgRating, 1) }}</strong>
                                <span style="color: #71717a;">({{ $totalReviews }})</span>
                            @else
                                <span style="color: #71717a;">Baru</span>
                            @endif
                        </div>
                    </div>

                    <h1
                        style="font-size: 0.92rem; font-weight: 700; color: #18181b; margin: 0.45rem 0 0; line-height: 1.38;">
                        {{ $product->name }}
                    </h1>

                    {{-- Stepper Jumlah --}}
                    <div
                        style="margin-top: 0.8rem; padding-top: 0.75rem; border-top: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <div>
                            <span style="font-size: 0.75rem; font-weight: 700; color: #18181b;">Jumlah</span>
                            <span style="display: block; font-size: 0.65rem; color: #71717a;">
                                Tersedia {{ $product->stock }} item
                            </span>
                        </div>

                        @if ($product->stock > 0)
                            <div class="pdp-qty-control">
                                <button type="button" id="qtyMinusBtn">&minus;</button>
                                <input type="number" id="qtyInput" value="1" min="1"
                                    max="{{ $product->stock }}" readonly>
                                <button type="button" id="qtyPlusBtn">+</button>
                            </div>
                        @else
                            <span style="font-size: 0.72rem; font-weight: 700; color: #dc2626;">Habis</span>
                        @endif
                    </div>

                    @auth
                        @if (!auth()->user()->isCustomer())
                            <div
                                style="margin-top: 0.65rem; padding: 0.55rem 0.7rem; border-radius: 0.55rem; background-color: #fafafa; border: 1px solid #e4e4e7; font-size: 0.7rem; color: #52525b;">
                                Login sebagai <strong>{{ auth()->user()->role }}</strong>. Gunakan akun
                                <strong>Customer</strong> untuk belanja.
                            </div>
                        @endif
                    @endauth
                </div>

                {{-- Blok Accordion: Deskripsi & Spesifikasi --}}
                <div class="pdp-box">
                    <button type="button" class="pdp-accordion-trigger" data-accordion-target="descPanel">
                        <span>Deskripsi Produk</span>
                        <span id="descPanelIcon" style="color: #71717a; font-size: 0.75rem;">&#9652;</span>
                    </button>
                    <div id="descPanel" class="pdp-accordion-body" style="display: block;">
                        <div style="padding-top: 0.65rem;">
                            {!! nl2br(e($product->description ?: 'Penjual belum menambahkan deskripsi rinci untuk produk ini.')) !!}
                        </div>
                    </div>

                    <button type="button" class="pdp-accordion-trigger" data-accordion-target="specPanel"
                        style="border-top: 1px solid #f4f4f5;">
                        <span>Spesifikasi &amp; Pengiriman</span>
                        <span id="specPanelIcon" style="color: #71717a; font-size: 0.75rem;">&#9662;</span>
                    </button>
                    <div id="specPanel" class="pdp-accordion-body" style="display: none;">
                        <div style="padding-top: 0.65rem; display: flex; flex-direction: column; gap: 0.35rem;">
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #71717a;">Kategori</span>
                                <strong>{{ $product->category->name }}</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #71717a;">Berat Satuan</span>
                                <strong>{{ number_format($product->weight ?? 0, 0, ',', '.') }} gr</strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #71717a;">Stok</span>
                                <strong style="color: {{ $product->stock > 0 ? '#059669' : '#dc2626' }};">
                                    {{ $product->stock > 0 ? $product->stock . ' item' : 'Habis' }}
                                </strong>
                            </div>
                            <div style="display: flex; justify-content: space-between;">
                                <span style="color: #71717a;">Metode Kirim</span>
                                <strong>Kurir / Pickup</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Blok Penilaian & Ulasan Pembeli --}}
                <div class="pdp-box" style="padding: 0.85rem 0.9rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                        <div style="display: flex; align-items: center; gap: 0.4rem;">
                            <span style="font-size: 0.85rem; font-weight: 800; color: #18181b;">
                                {{ number_format($avgRating, 1) }}
                            </span>
                            <span style="color: #f59e0b; font-size: 0.85rem;">&#9733;</span>
                            <span style="font-size: 0.8rem; font-weight: 700; color: #18181b;">
                                Penilaian Produk ({{ $totalReviews }})
                            </span>
                        </div>
                    </div>

                    @if ($product->reviews->isEmpty())
                        <p
                            style="font-size: 0.72rem; color: #71717a; margin: 0.6rem 0 0; text-align: center; padding: 0.5rem 0;">
                            Belum ada ulasan untuk produk ini.
                        </p>
                    @else
                        <div style="margin-top: 0.6rem;">
                            <input type="text" id="reviewSearchInput" placeholder="Cari ulasan pembeli..."
                                style="width: 100%; padding: 0.42rem 0.7rem; border-radius: 0.5rem; border: 1px solid #e4e4e7; background-color: #fafafa; font-size: 0.72rem; color: #18181b; outline: none; margin-bottom: 0.65rem;">

                            <div id="reviewsContainer" style="display: flex; flex-direction: column; gap: 0.65rem;">
                                @foreach ($product->reviews as $review)
                                    @php
                                        $reviewerName = $review->user->name ?? 'Pembeli';
                                        $searchBlob = strtolower($reviewerName . ' ' . ($review->comment ?? ''));
                                    @endphp
                                    <div class="pdp-review-item" data-search="{{ $searchBlob }}"
                                        style="padding-top: 0.6rem; border-top: 1px solid #f4f4f5;">
                                        <div
                                            style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                                            <div style="display: flex; align-items: center; gap: 0.45rem;">
                                                <div
                                                    style="width: 1.5rem; height: 1.5rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.65rem; font-weight: 800; display: flex; align-items: center; justify-content: center;">
                                                    {{ strtoupper(substr($reviewerName, 0, 1)) }}
                                                </div>
                                                <span style="font-size: 0.72rem; font-weight: 700; color: #18181b;">
                                                    {{ $reviewerName }}
                                                </span>
                                            </div>
                                            <span style="font-size: 0.65rem; color: #a1a1aa;">
                                                {{ $review->created_at->diffForHumans() }}
                                            </span>
                                        </div>

                                        <div style="color: #f59e0b; font-size: 0.72rem; margin-top: 0.2rem;">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span>{{ $s <= $review->rating ? '★' : '☆' }}</span>
                                            @endfor
                                        </div>

                                        @if ($review->comment)
                                            <p
                                                style="font-size: 0.75rem; color: #3f3f46; margin: 0.3rem 0 0; line-height: 1.45;">
                                                {{ $review->comment }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Blok Profil Toko & Statistik --}}
                <div class="pdp-box">
                    <div
                        style="padding: 0.75rem 0.9rem; display: flex; align-items: center; justify-content: space-between; gap: 0.65rem;">
                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            style="display: flex; align-items: center; gap: 0.6rem; text-decoration: none; min-width: 0;">
                            <div
                                style="width: 2.5rem; height: 2.5rem; border-radius: 9999px; background: linear-gradient(135deg, #059669, #064e3b); color: #ffffff; font-weight: 800; font-size: 0.9rem; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                @if ($product->store->logo)
                                    <img src="{{ asset('storage/' . $product->store->logo) }}"
                                        alt="{{ $product->store->name }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span>{{ strtoupper(substr($product->store->name, 0, 1)) }}</span>
                                @endif
                            </div>

                            <div style="min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.35rem;">
                                    <span
                                        style="font-size: 0.82rem; font-weight: 800; color: #18181b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $product->store->name }}
                                    </span>
                                    <span
                                        style="padding: 0.08rem 0.4rem; border-radius: 0.3rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.6rem; font-weight: 700; flex-shrink: 0;">
                                        Terverifikasi
                                    </span>
                                </div>
                                <span
                                    style="display: block; font-size: 0.68rem; color: #71717a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    Dikelola {{ $product->store->user->name }}
                                </span>
                            </div>
                        </a>

                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            style="padding: 0.35rem 0.7rem; border-radius: 0.45rem; border: 1px solid #059669; color: #059669; background-color: #ffffff; font-size: 0.7rem; font-weight: 700; text-decoration: none; white-space: nowrap; flex-shrink: 0;">
                            Kunjungi
                        </a>
                    </div>

                    <div class="pdp-store-stats">
                        <div class="pdp-store-stat-item">
                            <div style="font-size: 0.78rem; font-weight: 800; color: #059669;">
                                {{ $product->store->products_count }}
                            </div>
                            <div style="font-size: 0.65rem; color: #71717a;">Produk</div>
                        </div>
                        <div class="pdp-store-stat-item">
                            <div style="font-size: 0.78rem; font-weight: 800; color: #059669;">
                                {{ $totalReviews > 0 ? number_format($avgRating, 1) : '5.0' }}
                            </div>
                            <div style="font-size: 0.65rem; color: #71717a;">Rating</div>
                        </div>
                        <div class="pdp-store-stat-item">
                            <div style="font-size: 0.78rem; font-weight: 800; color: #059669;">
                                {{ $totalReviews }}
                            </div>
                            <div style="font-size: 0.65rem; color: #71717a;">Ulasan</div>
                        </div>
                    </div>
                </div>

                {{-- Produk Lain Dari Toko Ini --}}
                @if ($otherProducts->isNotEmpty())
                    <div class="pdp-box" style="padding: 0.75rem 0.9rem;">
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.6rem;">
                            <span style="font-size: 0.78rem; font-weight: 700; color: #52525b;">
                                Produk Lain Dari Toko Ini
                            </span>
                            <a href="{{ route('stores.show', $product->store->slug) }}"
                                style="font-size: 0.7rem; font-weight: 700; color: #059669; text-decoration: none; white-space: nowrap;">
                                &rsaquo;
                            </a>
                        </div>

                        <div class="pdp-related-scroll">
                            @foreach ($otherProducts as $item)
                                <a href="{{ route('products.show', $item) }}" class="pdp-related-card">
                                    <div>
                                        <div
                                            style="width: 100%; aspect-ratio: 1 / 1; background-color: #f4f4f5; overflow: hidden;">
                                            @if ($item->image)
                                                <img src="{{ asset('storage/' . $item->image) }}"
                                                    alt="{{ $item->name }}"
                                                    style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                            @else
                                                <div
                                                    style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 800; color: #a1a1aa;">
                                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div style="padding: 0.5rem 0.55rem 0.25rem;">
                                            <div
                                                style="font-size: 0.72rem; font-weight: 600; color: #18181b; line-height: 1.28; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                                {{ $item->name }}
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        style="padding: 0.2rem 0.55rem 0.55rem; display: flex; align-items: center; justify-content: space-between; gap: 0.2rem;">
                                        <span
                                            style="font-size: 0.72rem; font-weight: 800; color: #059669; white-space: nowrap;">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </span>
                                        <span style="font-size: 0.6rem; color: #71717a; white-space: nowrap;">
                                            {{ $item->stock }} stok
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Form tersembunyi untuk submit tambah ke keranjang --}}
                @if ($canBuy)
                    <form action="{{ route('cart.store', $product) }}" method="POST" id="pdpCartForm"
                        style="display: none;">
                        @csrf
                        <input type="hidden" name="quantity" id="pdpFormQty" value="1">
                    </form>
                @endif

                {{-- Action Bar Bawah: Button Keranjang + Button Beli ke Checkout --}}
                <div class="pdp-bottom-bar">
                    @auth
                        @if ($canBuy)
                            <button type="button" id="pdpCartQuickBtn" class="pdp-cart-icon-btn"
                                title="Masukkan ke Keranjang">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="8" cy="21" r="1"></circle>
                                    <circle cx="19" cy="21" r="1"></circle>
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12">
                                    </path>
                                </svg>
                            </button>
                            <button type="button" id="pdpBuyNowBtn" class="pdp-buy-cta-btn">
                                <span style="font-size: 0.78rem; font-weight: 700;">Beli</span>
                                <span style="opacity: 0.55;">&bull;</span>
                                <strong style="font-size: 0.82rem; font-weight: 800;">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </strong>
                            </button>
                        @elseif ($isCustomer && $product->stock <= 0)
                            <div
                                style="flex: 1; height: 2.75rem; border-radius: 0.7rem; background-color: #f4f4f5; color: #71717a; display: flex; align-items: center; justify-content: center; font-size: 0.78rem; font-weight: 700;">
                                Stok Habis
                            </div>
                        @else
                            <a href="{{ route('stores.show', $product->store->slug) }}" class="pdp-buy-cta-btn">
                                <span style="font-size: 0.78rem; font-weight: 700;">Lihat Toko Penjual</span>
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="pdp-cart-icon-btn" title="Masuk untuk Keranjang">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <circle cx="8" cy="21" r="1"></circle>
                                <circle cx="19" cy="21" r="1"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12">
                                </path>
                            </svg>
                        </a>
                        <a href="{{ route('login') }}" class="pdp-buy-cta-btn">
                            <span style="font-size: 0.78rem; font-weight: 700;">Beli</span>
                            <span style="opacity: 0.55;">&bull;</span>
                            <strong style="font-size: 0.82rem; font-weight: 800;">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </strong>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <script>
        const qtyInput = document.getElementById('qtyInput');
        const qtyMinusBtn = document.getElementById('qtyMinusBtn');
        const qtyPlusBtn = document.getElementById('qtyPlusBtn');
        const pdpFormQty = document.getElementById('pdpFormQty');
        const maxStock = {{ (int) $product->stock }};

        function syncQty(val) {
            if (qtyInput) qtyInput.value = val;
            if (pdpFormQty) pdpFormQty.value = val;
        }

        if (qtyMinusBtn && qtyPlusBtn && qtyInput) {
            qtyMinusBtn.addEventListener('click', () => {
                const current = parseInt(qtyInput.value || '1', 10);
                if (current > 1) syncQty(current - 1);
            });

            qtyPlusBtn.addEventListener('click', () => {
                const current = parseInt(qtyInput.value || '1', 10);
                if (current < maxStock) syncQty(current + 1);
            });
        }

        document.querySelectorAll('.pdp-accordion-trigger').forEach((btn) => {
            btn.addEventListener('click', () => {
                const targetId = btn.dataset.accordionTarget;
                const panel = document.getElementById(targetId);
                const icon = document.getElementById(targetId + 'Icon');
                if (!panel) return;
                const isOpen = panel.style.display === 'block';
                panel.style.display = isOpen ? 'none' : 'block';
                if (icon) icon.innerHTML = isOpen ? '&#9662;' : '&#9652;';
            });
        });

        const reviewSearchInput = document.getElementById('reviewSearchInput');
        if (reviewSearchInput) {
            reviewSearchInput.addEventListener('input', () => {
                const q = reviewSearchInput.value.trim().toLowerCase();
                document.querySelectorAll('.pdp-review-item').forEach((item) => {
                    const hay = item.dataset.search || '';
                    item.style.display = !q || hay.includes(q) ? 'block' : 'none';
                });
            });
        }

        const pdpCartForm = document.getElementById('pdpCartForm');
        const checkoutUrl = "{{ route('checkout.show', $product->store) }}";

        function applyCartBadgeCount(data) {
            const nextCount = data?.cart_count ?? data?.count ?? data?.total_items;
            const addedQty = parseInt(pdpFormQty?.value || qtyInput?.value || '1', 10) || 1;

            if (nextCount !== undefined && nextCount !== null) {
                if (typeof window.updateCartBadge === 'function') {
                    window.updateCartBadge(nextCount);
                } else {
                    document.querySelectorAll('#cartCountBadge, #mobileCartCountBadge, #drawerCartCountBadge')
                        .forEach((b) => {
                            b.textContent = String(nextCount);
                            b.classList.remove('hidden');
                            b.style.display = 'inline-flex';
                        });
                }
                return;
            }

            const refBadge = document.getElementById('mobileCartCountBadge') || document.getElementById('cartCountBadge');
            const current = parseInt(refBadge?.textContent?.trim() || '0', 10) || 0;
            const fallbackCount = current + addedQty;

            if (typeof window.updateCartBadge === 'function') {
                window.updateCartBadge(fallbackCount);
            } else if (refBadge) {
                refBadge.textContent = String(fallbackCount);
                refBadge.classList.remove('hidden');
                refBadge.style.display = 'inline-flex';
            }
        }

        async function addToCartRequest() {
            if (!pdpCartForm) return null;
            const response = await fetch(pdpCartForm.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': pdpCartForm.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
                body: new FormData(pdpCartForm),
            });

            const data = await response.json();

            if (!response.ok) {
                window.showToast && window.showToast(data.message || 'Gagal menambahkan produk.', true);
                return null;
            }

            applyCartBadgeCount(data);
            return data;
        }

        const pdpCartQuickBtn = document.getElementById('pdpCartQuickBtn');
        if (pdpCartQuickBtn) {
            pdpCartQuickBtn.addEventListener('click', async () => {
                const originalHTML = pdpCartQuickBtn.innerHTML;
                pdpCartQuickBtn.disabled = true;
                try {
                    const data = await addToCartRequest();
                    if (data) {
                        window.showToast && window.showToast(data.message || 'Ditambahkan ke keranjang.');
                    }
                } catch (err) {
                    window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
                } finally {
                    pdpCartQuickBtn.disabled = false;
                    pdpCartQuickBtn.innerHTML = originalHTML;
                }
            });
        }

        const pdpBuyNowBtn = document.getElementById('pdpBuyNowBtn');
        if (pdpBuyNowBtn) {
            pdpBuyNowBtn.addEventListener('click', async () => {
                const originalHTML = pdpBuyNowBtn.innerHTML;
                pdpBuyNowBtn.disabled = true;
                pdpBuyNowBtn.innerHTML =
                    '<span style="font-size:0.78rem;font-weight:700;">Mengarahkan ke Checkout...</span>';
                try {
                    const data = await addToCartRequest();
                    if (data) {
                        window.location.href = data.redirect_url || checkoutUrl;
                        return;
                    }
                } catch (err) {
                    window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
                }
                pdpBuyNowBtn.disabled = false;
                pdpBuyNowBtn.innerHTML = originalHTML;
            });
        }

        const pdpBackBtn = document.getElementById('pdpBackBtn');
        if (pdpBackBtn) {
            pdpBackBtn.addEventListener('click', (e) => {
                if (window.history.length > 1) {
                    e.preventDefault();
                    window.history.back();
                }
            });
        }
    </script>
@endsection
