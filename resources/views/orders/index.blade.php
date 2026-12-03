@extends('layouts.app')

@section('title', 'Pesanan Saya — mabitpreneur')

@section('content')
    @php
        $ordersCollection = collect($orders);

        $statusTabs = [
            'all' => [
                'label' => 'Semua Status',
                'filter' => fn($o) => true,
            ],
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'filter' => fn($o) => in_array($o->order_status, ['pending', 'processing'], true),
            ],
            'shipped' => [
                'label' => 'Dalam Pengiriman',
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
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'bg' => '#fffbeb',
                'border' => '#fde68a',
                'text' => '#b45309',
            ],
            'processing' => [
                'label' => 'Sedang Diproses',
                'bg' => '#eff6ff',
                'border' => '#bfdbfe',
                'text' => '#1d4ed8',
            ],
            'shipped' => ['label' => 'Dalam Pengiriman', 'bg' => '#f0fdf4', 'border' => '#bbf7d0', 'text' => '#15803d'],
            'completed' => ['label' => 'Selesai', 'bg' => '#ecfdf5', 'border' => '#a7f3d0', 'text' => '#047857'],
            'cancelled' => ['label' => 'Dibatalkan', 'bg' => '#fef2f2', 'border' => '#fecaca', 'text' => '#dc2626'],
        ];
    @endphp

    <style>
        .orders-wrap {
            max-width: 60rem;
            margin: 0 auto;
        }

        .order-tabs-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            padding: 0.45rem;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.35rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px -4px rgba(0, 0, 0, 0.04);
        }

        .order-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 0.9rem;
            border-radius: 9999px;
            border: none;
            background: transparent;
            color: #52525b;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }

        .order-tab-btn:hover {
            background-color: #f4f4f5;
            color: #18181b;
        }

        .order-tab-btn.is-active {
            background-color: #18181b;
            color: #ffffff;
            box-shadow: 0 4px 10px -4px rgba(24, 24, 27, 0.35);
        }

        .order-tab-count {
            padding: 0.08rem 0.45rem;
            border-radius: 9999px;
            font-size: 0.68rem;
            font-weight: 800;
            background-color: #f4f4f5;
            color: #3f3f46;
        }

        .order-tab-btn.is-active .order-tab-count {
            background-color: #10b981;
            color: #ffffff;
        }

        .order-detail-card {
            display: block;
            text-decoration: none;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.5rem;
            padding: 1.4rem 1.55rem;
            transition: all 0.16s ease;
            box-shadow: 0 2px 12px -6px rgba(0, 0, 0, 0.04);
        }

        .order-detail-card:hover {
            border-color: #34d399;
            box-shadow: 0 12px 24px -10px rgba(5, 150, 105, 0.14);
            transform: translateY(-1px);
        }

        .order-meta-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 0.65rem 1.25rem;
            padding: 0.95rem 1.1rem;
            background-color: #fafafa;
            border: 1px solid #f4f4f5;
            border-radius: 1.05rem;
            margin-top: 0.9rem;
        }

        @media (min-width: 640px) {
            .order-meta-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
    </style>

    <div class="orders-wrap">
        {{-- Header --}}
        <div
            style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 0.75rem; margin-bottom: 1.35rem;">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">Pesanan Saya
                </h1>
                <p class="text-sm text-zinc-500" style="margin: 0.3rem 0 0;">Pantau status pesanan, metode pembayaran,
                    pengiriman, dan rincian tagihanmu.</p>
            </div>

            <span
                style="padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.72rem; font-weight: 700;">
                Total {{ $ordersCollection->count() }} Pesanan
            </span>
        </div>

        @if ($ordersCollection->isEmpty())
            <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs"
                style="padding: 3.5rem 1.5rem; text-align: center;">
                <p class="text-sm text-zinc-500" style="margin-bottom: 1.25rem;">Kamu belum memiliki riwayat pesanan.</p>
                <a href="{{ route('home') }}#katalog"
                    style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.8rem 1.5rem; border-radius: 9999px; text-decoration: none;"
                    class="bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
                    Mulai Belanja
                </a>
            </div>
        @else
            {{-- Tab Filter Status Pesanan --}}
            <div class="order-tabs-bar" role="tablist" aria-label="Filter Status Pesanan">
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

            {{-- Daftar Pesanan --}}
            <div id="ordersList" style="display: flex; flex-direction: column; gap: 1rem;">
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
                            'bg' => '#f4f4f5',
                            'border' => '#e4e4e7',
                            'text' => '#3f3f46',
                        ];

                        $paymentMethodLabel = strtoupper(
                            (string) ($order->payment_method ??
                                ($order->payment_type ?? ($order->snap_token ? 'Midtrans Snap' : 'Menunggu Metode'))),
                        );
                        if ($paymentMethodLabel === 'MIDTRANS SNAP' || $paymentMethodLabel === '') {
                            $paymentMethodLabel =
                                $order->payment_status === 'paid' ? 'Midtrans (Lunas)' : 'Midtrans (DANA / QRIS / VA)';
                        }
                    @endphp

                    <a href="{{ route('orders.show', $order) }}" data-order-tab="{{ $mappedTab }}"
                        class="order-detail-card">
                        {{-- Baris Atas: Invoice, Toko, Tanggal & Badge Status --}}
                        <div
                            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding-bottom: 0.9rem; border-bottom: 1px solid #f4f4f5;">
                            <div style="display: flex; align-items: center; gap: 0.55rem; flex-wrap: wrap;">
                                <span
                                    style="font-size: 0.875rem; font-weight: 800; color: #18181b;">{{ $order->invoice_number }}</span>
                                <span style="color: #d4d4d8;">&bull;</span>
                                <span
                                    style="font-size: 0.8125rem; font-weight: 700; color: #3f3f46;">{{ $order->store->name ?? 'Toko' }}</span>
                                <span style="color: #d4d4d8;">&bull;</span>
                                <span
                                    style="font-size: 0.75rem; color: #71717a;">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                                @if ($order->payment_status === 'paid')
                                    <span
                                        style="padding: 0.25rem 0.72rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                        Lunas
                                    </span>
                                @elseif(in_array($order->payment_status, ['expired', 'failed', 'cancelled'], true))
                                    <span
                                        style="padding: 0.25rem 0.72rem; border-radius: 9999px; background-color: #fef2f2; border: 1px solid #fecaca; color: #dc2626; font-size: 0.7rem; font-weight: 700;">
                                        {{ ucfirst((string) $order->payment_status) }}
                                    </span>
                                @else
                                    <span
                                        style="padding: 0.25rem 0.72rem; border-radius: 9999px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; font-size: 0.7rem; font-weight: 700;">
                                        Menunggu Pembayaran
                                    </span>
                                @endif

                                <span
                                    style="padding: 0.25rem 0.72rem; border-radius: 9999px; background-color: {{ $badge['bg'] }}; border: 1px solid {{ $badge['border'] }}; color: {{ $badge['text'] }}; font-size: 0.7rem; font-weight: 700;">
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                        </div>

                        {{-- Daftar Produk Ringkas --}}
                        <div style="padding-top: 0.85rem; display: flex; flex-direction: column; gap: 0.35rem;">
                            @foreach ($order->items as $item)
                                <div
                                    style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; font-size: 0.8rem;">
                                    <span style="color: #27272a; font-weight: 600;">
                                        {{ $item->product->name ?? 'Produk' }}
                                        <span style="color: #71717a; font-weight: 500;">&times;
                                            {{ $item->quantity }}</span>
                                    </span>
                                    <span style="color: #52525b; font-weight: 600; white-space: nowrap;">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        {{-- Grid Detail: Metode Pembayaran, Pengiriman & Resi --}}
                        <div class="order-meta-grid">
                            <div>
                                <span
                                    style="display: block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #a1a1aa;">
                                    Metode Pembayaran
                                </span>
                                <span
                                    style="display: block; font-size: 0.78rem; font-weight: 700; color: #18181b; margin-top: 0.15rem;">
                                    {{ $paymentMethodLabel }}
                                </span>
                            </div>

                            <div>
                                <span
                                    style="display: block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #a1a1aa;">
                                    Kurir &amp; Pengiriman
                                </span>
                                <span
                                    style="display: block; font-size: 0.78rem; font-weight: 700; color: #18181b; margin-top: 0.15rem;">
                                    {{ $order->courier }} ({{ $order->shipping_service }})
                                </span>
                            </div>

                            <div>
                                <span
                                    style="display: block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #a1a1aa;">
                                    Nomor Resi
                                </span>
                                <span
                                    style="display: block; font-size: 0.78rem; font-weight: 700; color: {{ $order->tracking_number ? '#047857' : '#71717a' }}; margin-top: 0.15rem;">
                                    {{ $order->tracking_number ?: 'Belum diinput' }}
                                </span>
                            </div>
                        </div>

                        {{-- Baris Bawah: Rincian Ongkir & Total Tagihan --}}
                        <div
                            style="padding-top: 0.95rem; margin-top: 0.85rem; border-top: 1px dashed #e4e4e7; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                            <div style="font-size: 0.75rem; color: #71717a;">
                                <span>Subtotal: <strong style="color: #3f3f46;">Rp
                                        {{ number_format($order->total_price, 0, ',', '.') }}</strong></span>
                                <span style="margin: 0 0.4rem;">&bull;</span>
                                <span>Ongkir: <strong style="color: #3f3f46;">Rp
                                        {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong></span>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.85rem;">
                                <div style="text-align: right;">
                                    <span style="display: block; font-size: 0.68rem; color: #a1a1aa;">Total Tagihan</span>
                                    <span style="font-size: 1rem; font-weight: 800; color: #059669;">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </span>
                                </div>
                                <span style="font-size: 0.75rem; font-weight: 700; color: #18181b;">
                                    Detail &rarr;
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Empty State Saat Tab Tidak Memiliki Pesanan --}}
            <div id="emptyTabState"
                style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.5rem; padding: 2.75rem 1.5rem; text-align: center; margin-top: 0.25rem;">
                <p style="font-size: 0.875rem; font-weight: 700; color: #18181b; margin: 0 0 0.35rem;">
                    Tidak ada pesanan pada status ini
                </p>
                <p style="font-size: 0.78rem; color: #71717a; margin: 0;">
                    Coba pilih tab status lain untuk melihat riwayat pesananmu.
                </p>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.order-tab-btn');
            const cards = document.querySelectorAll('.order-detail-card');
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
