@extends('layouts.app')

@section('title', 'Rincian Pesanan ' . $order->invoice_number . ' — mabitpreneur')

@section('content')
    @php
        $isPickupOrder = strtoupper((string) $order->courier) === 'PICKUP';
        $isCodOrder = $isPickupOrder && str_contains(strtolower((string) $order->shipping_service), 'cod');
        $isCancelledOrFailed =
            in_array($order->payment_status, ['expired', 'failed', 'cancelled'], true) ||
            $order->order_status === 'cancelled';
        $canPayNow = $order->payment_status === 'unpaid' && !$isCodOrder && !$isCancelledOrFailed;
        $canCancelNow = $order->order_status === 'pending' && $order->payment_status !== 'paid';

        $statusLabels = [
            'pending' => 'Menunggu Konfirmasi',
            'processing' => 'Sedang Dikemas',
            'shipped' => 'Dalam Pengiriman',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        ];
        $orderStatusText = $statusLabels[$order->order_status] ?? ucfirst($order->order_status);
    @endphp

    <style>
        .order-detail-wrap {
            max-width: 44rem;
            margin: 0 auto;
            padding-bottom: 9rem;
        }

        @media (min-width: 1024px) {
            .order-detail-wrap {
                padding-bottom: 2.5rem;
            }
        }

        .order-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.7rem;
            min-width: 0;
        }

        .order-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            min-height: 2.15rem;
            padding: 0.35rem 0.75rem 0.35rem 0.6rem;
            border-radius: 9999px;
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
            font-size: 0.78rem;
            font-weight: 700;
            color: #18181b;
            text-decoration: none;
            white-space: nowrap;
            flex-shrink: 0;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .order-back-link:hover {
            border-color: #10b981;
            background-color: #ecfdf5;
            color: #047857;
        }

        .order-stack {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .order-panel {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.85rem;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .order-status-banner {
            padding: 0.55rem 0.85rem;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 700;
        }

        .order-status-banner.is-unpaid {
            background-color: #059669;
        }

        .order-status-banner.is-paid {
            background-color: #047857;
        }

        .order-status-banner.is-cod {
            background-color: #059669;
        }

        .order-status-banner.is-cancelled {
            background-color: #dc2626;
        }

        .order-row-item {
            padding: 0.65rem 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            min-width: 0;
        }

        .order-link-row {
            width: 100%;
            background: #ffffff;
            border: none;
            padding: 0.65rem 0.85rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #18181b;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .order-link-row:hover {
            background-color: #fafafa;
        }

        .order-item-thumb {
            width: 3rem;
            height: 3rem;
            min-width: 3rem;
            border-radius: 0.55rem;
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .order-item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .copy-inv-btn {
            padding: 0.18rem 0.55rem;
            border-radius: 0.4rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #3f3f46;
            font-size: 0.6875rem;
            font-weight: 600;
            cursor: pointer;
        }

        .copy-inv-btn:hover {
            border-color: #059669;
            color: #059669;
        }

        .order-action-dock {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 45;
            background-color: #ffffff;
            border-top: 1px solid #e4e4e7;
            padding: 1rem 1rem 2.15rem;
            box-shadow: 0 -4px 16px rgba(0, 0, 0, 0.06);
        }

        @media (min-width: 1024px) {
            .order-action-dock {
                position: static;
                margin-top: 0.9rem;
                margin-bottom: 1.1rem;
                border: 1px solid #e4e4e7;
                border-radius: 0.85rem;
                padding: 1rem 1.1rem;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
            }
        }

        .order-dock-total-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.4rem;
            font-size: 0.78rem;
            color: #52525b;
            margin-bottom: 0.65rem;
        }

        .order-dock-buttons {
            display: flex;
            align-items: stretch;
            gap: 0.55rem;
        }

        .btn-cancel-order {
            flex: 1;
            padding: 0.65rem 0.7rem;
            border-radius: 0.55rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #27272a;
            font-size: 0.8125rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.15s ease;
        }

        .btn-cancel-order:hover {
            border-color: #fca5a5;
            background-color: #fef2f2;
            color: #dc2626;
        }

        .btn-pay-order {
            flex: 1;
            padding: 0.65rem 0.7rem;
            border-radius: 0.55rem;
            border: none;
            background-color: #059669;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            transition: background-color 0.15s ease;
        }

        .btn-pay-order:hover {
            background-color: #047857;
        }

        .cod-banner-note {
            padding: 0.6rem 0.85rem;
            background-color: #ecfdf5;
            border-top: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 0.7rem;
            line-height: 1.4;
        }
    </style>

    <div class="order-detail-wrap">
        {{-- Header Bar --}}
        <div class="order-topbar">
            <a href="{{ route('orders.index') }}" class="order-back-link">
                <span style="color: #059669; font-size: 0.95rem; line-height: 1;">&larr;</span>
                <span>Rincian Pesanan</span>
            </a>

            <span
                style="font-size: 0.6875rem; color: #71717a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ $order->created_at->format('d M Y, H:i') }}
            </span>
        </div>

        <div class="order-stack">
            {{-- 1. Banner Status + Metode Pembayaran --}}
            <div class="order-panel">
                @if ($isCancelledOrFailed)
                    <div class="order-status-banner is-cancelled">
                        <span>Pesanan Dibatalkan / Tidak Dibayar</span>
                        <span style="font-size: 0.65rem; opacity: 0.92; white-space: nowrap;">{{ $orderStatusText }}</span>
                    </div>
                @elseif ($order->payment_status === 'paid')
                    <div class="order-status-banner is-paid">
                        <span>Pembayaran Lunas</span>
                        <span style="font-size: 0.65rem; opacity: 0.92; white-space: nowrap;">{{ $orderStatusText }}</span>
                    </div>
                @elseif ($isCodOrder)
                    <div class="order-status-banner is-cod">
                        <span>COD — Bayar Saat Ketemuan</span>
                        <span style="font-size: 0.65rem; opacity: 0.92; white-space: nowrap;">{{ $orderStatusText }}</span>
                    </div>
                @else
                    <div class="order-status-banner is-unpaid">
                        <span>Menunggu Pembayaran</span>
                        <span style="font-size: 0.65rem; opacity: 0.92; white-space: nowrap;">{{ $orderStatusText }}</span>
                    </div>
                @endif

                <div class="order-row-item">
                    <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex-shrink: 0;">
                        <span style="color: #059669; font-size: 0.9rem; line-height: 1;">&#128179;</span>
                        <span style="font-size: 0.75rem; font-weight: 600; color: #18181b; white-space: nowrap;">
                            {{ $isCodOrder ? 'COD / Bayar di Tempat' : 'Bayar Online via Midtrans' }}
                        </span>
                    </div>
                    <span title="{{ $order->courier }} — {{ $order->shipping_service }}"
                        style="font-size: 0.6875rem; font-weight: 700; color: #059669; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-width: 0;">
                        {{ $order->courier }} &mdash; {{ $order->shipping_service }}
                    </span>
                </div>

                @if ($isCodOrder && $order->payment_status !== 'paid' && !$isCancelledOrFailed)
                    <div class="cod-banner-note">
                        Siapkan uang pas <strong>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong> dan
                        serahkan langsung ke penjual saat ketemuan di titik temu.
                    </div>
                @endif
            </div>

            {{-- 2. Alamat Pengiriman / Titik Temu --}}
            <div class="order-panel" style="padding: 0.7rem 0.85rem;">
                <div style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin-bottom: 0.35rem;">
                    {{ $isPickupOrder ? 'Titik Temu & Penerima' : 'Alamat Pengiriman' }}
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; min-width: 0; flex: 1;">
                        <span style="color: #059669; font-size: 0.9rem; line-height: 1; flex-shrink: 0;">&#128205;</span>
                        <span title="{{ $order->shipping_address }}"
                            style="font-size: 0.75rem; font-weight: 600; color: #18181b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; min-width: 0; display: block;">
                            {{ $order->shipping_address }}
                        </span>
                    </div>

                    @if ($order->tracking_number)
                        <span
                            style="padding: 0.16rem 0.5rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.65rem; font-weight: 700; white-space: nowrap; flex-shrink: 0;">
                            Resi: {{ $order->tracking_number }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- 3. Toko Penjual, Daftar Produk & Rincian Biaya --}}
            <div class="order-panel">
                <div
                    style="padding: 0.65rem 0.85rem; border-bottom: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; min-width: 0;">
                    <div style="display: flex; align-items: center; gap: 0.4rem; min-width: 0;">
                        <span
                            style="padding: 0.12rem 0.38rem; border-radius: 0.25rem; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.625rem; font-weight: 800; flex-shrink: 0;">
                            TOKO
                        </span>
                        <span
                            style="font-size: 0.78rem; font-weight: 700; color: #18181b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $order->store->name }}
                        </span>
                    </div>
                    <span style="font-size: 0.6875rem; color: #71717a; white-space: nowrap; flex-shrink: 0;">
                        {{ $order->items->sum('quantity') }} item
                    </span>
                </div>

                @foreach ($order->items as $item)
                    <div
                        style="padding: 0.65rem 0.85rem; border-bottom: 1px solid #f4f4f5; display: flex; align-items: flex-start; gap: 0.65rem; min-width: 0;">
                        <div class="order-item-thumb">
                            @if ($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="{{ $item->product->name }}">
                            @else
                                <span style="font-weight: 700; color: #a1a1aa; font-size: 0.8rem;">
                                    {{ strtoupper(substr($item->product->name ?? 'P', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div style="min-width: 0; flex: 1;">
                            <p
                                style="font-size: 0.78rem; font-weight: 600; color: #18181b; margin: 0; line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $item->product->name ?? 'Produk' }}
                            </p>
                            <div
                                style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-top: 0.2rem;">
                                <span style="font-size: 0.6875rem; color: #71717a;">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                                <span style="font-size: 0.7rem; font-weight: 600; color: #52525b;">
                                    x{{ $item->quantity }}
                                </span>
                            </div>
                            <div style="text-align: right; margin-top: 0.2rem;">
                                <span style="font-size: 0.78rem; font-weight: 700; color: #18181b;">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Ringkasan Total Pesanan (Bisa Diperluas / Ditutup) --}}
                <div style="padding: 0.65rem 0.85rem;">
                    <button type="button" id="toggleCostBreakdownBtn"
                        style="width: 100%; background: none; border: none; padding: 0; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; cursor: pointer;">
                        <span style="font-size: 0.7rem; color: #71717a;">Rincian biaya</span>
                        <span
                            style="display: inline-flex; align-items: center; gap: 0.3rem; font-size: 0.75rem; font-weight: 700; color: #059669;">
                            <span>Total Pesanan: Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                            <span id="costBreakdownChevron" style="font-size: 0.65rem; color: #71717a;">&#9662;</span>
                        </span>
                    </button>

                    <div id="costBreakdownDetails"
                        style="display: none; margin-top: 0.6rem; padding-top: 0.6rem; border-top: 1px dashed #e4e4e7; font-size: 0.72rem; color: #52525b; flex-direction: column; gap: 0.35rem;">
                        <div style="display: flex; justify-content: space-between;">
                            <span>Subtotal Produk</span>
                            <span style="font-weight: 600; color: #18181b;">Rp
                                {{ number_format($order->total_price, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Ongkos Kirim</span>
                            <span style="font-weight: 600; color: #18181b;">Rp
                                {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span>Metode Pembayaran</span>
                            <span
                                style="font-weight: 700; color: #18181b;">{{ $isCodOrder ? 'COD / Bayar di Tempat' : 'Midtrans / Online' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. Navigasi Cepat --}}
            <div class="order-panel">
                <div style="padding: 0.65rem 0.85rem 0.2rem; font-size: 0.75rem; font-weight: 700; color: #18181b;">
                    Aksi Pesanan
                </div>

                @if ($order->order_status === 'shipped')
                    <form action="{{ route('orders.complete', $order) }}" method="POST"
                        style="padding: 0.35rem 0.85rem 0.65rem;">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            style="width: 100%; padding: 0.6rem 0.85rem; border-radius: 0.5rem; border: none; background-color: #059669; color: #ffffff; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
                            Konfirmasi Pesanan Diterima &#10003;
                        </button>
                    </form>
                @endif

                <a href="{{ route('orders.index') }}" class="order-link-row" style="border-top: 1px solid #f4f4f5;">
                    <span>Lihat Semua Pesanan Saya</span>
                    <span style="color: #a1a1aa;">&rsaquo;</span>
                </a>
            </div>

            {{-- 5. Nomor Pesanan / Invoice + Salin --}}
            <div class="order-panel"
                style="padding: 0.65rem 0.85rem; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                <span style="font-size: 0.75rem; font-weight: 700; color: #18181b;">No. Pesanan</span>
                <div style="display: flex; align-items: center; gap: 0.45rem;">
                    <span style="font-size: 0.72rem; color: #3f3f46; font-weight: 600;">{{ $order->invoice_number }}</span>
                    <button type="button"
                        onclick="navigator.clipboard.writeText('{{ $order->invoice_number }}'); window.showToast && window.showToast('Nomor pesanan disalin.');"
                        class="copy-inv-btn">
                        Salin
                    </button>
                </div>
            </div>

            {{-- 6. Form Ulasan & Rating Produk (Muncul Jika Status Pesanan Completed) --}}
            @if ($order->order_status === 'completed')
                @php
                    $existingReviews = $order->reviews->keyBy('product_id');
                @endphp
                <div class="order-panel" style="padding: 0.85rem;">
                    <div style="padding-bottom: 0.65rem; margin-bottom: 0.75rem; border-bottom: 1px solid #f4f4f5;">
                        <h2 style="font-size: 0.85rem; font-weight: 800; color: #18181b; margin: 0;">Beri Ulasan &amp;
                            Rating Produk</h2>
                        <p style="font-size: 0.7rem; color: #71717a; margin: 0.2rem 0 0;">
                            Bagikan pengalaman belanjamu untuk membantu pembeli lain dan mendukung toko mahasiswa.
                        </p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        @foreach ($order->items as $item)
                            @php
                                $userReview = $existingReviews->get($item->product_id);
                                $currentRating =
                                    old('product_id') == $item->product_id
                                        ? (int) old('rating', 5)
                                        : $userReview->rating ?? 5;
                            @endphp

                            <div
                                style="padding: 0.8rem; border-radius: 0.75rem; background-color: #fafafa; border: 1px solid #e4e4e7;">
                                <div
                                    style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.6rem;">
                                    <div>
                                        <strong
                                            style="font-size: 0.78rem; color: #18181b;">{{ $item->product->name ?? 'Produk' }}</strong>
                                        <span style="display: block; font-size: 0.6875rem; color: #71717a;">Jumlah dibeli:
                                            {{ $item->quantity }} item</span>
                                    </div>
                                    @if ($userReview)
                                        <span
                                            style="padding: 0.18rem 0.55rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.65rem; font-weight: 700;">
                                            Sudah Diulas ({{ $userReview->rating }}/5)
                                        </span>
                                    @endif
                                </div>

                                <form action="{{ route('orders.reviews.store', $order) }}" method="POST"
                                    style="display: flex; flex-direction: column; gap: 0.6rem;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                    <input type="hidden" name="rating" value="{{ $currentRating }}"
                                        class="rating-value-input">

                                    <div class="star-picker"
                                        style="display: inline-flex; align-items: center; gap: 0.25rem;">
                                        @for ($star = 1; $star <= 5; $star++)
                                            <button type="button" data-star="{{ $star }}" class="star-btn"
                                                style="background: none; border: none; padding: 0; font-size: 1.3rem; line-height: 1; cursor: pointer; color: {{ $star <= $currentRating ? '#f59e0b' : '#d4d4d8' }};">
                                                &#9733;
                                            </button>
                                        @endfor
                                    </div>

                                    <textarea name="comment" rows="2" placeholder="Tulis ulasan singkat tentang kualitas produk atau kemasan..."
                                        style="width: 100%; padding: 0.55rem 0.75rem; border-radius: 0.65rem; border: 1px solid #d4d4d8; background-color: #ffffff; font-size: 0.75rem; color: #18181b;">{{ $userReview->comment ?? '' }}</textarea>

                                    <div style="display: flex; justify-content: flex-end;">
                                        <button type="submit"
                                            style="padding: 0.5rem 1rem; border-radius: 0.5rem; border: none; font-size: 0.72rem; font-weight: 700; cursor: pointer;"
                                            class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                                            {{ $userReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Action Bar Bawah (Batalkan Pesanan + Bayar) --}}
        @if ($canCancelNow || $canPayNow)
            <div class="order-action-dock">
                <div class="order-dock-total-row">
                    <span>Total Pembayaran:</span>
                    <strong style="font-size: 0.875rem; font-weight: 800; color: #059669;">
                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="order-dock-buttons">
                    @if ($canCancelNow)
                        <form action="{{ route('orders.cancel', $order) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $order->invoice_number }}? Stok produk akan dikembalikan.');"
                            style="flex: 1; display: flex;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-cancel-order" style="width: 100%;">
                                Batalkan Pesanan
                            </button>
                        </form>
                    @endif

                    @if ($canPayNow)
                        <button type="button" id="payButton" class="btn-pay-order">
                            <span>Bayar</span>
                        </button>
                    @endif
                </div>
            </div>
        @endif
    </div>

    @if ($canPayNow)
        @php
            $midtransClientKey = config('services.midtrans.client_key');
            $midtransSnapJs = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js';
        @endphp

        @if ($midtransClientKey)
            <script src="{{ $midtransSnapJs }}" data-client-key="{{ $midtransClientKey }}"></script>
        @endif

        <div id="simPaymentModal"
            style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(24, 24, 27, 0.55); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem;">
            <div
                style="background: #ffffff; border-radius: 1.15rem; max-width: 24rem; width: 100%; padding: 1.25rem; border: 1px solid #e4e4e7; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                    <span
                        style="padding: 0.2rem 0.6rem; border-radius: 9999px; background: #ecfdf5; color: #047857; font-size: 0.6875rem; font-weight: 700;">
                        Simulasi Gateway Pembayaran
                    </span>
                    <button type="button" onclick="document.getElementById('simPaymentModal').style.display='none'"
                        style="background: none; border: none; color: #a1a1aa; font-size: 1.1rem; cursor: pointer;">&times;</button>
                </div>

                <h3 style="font-size: 0.95rem; font-weight: 800; color: #18181b; margin: 0 0 0.3rem;">Konfirmasi Pembayaran
                </h3>
                <p style="font-size: 0.72rem; color: #71717a; margin: 0 0 0.85rem; line-height: 1.45;">
                    Tagihan <strong>{{ $order->invoice_number }}</strong> sebesar
                    <strong style="color: #059669;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>.
                </p>

                <div
                    style="background: #fafafa; border: 1px solid #e4e4e7; border-radius: 0.75rem; padding: 0.65rem 0.8rem; font-size: 0.72rem; color: #52525b; margin-bottom: 1rem;">
                    Metode simulasi: <strong>QRIS / Transfer Virtual Account</strong>
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button type="button" onclick="document.getElementById('simPaymentModal').style.display='none'"
                        style="flex: 1; padding: 0.6rem; border-radius: 0.5rem; border: 1px solid #e4e4e7; background: #ffffff; color: #52525b; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                        Batal
                    </button>
                    <button type="button" id="confirmSimPayBtn"
                        style="flex: 1.3; padding: 0.6rem; border-radius: 0.5rem; border: none; background: #059669; color: #ffffff; font-size: 0.72rem; font-weight: 700; cursor: pointer;">
                        Selesaikan Pembayaran
                    </button>
                </div>
            </div>
        </div>

        <script>
            const payButton = document.getElementById('payButton');
            const simModal = document.getElementById('simPaymentModal');
            const confirmSimPayBtn = document.getElementById('confirmSimPayBtn');

            async function finalizeOrderPayment() {
                const res = await fetch('{{ route('orders.confirm-paid', $order) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });
                if (res.ok) {
                    const cleanUrl = window.location.origin + window.location.pathname;
                    window.location.replace(cleanUrl);
                }
            }

            document.addEventListener('DOMContentLoaded', async () => {
                const params = new URLSearchParams(window.location.search);
                const txStatus = params.get('transaction_status');
                const statusCode = params.get('status_code');
                const returnedOrderId = params.get('order_id');

                const isSuccessRedirect =
                    (txStatus === 'settlement' || txStatus === 'capture') &&
                    (!statusCode || statusCode === '200') &&
                    (!returnedOrderId || returnedOrderId === '{{ $order->invoice_number }}');

                if (isSuccessRedirect) {
                    if (payButton) {
                        payButton.disabled = true;
                        payButton.textContent = 'Mengonfirmasi...';
                    }
                    await finalizeOrderPayment();
                }
            });

            if (payButton) {
                payButton.addEventListener('click', async () => {
                    const originalHTML = payButton.innerHTML;
                    payButton.disabled = true;
                    payButton.textContent = 'Memproses...';

                    try {
                        const response = await fetch('{{ route('orders.pay', $order) }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                            },
                        });

                        const data = await response.json();

                        if (!response.ok) {
                            window.showToast && window.showToast(data.message || 'Gagal memulai pembayaran.', true);
                            return;
                        }

                        if (data.mode === 'midtrans' && window.snap) {
                            window.snap.pay(data.snap_token, {
                                onSuccess: () => finalizeOrderPayment(),
                                onPending: () => window.showToast && window.showToast(
                                    'Menunggu penyelesaian pembayaran.'),
                                onError: () => window.showToast && window.showToast(
                                    'Pembayaran gagal diproses.', true),
                            });
                        } else {
                            simModal.style.display = 'flex';
                        }
                    } catch (err) {
                        window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
                    } finally {
                        payButton.disabled = false;
                        payButton.innerHTML = originalHTML;
                    }
                });
            }

            if (confirmSimPayBtn) {
                confirmSimPayBtn.addEventListener('click', async () => {
                    confirmSimPayBtn.disabled = true;
                    confirmSimPayBtn.textContent = 'Memverifikasi...';
                    await finalizeOrderPayment();
                });
            }
        </script>
    @endif

    <script>
        const toggleCostBreakdownBtn = document.getElementById('toggleCostBreakdownBtn');
        const costBreakdownDetails = document.getElementById('costBreakdownDetails');
        const costBreakdownChevron = document.getElementById('costBreakdownChevron');

        if (toggleCostBreakdownBtn && costBreakdownDetails) {
            toggleCostBreakdownBtn.addEventListener('click', () => {
                const isOpen = costBreakdownDetails.style.display === 'flex';
                costBreakdownDetails.style.display = isOpen ? 'none' : 'flex';
                if (costBreakdownChevron) {
                    costBreakdownChevron.innerHTML = isOpen ? '&#9662;' : '&#9652;';
                }
            });
        }
    </script>

    @if ($order->order_status === 'completed')
        <script>
            document.querySelectorAll('.star-picker').forEach((picker) => {
                const form = picker.closest('form');
                const hiddenInput = form.querySelector('.rating-value-input');
                const buttons = picker.querySelectorAll('.star-btn');

                function paintStars(rating) {
                    buttons.forEach((btn) => {
                        const val = parseInt(btn.dataset.star, 10);
                        btn.style.color = val <= rating ? '#f59e0b' : '#d4d4d8';
                    });
                }

                buttons.forEach((btn) => {
                    btn.addEventListener('click', () => {
                        const selected = parseInt(btn.dataset.star, 10);
                        hiddenInput.value = selected;
                        paintStars(selected);
                    });
                });
            });
        </script>
    @endif
@endsection
