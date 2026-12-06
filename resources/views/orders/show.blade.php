@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->invoice_number . ' — mabitpreneur')

@section('content')
    @php
        $isPickupOrder = strtoupper((string) $order->courier) === 'PICKUP';
        $isCodOrder = $isPickupOrder && str_contains(strtolower((string) $order->shipping_service), 'cod');
    @endphp

    <style>
        .invoice-container {
            max-width: 52rem;
            margin: 0 auto;
        }

        .invoice-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.75rem;
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        .invoice-section {
            padding: 1.75rem;
        }

        @media (min-width: 640px) {
            .invoice-section {
                padding: 2rem 2.25rem;
            }
        }

        .order-item-thumb {
            width: 3.5rem;
            height: 3.5rem;
            min-width: 3.5rem;
            border-radius: 0.875rem;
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

        .cod-notice-box {
            padding: 0.95rem 1.1rem;
            border-radius: 1.1rem;
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 0.78rem;
            line-height: 1.55;
        }
    </style>

    <div class="invoice-container">
        {{-- Navigasi Atas --}}
        <div
            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1.25rem;">
            <a href="{{ route('orders.index') }}"
                style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.8125rem; font-weight: 600; color: #52525b; text-decoration: none;">
                <span>&larr;</span>
                <span>Semua Pesanan Saya</span>
            </a>

            <span style="font-size: 0.75rem; color: #71717a;">
                Dibuat pada <strong style="color: #3f3f46;">{{ $order->created_at->format('d M Y, H:i') }}</strong>
            </span>
        </div>

        <div class="invoice-card">
            {{-- Header Invoice & Status --}}
            <div class="invoice-section"
                style="background: linear-gradient(to bottom right, #fafafa, #ffffff); border-bottom: 1px solid #f4f4f5;">
                <div
                    style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1rem;">
                    <div>
                        <span
                            style="display: block; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase; color: #a1a1aa; margin-bottom: 0.3rem;">
                            Nomor Invoice
                        </span>
                        <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap;">
                            <h1
                                style="font-size: 1.35rem; font-weight: 800; color: #18181b; margin: 0; letter-spacing: -0.01em;">
                                {{ $order->invoice_number }}
                            </h1>
                            <button type="button"
                                onclick="navigator.clipboard.writeText('{{ $order->invoice_number }}'); window.showToast && window.showToast('Nomor invoice disalin.');"
                                style="padding: 0.25rem 0.65rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #52525b; font-size: 0.7rem; font-weight: 600; cursor: pointer;">
                                Salin
                            </button>
                        </div>

                        <div
                            style="margin-top: 0.75rem; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.3rem 0.8rem; border-radius: 9999px; background-color: #ffffff; border: 1px solid #e4e4e7; font-size: 0.75rem; color: #52525b;">
                            <span
                                style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                            <span>Penjual: <strong style="color: #18181b;">{{ $order->store->name }}</strong></span>
                        </div>
                    </div>

                    {{-- Badge Status --}}
                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                        @if ($order->payment_status === 'paid')
                            <span
                                style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.75rem; font-weight: 700;">
                                <span
                                    style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                                Pembayaran Lunas
                            </span>
                        @elseif (in_array($order->payment_status, ['expired', 'failed', 'cancelled'], true) || $order->order_status === 'cancelled')
                            <span
                                style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #fef2f2; border: 1px solid #fecaca; color: #dc2626; font-size: 0.75rem; font-weight: 700;">
                                <span
                                    style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #ef4444;"></span>
                                Dibatalkan / Tidak Dibayar
                            </span>
                        @elseif ($isCodOrder)
                            <span
                                style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.75rem; font-weight: 700;">
                                <span
                                    style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                                COD — Bayar di Tempat
                            </span>
                        @else
                            <span
                                style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; font-size: 0.75rem; font-weight: 700;">
                                <span
                                    style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #f59e0b;"></span>
                                Menunggu Pembayaran
                            </span>
                        @endif

                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu Konfirmasi',
                                'processing' => 'Sedang Dikemas',
                                'shipped' => 'Dalam Pengiriman',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];
                        @endphp
                        <span
                            style="padding: 0.4rem 0.85rem; border-radius: 9999px; background-color: #f4f4f5; color: #3f3f46; font-size: 0.75rem; font-weight: 600;">
                            {{ $statusLabels[$order->order_status] ?? ucfirst($order->order_status) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Isi Utama Invoice --}}
            <div class="invoice-section" style="display: flex; flex-direction: column; gap: 1.75rem;">
                {{-- Info Khusus COD Ambil di Kampus --}}
                @if ($isCodOrder && $order->payment_status !== 'paid' && $order->order_status !== 'cancelled')
                    <div class="cod-notice-box">
                        <strong>Pembayaran COD (Ambil di Kampus):</strong> Kamu tidak perlu membayar online sekarang.
                        Siapkan uang pas sejumlah <strong>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>
                        dan serahkan langsung kepada penjual saat ketemuan sesuai titik temu yang disepakati.
                    </div>
                @endif

                {{-- 1. Rincian Produk --}}
                <div>
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.85rem;">
                        <h2
                            style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a; margin: 0;">
                            Rincian Produk
                        </h2>
                        <span style="font-size: 0.75rem; color: #a1a1aa;">{{ $order->items->sum('quantity') }} item</span>
                    </div>

                    <div style="border: 1px solid #e4e4e7; border-radius: 1.15rem; overflow: hidden;">
                        @foreach ($order->items as $item)
                            <div
                                style="padding: 1rem 1.15rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; {{ !$loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                                <div style="display: flex; align-items: center; gap: 0.85rem; min-width: 0;">
                                    <div class="order-item-thumb">
                                        @if ($item->product && $item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}">
                                        @else
                                            <span style="font-weight: 700; color: #a1a1aa; font-size: 0.9rem;">
                                                {{ strtoupper(substr($item->product->name ?? 'P', 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div style="min-width: 0;">
                                        <p
                                            style="font-size: 0.875rem; font-weight: 700; color: #18181b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $item->product->name ?? 'Produk' }}
                                        </p>
                                        <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                                            {{ $item->quantity }} &times; Rp
                                            {{ number_format($item->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <span
                                    style="font-size: 0.875rem; font-weight: 700; color: #18181b; white-space: nowrap; flex-shrink: 0;">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- 2. Informasi Pengiriman --}}
                <div>
                    <h2
                        style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a; margin: 0 0 0.85rem;">
                        Informasi Pengiriman
                    </h2>

                    <div
                        style="background-color: #fafafa; border: 1px solid #e4e4e7; border-radius: 1.15rem; padding: 1.15rem 1.25rem; display: flex; flex-direction: column; gap: 0.5rem;">
                        <div
                            style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem;">
                            <span style="font-size: 0.8125rem; font-weight: 700; color: #18181b;">
                                {{ $order->courier }} &mdash; {{ $order->shipping_service }}
                            </span>
                            @if ($order->tracking_number)
                                <span
                                    style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                    Resi: {{ $order->tracking_number }}
                                </span>
                            @endif
                        </div>

                        <p style="font-size: 0.8125rem; color: #52525b; margin: 0; line-height: 1.55;">
                            {{ $order->shipping_address }}
                        </p>
                    </div>
                </div>

                {{-- 3. Rincian Pembayaran --}}
                <div
                    style="background-color: #fafafa; border: 1px solid #e4e4e7; border-radius: 1.15rem; padding: 1.25rem; display: flex; flex-direction: column; gap: 0.7rem;">
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; font-size: 0.8125rem; color: #52525b;">
                        <span>Subtotal Produk</span>
                        <span style="font-weight: 600; color: #18181b;">Rp
                            {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>

                    <div
                        style="display: flex; align-items: center; justify-content: space-between; font-size: 0.8125rem; color: #52525b;">
                        <span>Ongkos Kirim</span>
                        <span style="font-weight: 600; color: #18181b;">Rp
                            {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>

                    <div
                        style="display: flex; align-items: center; justify-content: space-between; font-size: 0.8125rem; color: #52525b;">
                        <span>Metode Pembayaran</span>
                        <span style="font-weight: 700; color: #18181b;">
                            {{ $isCodOrder ? 'COD / Bayar di Tempat' : 'Midtrans / Online' }}
                        </span>
                    </div>

                    <div
                        style="display: flex; align-items: center; justify-content: space-between; padding-top: 0.85rem; margin-top: 0.2rem; border-top: 1px dashed #d4d4d8;">
                        <span style="font-size: 0.9375rem; font-weight: 800; color: #18181b;">Total Pembayaran</span>
                        <span style="font-size: 1.25rem; font-weight: 800; color: #059669;">
                            Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- 4. Tombol Pembayaran Midtrans (Jika Belum Dibayar, Bukan COD, & Belum Dibatalkan) --}}
                @if ($order->payment_status === 'unpaid' && !$isCodOrder && $order->order_status !== 'cancelled')
                    <div style="padding-top: 0.25rem;">
                        <button type="button" id="payButton"
                            style="width: 100%; padding: 1rem 1.5rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; font-size: 0.875rem; font-weight: 700;"
                            class="bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-sm cursor-pointer active:scale-[0.99]">
                            <span>Bayar Sekarang via Midtrans</span>
                            <span>&rarr;</span>
                        </button>
                        <p style="text-align: center; font-size: 0.7rem; color: #a1a1aa; margin: 0.65rem 0 0;">
                            Pembayaran diproses aman dan terverifikasi otomatis oleh Midtrans.
                        </p>
                    </div>
                @endif

                {{-- 5. Tombol Konfirmasi Pesanan Diterima (Jika Sudah Dikirim Penjual) --}}
                @if ($order->order_status === 'shipped')
                    <form action="{{ route('orders.complete', $order) }}" method="POST" style="padding-top: 0.25rem;">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            style="width: 100%; padding: 0.95rem 1.5rem; border-radius: 9999px; border: none; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; font-size: 0.875rem; font-weight: 700;"
                            class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-sm cursor-pointer">
                            <span>Konfirmasi Pesanan Diterima</span>
                            <span>&#10003;</span>
                        </button>
                    </form>
                @endif

                {{-- 6. Tombol Batalkan Pesanan (Jika Masih Pending & Belum Lunas) --}}
                @if ($order->order_status === 'pending' && $order->payment_status !== 'paid')
                    <form action="{{ route('orders.cancel', $order) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin membatalkan pesanan {{ $order->invoice_number }}? Stok produk akan dikembalikan.');"
                        style="padding-top: 0.25rem;">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            style="width: 100%; padding: 0.9rem 1.5rem; border-radius: 9999px; border: 1px solid #fecaca; background-color: #fef2f2; color: #dc2626; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem; font-size: 0.85rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;">
                            <span>Batalkan Pesanan</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Form Ulasan & Rating Produk (Muncul Jika Status Pesanan Completed) --}}
        @if ($order->order_status === 'completed')
            @php
                $existingReviews = $order->reviews->keyBy('product_id');
            @endphp
            <div class="invoice-card" style="margin-top: 1.75rem;">
                <div class="invoice-section">
                    <div style="padding-bottom: 1rem; margin-bottom: 1.35rem; border-bottom: 1px solid #f4f4f5;">
                        <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Beri Ulasan &amp;
                            Rating Produk</h2>
                        <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                            Bagikan pengalaman belanjamu untuk membantu pembeli lain dan mendukung toko mahasiswa.
                        </p>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                        @foreach ($order->items as $item)
                            @php
                                $userReview = $existingReviews->get($item->product_id);
                                $currentRating =
                                    old('product_id') == $item->product_id
                                        ? (int) old('rating', 5)
                                        : $userReview->rating ?? 5;
                            @endphp

                            <div
                                style="padding: 1.25rem; border-radius: 1.25rem; background-color: #fafafa; border: 1px solid #e4e4e7;">
                                <div
                                    style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 1rem;">
                                    <div>
                                        <strong
                                            style="font-size: 0.9rem; color: #18181b;">{{ $item->product->name ?? 'Produk' }}</strong>
                                        <span style="display: block; font-size: 0.72rem; color: #71717a;">Jumlah dibeli:
                                            {{ $item->quantity }} item</span>
                                    </div>
                                    @if ($userReview)
                                        <span
                                            style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                            Sudah Diulas ({{ $userReview->rating }}/5)
                                        </span>
                                    @endif
                                </div>

                                <form action="{{ route('orders.reviews.store', $order) }}" method="POST"
                                    style="display: flex; flex-direction: column; gap: 0.85rem;">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                    <input type="hidden" name="rating" value="{{ $currentRating }}"
                                        class="rating-value-input">

                                    {{-- Pemilih Bintang 1-5 --}}
                                    <div>
                                        <span
                                            style="display: block; font-size: 0.72rem; font-weight: 700; color: #52525b; margin-bottom: 0.35rem;">Pilih
                                            Rating Bintang</span>
                                        <div class="star-picker"
                                            style="display: inline-flex; align-items: center; gap: 0.3rem;">
                                            @for ($star = 1; $star <= 5; $star++)
                                                <button type="button" data-star="{{ $star }}" class="star-btn"
                                                    style="background: none; border: none; padding: 0; font-size: 1.6rem; line-height: 1; cursor: pointer; color: {{ $star <= $currentRating ? '#f59e0b' : '#d4d4d8' }}; transition: transform 0.1s ease;">
                                                    &#9733;
                                                </button>
                                            @endfor
                                        </div>
                                    </div>

                                    {{-- Komentar Ulasan --}}
                                    <div>
                                        <textarea name="comment" rows="2"
                                            placeholder="Tulis ulasan singkat tentang kualitas produk, rasa, atau kemasan..."
                                            style="width: 100%; padding: 0.7rem 0.9rem; border-radius: 0.85rem; border: 1px solid #d4d4d8; background-color: #ffffff; font-size: 0.8125rem; color: #18181b; resize: vertical;">{{ $userReview->comment ?? '' }}</textarea>
                                    </div>

                                    <div style="display: flex; justify-content: flex-end;">
                                        <button type="submit"
                                            style="padding: 0.65rem 1.35rem; border-radius: 9999px; border: none; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                            class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                                            {{ $userReview ? 'Perbarui Ulasan' : 'Kirim Ulasan' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if ($order->payment_status === 'unpaid' && !$isCodOrder && $order->order_status !== 'cancelled')
        @php
            $midtransClientKey = config('services.midtrans.client_key');
            $midtransSnapJs = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js';
        @endphp

        @if ($midtransClientKey)
            <script src="{{ $midtransSnapJs }}" data-client-key="{{ $midtransClientKey }}"></script>
        @endif

        {{-- Modal Simulasi Pembayaran (Muncul otomatis jika Midtrans Key belum diisi) --}}
        <div id="simPaymentModal"
            style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(24, 24, 27, 0.55); backdrop-filter: blur(4px); align-items: center; justify-content: center; padding: 1rem;">
            <div
                style="background: #ffffff; border-radius: 1.5rem; max-width: 26rem; width: 100%; padding: 1.75rem; border: 1px solid #e4e4e7; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.2);">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1rem;">
                    <span
                        style="padding: 0.25rem 0.7rem; border-radius: 9999px; background: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">
                        Simulasi Gateway Pembayaran
                    </span>
                    <button type="button" onclick="document.getElementById('simPaymentModal').style.display='none'"
                        style="background: none; border: none; color: #a1a1aa; font-size: 1.1rem; cursor: pointer;">&times;</button>
                </div>

                <h3 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0 0 0.35rem;">Konfirmasi
                    Pembayaran</h3>
                <p style="font-size: 0.75rem; color: #71717a; margin: 0 0 1.1rem; line-height: 1.5;">
                    Tagihan <strong>{{ $order->invoice_number }}</strong> sebesar
                    <strong style="color: #059669;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>.
                </p>

                <div
                    style="background: #fafafa; border: 1px solid #e4e4e7; border-radius: 1rem; padding: 0.85rem 1rem; font-size: 0.75rem; color: #52525b; margin-bottom: 1.25rem;">
                    Pilih metode simulasi: <strong>QRIS / Transfer Virtual Account</strong>
                </div>

                <div style="display: flex; gap: 0.65rem;">
                    <button type="button" onclick="document.getElementById('simPaymentModal').style.display='none'"
                        style="flex: 1; padding: 0.75rem; border-radius: 9999px; border: 1px solid #e4e4e7; background: #ffffff; color: #52525b; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
                        Batal
                    </button>
                    <button type="button" id="confirmSimPayBtn"
                        style="flex: 1.4; padding: 0.75rem; border-radius: 9999px; border: none; background: #059669; color: #ffffff; font-size: 0.75rem; font-weight: 700; cursor: pointer;">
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
                        payButton.textContent = 'Mengonfirmasi pembayaran...';
                    }
                    await finalizeOrderPayment();
                }
            });

            if (payButton) {
                payButton.addEventListener('click', async () => {
                    const originalHTML = payButton.innerHTML;
                    payButton.disabled = true;
                    payButton.textContent = 'Memproses pembayaran...';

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
