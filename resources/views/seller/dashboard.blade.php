@extends('layouts.app')

@section('title', 'Dashboard Toko — mabitpreneur')

@section('content')
    @php
        $sellerOrdersCollection = collect($store->orders);

        $sellerOrderFilterTabs = [
            'all' => [
                'label' => 'Semua Pesanan',
                'filter' => fn ($o) => true,
            ],
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'filter' => fn ($o) => $o->order_status === 'pending',
            ],
            'processing' => [
                'label' => 'Perlu Dikirim',
                'filter' => fn ($o) => $o->order_status === 'processing',
            ],
            'shipped' => [
                'label' => 'Pesanan Keluar / Dikirim',
                'filter' => fn ($o) => $o->order_status === 'shipped',
            ],
            'completed' => [
                'label' => 'Pesanan Diterima',
                'filter' => fn ($o) => $o->order_status === 'completed',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'filter' => fn ($o) => in_array($o->order_status, ['cancelled', 'canceled', 'expired', 'failed'], true),
            ],
        ];

        $orderStatusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'processing' => 'Perlu Dikirim',
            'shipped' => 'Pesanan Keluar / Dikirim',
            'completed' => 'Pesanan Diterima',
            'cancelled' => 'Dibatalkan',
        ];
    @endphp

    <style>
        .seller-stats-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.25rem;
            margin-bottom: 1.75rem;
        }

        @media (min-width: 640px) {
            .seller-stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        .seller-stat-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.5rem;
            padding: 1.4rem 1.6rem;
            box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.03);
            display: block;
            width: 100%;
            text-align: left;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .seller-stat-card:hover {
            border-color: #10b981;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.14);
        }

        .seller-tabs-bar {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem;
            border-radius: 9999px;
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            margin-bottom: 1.5rem;
        }

        .seller-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: 9999px;
            border: none;
            font-size: 0.8125rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .seller-tab-btn.is-active {
            background-color: #18181b;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(24, 24, 27, 0.14);
        }

        .seller-tab-btn:not(.is-active) {
            background-color: transparent;
            color: #52525b;
        }

        .seller-tab-btn:not(.is-active):hover {
            color: #18181b;
        }

        .seller-order-subtabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            padding: 0.45rem;
            background-color: #fafafa;
            border: 1px solid #e4e4e7;
            border-radius: 1.25rem;
            margin-bottom: 1.25rem;
        }

        .seller-order-subtab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.48rem 0.85rem;
            border-radius: 9999px;
            border: none;
            background: transparent;
            color: #52525b;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .seller-order-subtab-btn:hover {
            background-color: #f4f4f5;
            color: #18181b;
        }

        .seller-order-subtab-btn.is-active {
            background-color: #18181b;
            color: #ffffff;
            box-shadow: 0 3px 8px -3px rgba(24, 24, 27, 0.35);
        }

        .seller-order-subtab-count {
            padding: 0.08rem 0.45rem;
            border-radius: 9999px;
            font-size: 0.68rem;
            font-weight: 800;
            background-color: #e4e4e7;
            color: #27272a;
        }

        .seller-order-subtab-btn.is-active .seller-order-subtab-count {
            background-color: #10b981;
            color: #ffffff;
        }
    </style>

    <div>
        {{-- Header Toko --}}
        <div
            style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; padding: 1.6rem 1.85rem; margin-bottom: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,0.03); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.25rem;">
            <div style="display: flex; align-items: center; gap: 1rem; min-width: 0;">
                @if ($store->logo)
                    <div
                        style="width: 3.5rem; height: 3.5rem; border-radius: 1rem; overflow: hidden; border: 1px solid #e4e4e7; flex-shrink: 0;">
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                @endif

                <div style="min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap;">
                        <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                            {{ $store->name }}
                        </h1>
                        @if ($store->is_verified)
                            <span
                                style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                Terverifikasi
                            </span>
                        @else
                            <span
                                style="padding: 0.25rem 0.75rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700;">
                                Menunggu Verifikasi Admin
                            </span>
                        @endif
                    </div>
                    <p style="font-size: 0.8125rem; color: #71717a; margin: 0.3rem 0 0;">
                        {{ $store->address }}
                    </p>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem;">
                <a href="{{ route('seller.store.edit') }}"
                    style="padding: 0.7rem 1.2rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #18181b; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
                    class="hover:border-emerald-500 hover:text-emerald-700 transition">
                    Pengaturan Toko
                </a>

                <a href="{{ route('seller.reports.index') }}"
                    style="padding: 0.7rem 1.2rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #18181b; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
                    class="hover:border-emerald-500 hover:text-emerald-700 transition">
                    Laporan &amp; CSV
                </a>

                <a href="{{ route('seller.products.create') }}"
                    class="inline-flex items-center gap-1.5 px-5 py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition shadow-xs">
                    + Tambah Produk
                </a>
            </div>
        </div>

        {{-- 3 Kartu Statistik --}}
        <div class="seller-stats-grid">
            <button type="button" onclick="switchSellerTab('products')" class="seller-stat-card">
                <span style="display: block; font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Produk</span>
                <span
                    style="display: block; font-size: 1.85rem; font-weight: 800; color: #18181b; margin-top: 0.45rem; line-height: 1;">
                    {{ $store->products->count() }}
                </span>
            </button>

            <button type="button" onclick="switchSellerTab('products')" class="seller-stat-card">
                <span style="display: block; font-size: 0.75rem; font-weight: 600; color: #71717a;">Produk Aktif</span>
                <span
                    style="display: block; font-size: 1.85rem; font-weight: 800; color: #059669; margin-top: 0.45rem; line-height: 1;">
                    {{ $store->products->where('is_active', true)->count() }}
                </span>
            </button>

            <button type="button" onclick="switchSellerTab('orders')" class="seller-stat-card">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Pesanan Masuk</span>
                    <span style="font-size: 0.7rem; font-weight: 700; color: #059669;">Buka tab &rarr;</span>
                </div>
                <span
                    style="display: block; font-size: 1.85rem; font-weight: 800; color: #18181b; margin-top: 0.45rem; line-height: 1;">
                    {{ $store->orders->count() }}
                </span>
            </button>
        </div>

        {{-- Bar Navigasi Tab Utama --}}
        <div class="seller-tabs-bar" id="sellerTabsBar" role="tablist">
            <button type="button" id="tabBtnProducts" role="tab" aria-selected="true"
                onclick="switchSellerTab('products')" class="seller-tab-btn is-active">
                <span>Katalog Produk Toko</span>
                <span
                    style="padding: 0.1rem 0.5rem; border-radius: 9999px; background-color: rgba(16, 185, 129, 0.16); color: #10b981; font-size: 0.7rem;">
                    {{ $store->products->count() }}
                </span>
            </button>

            <button type="button" id="tabBtnOrders" role="tab" aria-selected="false"
                onclick="switchSellerTab('orders')" class="seller-tab-btn">
                <span>Pesanan Masuk</span>
                <span
                    style="padding: 0.1rem 0.5rem; border-radius: 9999px; background-color: #e4e4e7; color: #18181b; font-size: 0.7rem;">
                    {{ $store->orders->count() }}
                </span>
            </button>
        </div>

        {{-- Tab 1: Katalog Produk Toko --}}
        <div id="tabPanelProducts" role="tabpanel"
            style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.03);">
            <div
                style="padding: 1.4rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between;">
                <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Katalog Produk Toko</h2>
                <span style="font-size: 0.75rem; color: #a1a1aa;">{{ $store->products->count() }} item</span>
            </div>

            @if ($store->products->isEmpty())
                <div style="padding: 3rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                    Belum ada produk di toko ini. Klik <strong>+ Tambah Produk</strong> untuk mulai berjualan.
                </div>
            @else
                <div>
                    @foreach ($store->products as $product)
                        <div
                            style="padding: 1.25rem 1.75rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; {{ !$loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                            <div style="display: flex; align-items: center; gap: 1rem; min-width: 0;">
                                <div
                                    style="width: 3.5rem; height: 3.5rem; border-radius: 1rem; background-color: #f4f4f5; border: 1px solid #e4e4e7; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <span
                                            style="font-weight: 800; color: #a1a1aa; font-size: 1rem;">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                                    @endif
                                </div>

                                <div style="min-width: 0;">
                                    <span
                                        style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; background-color: #f4f4f5; color: #52525b; font-size: 0.68rem; font-weight: 600; margin-bottom: 0.25rem;">
                                        {{ $product->category->name ?? 'Umum' }}
                                    </span>
                                    <h3 style="font-size: 0.9375rem; font-weight: 800; color: #18181b; margin: 0;">
                                        {{ $product->name }}
                                    </h3>
                                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                                        Harga: <strong style="color: #18181b;">Rp
                                            {{ number_format($product->price, 0, ',', '.') }}</strong>
                                        &bull; Stok: <strong style="color: #18181b;">{{ $product->stock }}</strong>
                                        &bull; Berat: {{ $product->weight }} gr
                                        @if (($product->reviews_count ?? 0) > 0)
                                            &bull; <span style="color: #f59e0b;">&#9733;</span>
                                            <strong
                                                style="color: #18181b;">{{ number_format((float) $product->reviews_avg_rating, 1) }}</strong>
                                            <span>({{ $product->reviews_count }} ulasan)</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.5rem;">
                                <a href="{{ route('seller.products.edit', $product) }}"
                                    style="padding: 0.45rem 1rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #3f3f46; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
                                    class="hover:border-zinc-900 transition">
                                    Edit
                                </a>

                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST"
                                    onsubmit="return confirm('Hapus produk {{ $product->name }}?');" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="padding: 0.45rem 1rem; border-radius: 9999px; border: 1px solid #fecaca; background-color: #fef2f2; color: #dc2626; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tab 2: Daftar Pesanan Masuk --}}
        <div id="tabPanelOrders" role="tabpanel"
            style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.03);">
            <div
                style="padding: 1.5rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                <div>
                    <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Pesanan Masuk</h2>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                        Kelola pesanan pembeli berdasarkan status konfirmasi, pengiriman, penerimaan, maupun pembatalan.
                    </p>
                </div>
                <span
                    style="padding: 0.3rem 0.85rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.75rem; font-weight: 700;">
                    {{ $store->orders->count() }} Pesanan
                </span>
            </div>

            @if ($store->orders->isEmpty())
                <div style="padding: 3rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                    Belum ada pesanan masuk ke toko Anda.
                </div>
            @else
                <div style="padding: 1.25rem 1.75rem 0;">
                    {{-- Sub-Tab Filter Status Pesanan Toko --}}
                    <div class="seller-order-subtabs" role="tablist" aria-label="Filter Status Pesanan Toko">
                        @foreach ($sellerOrderFilterTabs as $subKey => $subInfo)
                            @php
                                $subCount = $subKey === 'all'
                                    ? $sellerOrdersCollection->count()
                                    : $sellerOrdersCollection->filter($subInfo['filter'])->count();
                            @endphp
                            <button type="button"
                                    role="tab"
                                    data-seller-order-filter="{{ $subKey }}"
                                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                    class="seller-order-subtab-btn {{ $loop->first ? 'is-active' : '' }}">
                                <span>{{ $subInfo['label'] }}</span>
                                <span class="seller-order-subtab-count">{{ $subCount }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div id="sellerOrdersList" style="display: flex; flex-direction: column;">
                    @foreach ($store->orders as $order)
                        @php
                            $mappedSellerTab = match (true) {
                                $order->order_status === 'pending' => 'pending',
                                $order->order_status === 'processing' => 'processing',
                                $order->order_status === 'shipped' => 'shipped',
                                $order->order_status === 'completed' => 'completed',
                                in_array($order->order_status, ['cancelled', 'canceled', 'expired', 'failed'], true) => 'cancelled',
                                default => 'pending',
                            };
                        @endphp
                        <div data-seller-order-card="{{ $mappedSellerTab }}"
                            style="padding: 1.5rem 1.75rem; {{ !$loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                            <div
                                style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                        <span
                                            style="font-size: 0.9rem; font-weight: 800; color: #18181b;">{{ $order->invoice_number }}</span>
                                        <span style="color: #d4d4d8;">&bull;</span>
                                        <span style="font-size: 0.75rem; font-weight: 600; color: #52525b;">Pembeli:
                                            {{ $order->user->name ?? '-' }}</span>
                                        <span style="color: #d4d4d8;">&bull;</span>
                                        <span
                                            style="font-size: 0.72rem; color: #a1a1aa;">{{ $order->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.35rem 0 0;">
                                        Kurir: <strong style="color: #3f3f46;">{{ $order->courier }}
                                            ({{ $order->shipping_service }})
                                        </strong>
                                        &bull; {{ $order->shipping_address }}
                                    </p>
                                </div>

                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    @if ($order->payment_status === 'paid')
                                        <span
                                            style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                            Pembayaran Lunas
                                        </span>
                                    @elseif ($order->order_status === 'cancelled')
                                        <span
                                            style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #fef2f2; color: #dc2626; font-size: 0.7rem; font-weight: 700;">
                                            Dibatalkan
                                        </span>
                                    @else
                                        <span
                                            style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700;">
                                            Belum Dibayar
                                        </span>
                                    @endif

                                    <span
                                        style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #f4f4f5; color: #18181b; font-size: 0.7rem; font-weight: 700;">
                                        {{ $orderStatusLabels[$order->order_status] ?? ucfirst($order->order_status) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Item Produk dalam Pesanan --}}
                            <div
                                style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 0.85rem 1rem; margin-bottom: 1rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                                <div style="font-size: 0.75rem; color: #3f3f46;">
                                    @foreach ($order->items as $item)
                                        <span style="display: inline-block; margin-right: 0.85rem;">
                                            <strong>{{ $item->product->name ?? 'Produk' }}</strong>
                                            (&times;{{ $item->quantity }})
                                        </span>
                                    @endforeach
                                </div>
                                <span style="font-size: 0.875rem; font-weight: 800; color: #059669;">
                                    Total: Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- Form Update Resi & Kirim Pesanan --}}
                            @if ($order->payment_status === 'paid' && in_array($order->order_status, ['processing', 'shipped']))
                                <form action="{{ route('seller.orders.update-status', $order) }}" method="POST"
                                    style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="order_status" value="shipped">
                                    <input type="text" name="tracking_number" value="{{ $order->tracking_number }}"
                                        placeholder="{{ $order->courier === 'PICKUP' ? 'Catatan titik temu / kode ambil (opsional)' : 'Masukkan nomor resi pengiriman...' }}"
                                        style="flex: 1; min-width: 14rem; padding: 0.65rem 0.95rem; border-radius: 0.85rem; border: 1px solid #d4d4d8; font-size: 0.78rem; color: #18181b;">
                                    <button type="submit"
                                        style="padding: 0.68rem 1.3rem; border-radius: 9999px; border: none; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                        class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                                        {{ $order->order_status === 'shipped' ? 'Perbarui Resi' : 'Kirim Pesanan & Simpan Resi' }}
                                    </button>
                                </form>
                            @elseif($order->tracking_number)
                                <p style="font-size: 0.75rem; color: #047857; font-weight: 600; margin: 0;">
                                    No. Resi / Catatan: {{ $order->tracking_number }}
                                </p>
                            @endif

                            {{-- Ulasan Pembeli (Muncul Jika Pembeli Sudah Memberi Rating) --}}
                            @if ($order->reviews->isNotEmpty())
                                <div
                                    style="margin-top: 0.95rem; padding: 0.95rem 1.15rem; border-radius: 1rem; background-color: #fffbeb; border: 1px solid #fde68a;">
                                    <span
                                        style="display: block; font-size: 0.68rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #92400e; margin-bottom: 0.5rem;">
                                        Ulasan Pembeli
                                    </span>
                                    <div style="display: flex; flex-direction: column; gap: 0.55rem;">
                                        @foreach ($order->reviews as $review)
                                            <div style="font-size: 0.8rem; color: #18181b;">
                                                <div
                                                    style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem;">
                                                    <strong>{{ $review->product->name ?? 'Produk' }}</strong>
                                                    <span style="color: #f59e0b; font-size: 0.85rem;">
                                                        @for ($s = 1; $s <= 5; $s++)
                                                            {{ $s <= $review->rating ? '★' : '☆' }}
                                                        @endfor
                                                    </span>
                                                    <span
                                                        style="font-size: 0.72rem; font-weight: 700; color: #78350f;">({{ $review->rating }}/5)</span>
                                                </div>
                                                @if ($review->comment)
                                                    <p
                                                        style="margin: 0.25rem 0 0; font-size: 0.78rem; color: #52525b; font-style: italic;">
                                                        &ldquo;{{ $review->comment }}&rdquo;
                                                    </p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                {{-- Empty State Sub-Tab Pesanan Toko --}}
                <div id="sellerEmptyOrderFilter"
                    style="display: none; padding: 2.5rem 1.5rem; text-align: center;">
                    <p style="font-size: 0.875rem; font-weight: 700; color: #18181b; margin: 0 0 0.3rem;">
                        Tidak ada pesanan pada status ini
                    </p>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0;">
                        Pilih tab status lainnya untuk melihat pesanan toko.
                    </p>
                </div>
            @endif
        </div>
    </div>

    <script>
        function switchSellerTab(tabName) {
            const isOrders = tabName === 'orders';
            const btnProducts = document.getElementById('tabBtnProducts');
            const btnOrders = document.getElementById('tabBtnOrders');
            const panelProducts = document.getElementById('tabPanelProducts');
            const panelOrders = document.getElementById('tabPanelOrders');

            btnProducts.classList.toggle('is-active', !isOrders);
            btnOrders.classList.toggle('is-active', isOrders);
            btnProducts.setAttribute('aria-selected', String(!isOrders));
            btnOrders.setAttribute('aria-selected', String(isOrders));

            panelProducts.style.display = isOrders ? 'none' : 'block';
            panelOrders.style.display = isOrders ? 'block' : 'none';

            if (window.location.hash !== (isOrders ? '#orders' : '#products')) {
                history.replaceState(null, '', isOrders ? '#orders' : '#products');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.location.hash === '#orders' || window.location.hash === '#pesanan-masuk') {
                switchSellerTab('orders');
            }

            const subTabs = document.querySelectorAll('.seller-order-subtab-btn');
            const orderCards = document.querySelectorAll('[data-seller-order-card]');
            const emptyFilter = document.getElementById('sellerEmptyOrderFilter');

            if (!subTabs.length || !orderCards.length) return;

            subTabs.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetFilter = btn.dataset.sellerOrderFilter;

                    subTabs.forEach((b) => {
                        b.classList.remove('is-active');
                        b.setAttribute('aria-selected', 'false');
                    });
                    btn.classList.add('is-active');
                    btn.setAttribute('aria-selected', 'true');

                    let visible = 0;
                    orderCards.forEach((card) => {
                        const match = targetFilter === 'all' || card.dataset.sellerOrderCard === targetFilter;
                        card.style.display = match ? 'block' : 'none';
                        if (match) visible++;
                    });

                    if (emptyFilter) {
                        emptyFilter.style.display = visible === 0 ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
@endsection