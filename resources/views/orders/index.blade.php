@extends('layouts.app')

@section('title', 'Pesanan Saya — mabitpreneur')

@section('content')
<div style="max-width: 56rem; margin: 0 auto;">
    <div style="margin-bottom: 1.75rem;">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">Pesanan Saya</h1>
        <p class="text-sm text-zinc-500" style="margin: 0.3rem 0 0;">Pantau status pembayaran dan pengiriman pesananmu.</p>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 3.5rem 1.5rem; text-align: center;">
            <p class="text-sm text-zinc-500" style="margin-bottom: 1.25rem;">Kamu belum memiliki riwayat pesanan.</p>
            <a href="{{ route('home') }}#katalog"
               style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.8rem 1.5rem; border-radius: 9999px; text-decoration: none;"
               class="bg-zinc-900 hover:bg-emerald-600 text-white text-xs font-bold transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @foreach($orders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   style="display: block; text-decoration: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.5rem; padding: 1.35rem 1.5rem; transition: all 0.15s ease;"
                   class="hover:border-emerald-400 hover:shadow-md">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; padding-bottom: 0.9rem; border-bottom: 1px solid #f4f4f5;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                            <span style="font-size: 0.8125rem; font-weight: 800; color: #18181b;">{{ $order->invoice_number }}</span>
                            <span style="color: #d4d4d8;">&bull;</span>
                            <span style="font-size: 0.8125rem; font-weight: 600; color: #52525b;">{{ $order->store->name }}</span>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.45rem;">
                            @if($order->payment_status === 'paid')
                                <span style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">Lunas</span>
                            @else
                                <span style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700;">Menunggu Pembayaran</span>
                            @endif

                            <span style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #f4f4f5; color: #3f3f46; font-size: 0.7rem; font-weight: 600; text-transform: uppercase;">
                                {{ $order->order_status }}
                            </span>
                        </div>
                    </div>

                    <div style="padding-top: 0.9rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <p style="font-size: 0.75rem; color: #71717a; margin: 0;">
                            {{ $order->items->count() }} produk &bull; Kurir: <strong style="color: #3f3f46;">{{ $order->courier }} ({{ $order->shipping_service }})</strong>
                        </p>
                        <div style="text-align: right;">
                            <span style="display: block; font-size: 0.6875rem; color: #a1a1aa;">Total Tagihan</span>
                            <span style="font-size: 0.95rem; font-weight: 800; color: #18181b;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection