@extends('layouts.app')

@section('title', 'Laporan Penjualan Toko — mabitpreneur')

@section('content')
<style>
    .report-summary-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.15rem;
        margin-bottom: 1.5rem;
    }
    @media (min-width: 640px) {
        .report-summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    .report-card {
        background-color: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 1.5rem;
        padding: 1.35rem 1.5rem;
        box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.03);
    }
    .report-filter-input {
        width: 100%;
        padding: 0.6rem 0.85rem;
        border-radius: 0.8rem;
        border: 1px solid #d4d4d8;
        background-color: #ffffff;
        font-size: 0.78rem;
        color: #18181b;
    }
    .report-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8rem;
    }
    .report-table th {
        text-align: left;
        padding: 0.85rem 1.15rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #71717a;
        background-color: #fafafa;
        border-bottom: 1px solid #e4e4e7;
        white-space: nowrap;
    }
    .report-table td {
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid #f4f4f5;
        color: #27272a;
        vertical-align: top;
    }
</style>

<div>
    {{-- Header & Tombol Aksi --}}
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.5rem;">
        <div>
            <a href="{{ route('seller.dashboard') }}"
               style="display: inline-flex; align-items: center; gap: 0.4rem; font-size: 0.78rem; font-weight: 600; color: #52525b; text-decoration: none; margin-bottom: 0.5rem;">
                <span>&larr;</span>
                <span>Kembali ke Dashboard Toko</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                Laporan Penjualan — {{ $store->name }}
            </h1>
            <p style="font-size: 0.8125rem; color: #71717a; margin: 0.3rem 0 0;">
                Rekap pendapatan dari pesanan lunas, filter transaksi, dan unduh CSV untuk pembukuan.
            </p>
        </div>

        <a href="{{ route('seller.reports.export', request()->query()) }}"
           style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.75rem 1.35rem; border-radius: 9999px; text-decoration: none; font-size: 0.78rem; font-weight: 700;"
           class="bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs">
            <span>Unduh CSV</span>
            <span>&darr;</span>
        </a>
    </div>

    {{-- Ringkasan Pendapatan --}}
    <div class="report-summary-grid">
        <div class="report-card">
            <span style="display: block; font-size: 0.75rem; font-weight: 600; color: #71717a;">Pendapatan Bersih (Lunas)</span>
            <span style="display: block; font-size: 1.55rem; font-weight: 800; color: #059669; margin-top: 0.4rem;">
                Rp {{ number_format($netRevenue, 0, ',', '.') }}
            </span>
            <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.25rem;">
                {{ $paidCount }} transaksi berstatus lunas
            </span>
        </div>

        <div class="report-card">
            <span style="display: block; font-size: 0.75rem; font-weight: 600; color: #71717a;">Penjualan Produk (Lunas)</span>
            <span style="display: block; font-size: 1.55rem; font-weight: 800; color: #18181b; margin-top: 0.4rem;">
                Rp {{ number_format($grossSales, 0, ',', '.') }}
            </span>
            <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.25rem;">
                Di luar ongkos kirim Rp {{ number_format($shippingCollected, 0, ',', '.') }}
            </span>
        </div>

        <div class="report-card">
            <span style="display: block; font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Transaksi Terfilter</span>
            <span style="display: block; font-size: 1.55rem; font-weight: 800; color: #18181b; margin-top: 0.4rem;">
                {{ $orders->count() }}
            </span>
            <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.25rem;">
                Sesuai kriteria filter aktif
            </span>
        </div>
    </div>

    {{-- Filter Riwayat Transaksi --}}
    <form action="{{ route('seller.reports.index') }}" method="GET"
          style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.5rem; padding: 1.25rem 1.5rem; margin-bottom: 1.5rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(11rem, 1fr)); gap: 0.85rem; align-items: end;">
        <div>
            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #52525b; margin-bottom: 0.35rem;">Status Pembayaran</label>
            <select name="payment_status" class="report-filter-input">
                <option value="">Semua Pembayaran</option>
                <option value="paid" {{ ($filters['payment_status'] ?? '') === 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                <option value="unpaid" {{ ($filters['payment_status'] ?? '') === 'unpaid' ? 'selected' : '' }}>Belum Dibayar (Unpaid)</option>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #52525b; margin-bottom: 0.35rem;">Status Pesanan</label>
            <select name="order_status" class="report-filter-input">
                <option value="">Semua Status</option>
                <option value="pending" {{ ($filters['order_status'] ?? '') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                <option value="processing" {{ ($filters['order_status'] ?? '') === 'processing' ? 'selected' : '' }}>Perlu Dikirim</option>
                <option value="shipped" {{ ($filters['order_status'] ?? '') === 'shipped' ? 'selected' : '' }}>Dalam Pengiriman</option>
                <option value="completed" {{ ($filters['order_status'] ?? '') === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ ($filters['order_status'] ?? '') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div>
            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #52525b; margin-bottom: 0.35rem;">Dari Tanggal</label>
            <input type="date" name="from_date" value="{{ $filters['from_date'] ?? '' }}" class="report-filter-input">
        </div>

        <div>
            <label style="display: block; font-size: 0.7rem; font-weight: 700; color: #52525b; margin-bottom: 0.35rem;">Sampai Tanggal</label>
            <input type="date" name="to_date" value="{{ $filters['to_date'] ?? '' }}" class="report-filter-input">
        </div>

        <div style="display: flex; gap: 0.5rem;">
            <button type="submit"
                    style="flex: 1; padding: 0.65rem 1rem; border-radius: 0.8rem; border: none; font-size: 0.78rem; font-weight: 700; cursor: pointer;"
                    class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                Terapkan
            </button>
            <a href="{{ route('seller.reports.index') }}"
               style="padding: 0.65rem 0.9rem; border-radius: 0.8rem; border: 1px solid #e4e4e7; background-color: #fafafa; color: #52525b; font-size: 0.78rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
                Reset
            </a>
        </div>
    </form>

    {{-- Tabel Transaksi --}}
    <div style="background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.03);">
        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Pembeli</th>
                        <th>Produk</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td style="white-space: nowrap; color: #71717a;">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td style="font-weight: 700; color: #18181b; white-space: nowrap;">{{ $order->invoice_number }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>
                                @foreach($order->items as $item)
                                    <div>{{ $item->product->name ?? 'Produk' }} (&times;{{ $item->quantity }})</div>
                                @endforeach
                            </td>
                            <td style="white-space: nowrap;">
                                @if($order->payment_status === 'paid')
                                    <span style="padding: 0.2rem 0.6rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.68rem; font-weight: 700;">Lunas</span>
                                @else
                                    <span style="padding: 0.2rem 0.6rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.68rem; font-weight: 700;">Belum Dibayar</span>
                                @endif
                                <span style="margin-left: 0.25rem; font-size: 0.72rem; color: #52525b;">&bull; {{ ucfirst($order->order_status) }}</span>
                            </td>
                            <td style="text-align: right; font-weight: 800; color: #18181b; white-space: nowrap;">
                                Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 2.5rem 1rem; text-align: center; color: #71717a;">
                                Tidak ada transaksi yang sesuai dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection