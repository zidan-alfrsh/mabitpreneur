@extends('layouts.app')

@section('title', 'Pesanan Saya — mabitpreneur')

@section('content')
    @php
        $ordersCollection = collect($orders);

        $statusTabs = [
            'all' => [
                'label' => 'Semua',
                'filter' => fn($o) => true,
            ],
            'pending' => [
                'label' => 'Menunggu',
                'filter' => fn($o) => in_array($o->order_status, ['pending', 'processing'], true),
            ],
            'shipped' => [
                'label' => 'Dikirim',
                'filter' => fn($o) => $o->order_status === 'shipped',
            ],
            'completed' => [
                'label' => 'Selesai',
                'filter' => fn($o) => $o->order_status === 'completed',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'filter' => fn($o) => in_array($o->order_status, ['cancelled', 'canceled', 'expired', 'failed'], true),
            ],
        ];

        $statusBadgeMap = [
            'pending' => ['label' => 'Menunggu Konfirmasi', 'color' => '#d97706'],
            'processing' => ['label' => 'Sedang Dikemas', 'color' => '#2563eb'],
            'shipped' => ['label' => 'Dalam Pengiriman', 'color' => '#059669'],
            'completed' => ['label' => 'Selesai', 'color' => '#059669'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => '#dc2626'],
        ];
    @endphp

    <style>
        .orders-wrap {
            max-width: 56rem;
            margin: 0 auto;
            padding-bottom: 1.5rem;
        }

        .orders-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            margin-bottom: 0.65rem;
        }

        .order-tabs-scroll {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            overflow-x: auto;
            scrollbar-width: none;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.85rem;
            padding: 0.2rem 0.45rem 0;
            margin-bottom: 0.7rem;
        }

        .order-tabs-scroll::-webkit-scrollbar {
            display: none;
        }

        .order-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.62rem 0.65rem;
            border: none;
            border-bottom: 2px solid transparent;
            background: transparent;
            color: #52525b;
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            transition: color 0.15s ease, border-color 0.15s ease;
        }

        .order-tab-btn:hover {
            color: #059669;
        }

        .order-tab-btn.is-active {
            color: #059669;
            font-weight: 700;
            border-bottom-color: #059669;
        }

        .order-tab-count {
            font-size: 0.68rem;
            font-weight: 700;
            padding: 0.05rem 0.38rem;
            border-radius: 9999px;
            background-color: #f4f4f5;
            color: #52525b;
        }

        .order-tab-btn.is-active .order-tab-count {
            background-color: #ecfdf5;
            color: #047857;
        }

        .order-shop-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.9rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .order-shop-header {
            padding: 0.65rem 0.85rem;
            border-bottom: 1px solid #f4f4f5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            min-width: 0;
        }

        .order-item-row {
            padding: 0.7rem 0.85rem;
            display: flex;
            align-items: flex-start;
            gap: 0.65rem;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid #f4f4f5;
            transition: background-color 0.15s ease;
        }

        .order-item-row:hover {
            background-color: #fafafa;
        }

        .order-thumb {
            width: 3.75rem;
            height: 3.75rem;
            min-width: 3.75rem;
            border-radius: 0.5rem;
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .order-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .order-card-footer {
            padding: 0.65rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .order-footer-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.45rem;
        }

        .btn-order-outline {
            padding: 0.45rem 0.85rem;
            border-radius: 0.45rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #27272a;
            font-size: 0.75rem;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-order-outline:hover {
            border-color: #a1a1aa;
            background-color: #fafafa;
        }

        .btn-order-primary {
            padding: 0.45rem 0.95rem;
            border-radius: 0.45rem;
            border: 1px solid #059669;
            background-color: #ffffff;
            color: #059669;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-order-primary:hover {
            background-color: #059669;
            color: #ffffff;
        }
    </style>

    <div class="orders-wrap">
        {{-- Header --}}
        <div class="orders-header">
            <div style="display: flex; align-items: flex-start; gap: 0.5rem; min-width: 0;">
                <a href="{{ route('home') }}" id="ordersBackBtn" title="Kembali" aria-label="Kembali"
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
                        Pesanan <span style="color: #059669;">Saya</span>
                    </h1>
                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.18rem 0 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                        class="sm:text-xs">
                        Pantau status pesanan, pengiriman, dan rincian tagihanmu.
                    </p>
                </div>
            </div>
        </div>

        @if ($ordersCollection->isEmpty())
            <div class="bg-white rounded-2xl border border-zinc-200/80 shadow-xs"
                style="padding: 3rem 1.5rem; text-align: center;">
                <p class="text-sm text-zinc-500" style="margin-bottom: 1rem;">Kamu belum memiliki riwayat pesanan.</p>
                <a href="{{ route('home') }}#katalog"
                    style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.7rem 1.35rem; border-radius: 0.6rem; text-decoration: none;"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    Mulai Belanja
                </a>
            </div>
        @else
            {{-- Tab Filter Horizontal --}}
            <div class="order-tabs-scroll" role="tablist" aria-label="Filter Status Pesanan">
                @foreach ($statusTabs as $tabKey => $tabInfo)
                    @php
                        $tabCount =
                            $tabKey === 'all'
                                ? $ordersCollection->count()
                                : $ordersCollection->filter($tabInfo['filter'])->count();
                    @endphp
                    <button type="button" role="tab" data-tab="{{ $tabKey }}"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                        class="order-tab-btn {{ $loop->first ? 'is-active' : '' }}">
                        <span>{{ $tabInfo['label'] }}</span>
                        <span class="order-tab-count">{{ $tabCount }}</span>
                    </button>
                @endforeach
            </div>

            {{-- Daftar Kartu Pesanan --}}
            <div id="ordersList" style="display: flex; flex-direction: column; gap: 0.65rem;">
                @foreach ($ordersCollection as $order)
                    @php
                        $mappedTab = match (true) {
                            in_array($order->order_status, ['pending', 'processing'], true) => 'pending',
                            $order->order_status === 'shipped' => 'shipped',
                            $order->order_status === 'completed' => 'completed',
                            in_array($order->order_status, ['cancelled', 'canceled', 'expired', 'failed'], true)
                                => 'cancelled',
                            default => 'pending',
                        };

                        $badge = $statusBadgeMap[$order->order_status] ?? [
                            'label' => ucfirst((string) $order->order_status),
                            'color' => '#52525b',
                        ];

                        $totalQty = $order->items->sum('quantity');
                        $isUnpaidOnline =
                            $order->payment_status === 'unpaid' &&
                            strtoupper((string) $order->courier) !== 'PICKUP' &&
                            !in_array($order->order_status, ['cancelled', 'canceled', 'expired', 'failed'], true);
                    @endphp

                    <div data-order-tab="{{ $mappedTab }}" class="order-shop-card">
                        {{-- Header Toko + Status --}}
                        <div class="order-shop-header">
                            <div style="display: flex; align-items: center; gap: 0.4rem; min-width: 0;">
                                <span
                                    style="padding: 0.1rem 0.35rem; border-radius: 0.25rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.625rem; font-weight: 800; flex-shrink: 0;">
                                    TOKO
                                </span>
                                <span
                                    style="font-size: 0.8rem; font-weight: 700; color: #18181b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $order->store->name ?? 'Toko' }}
                                </span>
                            </div>

                            <span
                                style="font-size: 0.72rem; font-weight: 600; color: {{ $badge['color'] }}; white-space: nowrap; flex-shrink: 0;">
                                {{ $badge['label'] }}
                            </span>
                        </div>

                        {{-- Baris Info Invoice & Waktu --}}
                        <div
                            style="padding: 0.4rem 0.85rem; background-color: #fafafa; border-bottom: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; font-size: 0.6875rem; color: #71717a;">
                            <span
                                style="font-weight: 700; color: #3f3f46; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $order->invoice_number }}
                            </span>
                            <span style="white-space: nowrap; flex-shrink: 0;">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        {{-- Daftar Produk --}}
                        @foreach ($order->items as $item)
                            <a href="{{ route('orders.show', $order) }}" class="order-item-row">
                                <div class="order-thumb">
                                    @if ($item->product && $item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                            alt="{{ $item->product->name }}">
                                    @else
                                        <span style="font-weight: 700; color: #a1a1aa; font-size: 0.85rem;">
                                            {{ strtoupper(substr($item->product->name ?? 'P', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>

                                <div style="min-width: 0; flex: 1;">
                                    <p
                                        style="font-size: 0.8rem; font-weight: 600; color: #18181b; margin: 0; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $item->product->name ?? 'Produk' }}
                                    </p>
                                    <div
                                        style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-top: 0.25rem; font-size: 0.7rem; color: #71717a;">
                                        <span>{{ $order->courier }} &bull; {{ $order->shipping_service }}</span>
                                        <span style="font-weight: 600; color: #52525b;">x{{ $item->quantity }}</span>
                                    </div>
                                    <div style="text-align: right; margin-top: 0.25rem;">
                                        <span style="font-size: 0.8rem; font-weight: 700; color: #18181b;">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        {{-- Footer: Total Tagihan & Tombol Aksi --}}
                        <div class="order-card-footer">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                                <span style="font-size: 0.7rem; color: #71717a;">
                                    {{ $order->payment_status === 'paid' ? 'Pembayaran Lunas' : ($isUnpaidOnline ? 'Menunggu Pembayaran' : 'Status: ' . $badge['label']) }}
                                </span>
                                <div style="font-size: 0.75rem; color: #52525b;">
                                    <span>Total {{ $totalQty }} produk: </span>
                                    <strong style="font-size: 0.85rem; font-weight: 800; color: #059669;">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </strong>
                                </div>
                            </div>

                            <div class="order-footer-actions">
                                <a href="{{ route('home') }}#katalog" class="btn-order-outline">
                                    Beli Lagi
                                </a>
                                <a href="{{ route('orders.show', $order) }}" class="btn-order-primary">
                                    {{ $isUnpaidOnline ? 'Bayar / Rincian' : 'Lihat Rincian' }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty State Saat Tab Tidak Memiliki Pesanan --}}
            <div id="emptyTabState"
                style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 0.9rem; padding: 2.25rem 1.25rem; text-align: center; margin-top: 0.25rem;">
                <p style="font-size: 0.85rem; font-weight: 700; color: #18181b; margin: 0 0 0.25rem;">
                    Tidak ada pesanan pada status ini
                </p>
                <p style="font-size: 0.75rem; color: #71717a; margin: 0;">
                    Coba pilih tab status lain untuk melihat riwayat pesananmu.
                </p>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ordersBackBtn = document.getElementById('ordersBackBtn');
            if (ordersBackBtn) {
                ordersBackBtn.addEventListener('click', (e) => {
                    if (window.history.length > 1) {
                        e.preventDefault();
                        window.history.back();
                    }
                });
            }

            const tabs = document.querySelectorAll('.order-tab-btn');
            const cards = document.querySelectorAll('[data-order-tab]');
            const emptyState = document.getElementById('emptyTabState');

            if (!tabs.length || !cards.length) return;

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const selectedTab = tab.dataset.tab;

                    tabs.forEach((t) => {
                        t.classList.remove('is-active');
                        t.setAttribute('aria-selected', 'false');
                    });
                    tab.classList.add('is-active');
                    tab.setAttribute('aria-selected', 'true');

                    let visibleCount = 0;
                    cards.forEach((card) => {
                        const cardTab = card.dataset.orderTab;
                        const show = selectedTab === 'all' || cardTab === selectedTab;
                        card.style.display = show ? 'block' : 'none';
                        if (show) visibleCount++;
                    });

                    if (emptyState) {
                        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                    }
                });
            });
        });
    </script>
@endsection
