@extends('layouts.app')

@section('title', 'Dashboard Super Admin — mabitpreneur')

@section('content')
    <style>
        .admin-stats-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.15rem;
            margin-bottom: 1.65rem;
        }

        @media (min-width: 640px) {
            .admin-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .admin-stats-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        .admin-stat-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.5rem;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 0.75rem;
            width: 100%;
            text-align: left;
            cursor: pointer;
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .admin-stat-card:hover {
            border-color: #10b981;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -6px rgba(16, 185, 129, 0.14);
        }

        .admin-tabs-bar {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem;
            border-radius: 9999px;
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            margin-bottom: 1.5rem;
        }

        .admin-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.62rem 1.25rem;
            border-radius: 9999px;
            border: none;
            font-size: 0.8125rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease;
        }

        .admin-tab-btn.is-active {
            background-color: #18181b;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(24, 24, 27, 0.14);
        }

        .admin-tab-btn:not(.is-active) {
            background-color: transparent;
            color: #52525b;
        }

        .admin-tab-btn:not(.is-active):hover {
            color: #18181b;
        }

        .admin-panel-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.75rem;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        }

        .admin-control-input {
            padding: 0.55rem 0.9rem;
            border-radius: 9999px;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            font-size: 0.78rem;
            color: #18181b;
            outline: none;
        }

        .admin-control-input:focus {
            border-color: #10b981;
        }

        .admin-tx-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.8125rem;
        }

        .admin-tx-table th {
            text-align: left;
            padding: 0.85rem 1.65rem;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #71717a;
            background-color: #fafafa;
            border-bottom: 1px solid #f4f4f5;
            white-space: nowrap;
        }

        .admin-tx-table td {
            padding: 1rem 1.65rem;
            border-bottom: 1px solid #f4f4f5;
            color: #27272a;
            vertical-align: middle;
        }
    </style>

    @php
        $storesCollection = $stores ?? collect();
        $recentOrdersCollection = $recentOrders ?? collect();
        $verifiedStoresCount = $storesCollection->where('is_verified', true)->count();
    @endphp

    <div>
        {{-- Header Dashboard --}}
        <div
            style="background: linear-gradient(120deg, #ffffff 0%, #f0fdf4 100%); border: 1px solid #d1fae5; border-radius: 1.75rem; padding: 1.65rem 1.85rem; margin-bottom: 1.75rem; box-shadow: 0 4px 20px -6px rgba(5, 150, 105, 0.08); display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem;">
            <div style="max-width: 36rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 0.65rem;">
                    <span
                        style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.28rem 0.78rem; border-radius: 9999px; background-color: #ffffff; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                        <span
                            style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                        <span>Panel Kendali Platform</span>
                    </span>
                    <span
                        style="padding: 0.28rem 0.7rem; border-radius: 9999px; background-color: #dcfce7; color: #166534; font-size: 0.68rem; font-weight: 700;">
                        {{ $verifiedStoresCount }}/{{ $storesCollection->count() }} Toko Aktif
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                    Dashboard Super Admin
                </h1>
                <p style="font-size: 0.8125rem; color: #52525b; margin: 0.35rem 0 0; line-height: 1.5;">
                    Pantau pertumbuhan ekosistem wirausaha mahasiswa, verifikasi toko, dan rekap transaksi platform.
                </p>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.6rem; margin-top: 1.1rem;">
                    <a href="{{ route('admin.reports.index') }}"
                        style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.62rem 1.2rem; border-radius: 9999px; text-decoration: none; font-size: 0.75rem; font-weight: 700;"
                        class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-xs">
                        <span>Buka Laporan Penjualan</span>
                        <span>&rarr;</span>
                    </a>

                    <a href="{{ route('admin.reports.export') }}"
                        style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.62rem 1.1rem; border-radius: 9999px; border: 1px solid #a7f3d0; background-color: #ffffff; color: #047857; text-decoration: none; font-size: 0.75rem; font-weight: 700;"
                        class="hover:bg-emerald-50 transition">
                        <span>Unduh CSV</span>
                        <span>&darr;</span>
                    </a>
                </div>
            </div>

            {{-- Kartu Ringkasan Omzet --}}
            <div
                style="background: linear-gradient(135deg, #18181b 0%, #064e3b 100%); color: #ffffff; padding: 1.25rem 1.5rem; border-radius: 1.35rem; min-width: 16.5rem; box-shadow: 0 12px 24px -10px rgba(6, 78, 59, 0.45);">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;">
                    <span
                        style="font-size: 0.6875rem; font-weight: 700; color: #a7f3d0; text-transform: uppercase; letter-spacing: 0.06em;">
                        Total Transaksi Lunas
                    </span>
                    <span
                        style="padding: 0.15rem 0.5rem; border-radius: 9999px; background-color: rgba(167, 243, 208, 0.16); color: #d1fae5; font-size: 0.65rem; font-weight: 700;">
                        NETT
                    </span>
                </div>

                <span
                    style="display: block; font-size: 1.5rem; font-weight: 800; margin-top: 0.35rem; letter-spacing: -0.02em;">
                    Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                </span>

                <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.45rem;">
                    Akumulasi dari {{ $stats['orders'] ?? $recentOrdersCollection->count() }} pesanan tercatat
                </span>
            </div>
        </div>

        {{-- 4 Kartu Statistik --}}
        <div class="admin-stats-grid">
            <div class="admin-stat-card" style="cursor: default;">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Pengguna</span>
                    <span
                        style="width: 2.1rem; height: 2.1rem; border-radius: 0.75rem; background-color: #eff6ff; color: #2563eb; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;">
                        &#128101;
                    </span>
                </div>
                <div>
                    <span style="display: block; font-size: 1.8rem; font-weight: 800; color: #18181b; line-height: 1.1;">
                        {{ $stats['users'] ?? 0 }}
                    </span>
                    <span style="display: block; font-size: 0.72rem; color: #71717a; margin-top: 0.3rem;">
                        Admin, Seller &amp; Customer
                    </span>
                </div>
            </div>

            <button type="button" onclick="switchAdminTab('stores')" class="admin-stat-card">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Toko Mahasiswa</span>
                    <span
                        style="width: 2.1rem; height: 2.1rem; border-radius: 0.75rem; background-color: #ecfdf5; color: #059669; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;">
                        &#127978;
                    </span>
                </div>
                <div>
                    <span style="display: block; font-size: 1.8rem; font-weight: 800; color: #18181b; line-height: 1.1;">
                        {{ $stats['stores'] ?? $storesCollection->count() }}
                    </span>
                    <span style="display: block; font-size: 0.72rem; font-weight: 600; color: #059669; margin-top: 0.3rem;">
                        {{ $verifiedStoresCount }} toko terverifikasi &rarr;
                    </span>
                </div>
            </button>

            <div class="admin-stat-card" style="cursor: default;">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Produk</span>
                    <span
                        style="width: 2.1rem; height: 2.1rem; border-radius: 0.75rem; background-color: #f5f3ff; color: #7c3aed; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;">
                        &#128230;
                    </span>
                </div>
                <div>
                    <span style="display: block; font-size: 1.8rem; font-weight: 800; color: #18181b; line-height: 1.1;">
                        {{ $stats['products'] ?? 0 }}
                    </span>
                    <span style="display: block; font-size: 0.72rem; color: #71717a; margin-top: 0.3rem;">
                        Terdaftar di katalog
                    </span>
                </div>
            </div>

            <button type="button" onclick="switchAdminTab('transactions')" class="admin-stat-card">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                    <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Transaksi</span>
                    <span
                        style="width: 2.1rem; height: 2.1rem; border-radius: 0.75rem; background-color: #fffbeb; color: #d97706; display: inline-flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem;">
                        &#128179;
                    </span>
                </div>
                <div>
                    <span style="display: block; font-size: 1.8rem; font-weight: 800; color: #18181b; line-height: 1.1;">
                        {{ $stats['orders'] ?? $recentOrdersCollection->count() }}
                    </span>
                    <span style="display: block; font-size: 0.72rem; font-weight: 600; color: #d97706; margin-top: 0.3rem;">
                        Lihat transaksi terbaru &rarr;
                    </span>
                </div>
            </button>
        </div>

        {{-- Bar Navigasi Tab --}}
        <div class="admin-tabs-bar" role="tablist">
            <button type="button" id="adminTabBtnStores" role="tab" aria-selected="true"
                onclick="switchAdminTab('stores')" class="admin-tab-btn is-active">
                <span>Verifikasi Toko Mahasiswa</span>
                <span
                    style="padding: 0.12rem 0.55rem; border-radius: 9999px; background-color: rgba(16, 185, 129, 0.18); color: #10b981; font-size: 0.7rem;">
                    {{ $storesCollection->count() }}
                </span>
            </button>

            <button type="button" id="adminTabBtnTransactions" role="tab" aria-selected="false"
                onclick="switchAdminTab('transactions')" class="admin-tab-btn">
                <span>Transaksi Terbaru</span>
                <span
                    style="padding: 0.12rem 0.55rem; border-radius: 9999px; background-color: #e4e4e7; color: #18181b; font-size: 0.7rem;">
                    {{ $recentOrdersCollection->count() }}
                </span>
            </button>
        </div>

        {{-- Tab 1: Verifikasi Toko Mahasiswa --}}
        <div id="adminPanelStores" role="tabpanel" class="admin-panel-card">
            <div
                style="padding: 1.5rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                <div>
                    <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Verifikasi Toko Mahasiswa
                    </h2>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                        Hanya toko berstatus <strong style="color: #059669;">Terverifikasi</strong> yang produknya tampil di
                        katalog depan.
                    </p>
                </div>

                <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.65rem;">
                    <select id="storeStatusFilter" onchange="filterAdminStores()" class="admin-control-input">
                        <option value="all">Semua Status ({{ $storesCollection->count() }})</option>
                        <option value="verified">Terverifikasi ({{ $verifiedStoresCount }})</option>
                        <option value="unverified">Belum Terverifikasi
                            ({{ $storesCollection->count() - $verifiedStoresCount }})</option>
                    </select>

                    <input type="text" id="storeSearchInput" oninput="filterAdminStores()"
                        placeholder="Cari nama toko / pemilik..." class="admin-control-input" style="min-width: 13rem;">
                </div>
            </div>

            @if ($storesCollection->isEmpty())
                <div style="padding: 3rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                    Belum ada toko mahasiswa yang terdaftar.
                </div>
            @else
                <div>
                    @foreach ($storesCollection as $store)
                        @php
                            $ownerName = $store->user->name ?? 'Pemilik';
                            $ownerEmail = $store->user->email ?? '-';
                            $productsCount =
                                $store->products_count ?? ($store->products ? $store->products->count() : 0);
                        @endphp
                        <div class="admin-store-row" data-status="{{ $store->is_verified ? 'verified' : 'unverified' }}"
                            data-search="{{ strtolower($store->name . ' ' . $ownerName . ' ' . $ownerEmail) }}"
                            style="padding: 1.25rem 1.75rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; {{ !$loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                            <div style="display: flex; align-items: center; gap: 1rem; min-width: 0;">
                                @if ($store->logo)
                                    <div
                                        style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; overflow: hidden; border: 1px solid #e4e4e7; flex-shrink: 0;">
                                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @else
                                    <div
                                        style="width: 2.75rem; height: 2.75rem; border-radius: 0.85rem; background-color: #18181b; color: #ffffff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0;">
                                        {{ strtoupper(substr($store->name, 0, 1)) }}
                                    </div>
                                @endif

                                <div style="min-width: 0;">
                                    <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                        <strong
                                            style="font-size: 0.9375rem; font-weight: 800; color: #18181b;">{{ $store->name }}</strong>
                                        <span
                                            style="padding: 0.15rem 0.6rem; border-radius: 9999px; background-color: #f4f4f5; color: #52525b; font-size: 0.68rem; font-weight: 700;">
                                            {{ $productsCount }} produk
                                        </span>
                                    </div>
                                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                                        Pemilik: <strong style="color: #27272a;">{{ $ownerName }}</strong>
                                        ({{ $ownerEmail }})
                                        &bull; Bergabung
                                        {{ $store->created_at ? $store->created_at->format('d M Y') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div style="display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap;">
                                @if ($store->is_verified)
                                    <span
                                        style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.72rem; font-weight: 700;">
                                        <span
                                            style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background-color: #10b981;"></span>
                                        Terverifikasi
                                    </span>

                                    <form action="{{ route('admin.stores.verify', $store) }}" method="POST"
                                        style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            style="padding: 0.42rem 1rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #3f3f46; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                            class="hover:border-red-300 hover:text-red-600 transition">
                                            Nonaktifkan
                                        </button>
                                    </form>
                                @else
                                    <span
                                        style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; font-size: 0.72rem; font-weight: 700;">
                                        Menunggu Verifikasi
                                    </span>

                                    <form action="{{ route('admin.stores.verify', $store) }}" method="POST"
                                        style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            style="padding: 0.42rem 1.1rem; border-radius: 9999px; border: none; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                            class="bg-emerald-600 hover:bg-emerald-500 text-white transition">
                                            Verifikasi Toko
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div id="storeFilterEmpty"
                        style="display: none; padding: 2.5rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                        Tidak ada toko yang cocok dengan filter atau kata kunci pencarian.
                    </div>
                </div>
            @endif
        </div>

        {{-- Tab 2: Transaksi Terbaru --}}
        <div id="adminPanelTransactions" role="tabpanel" class="admin-panel-card" style="display: none;">
            <div
                style="padding: 1.5rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                <div>
                    <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Transaksi Terbaru</h2>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                        Pesanan terbaru yang masuk di seluruh toko mahasiswa.
                    </p>
                </div>

                <a href="{{ route('admin.reports.index') }}"
                    style="font-size: 0.75rem; font-weight: 700; color: #059669; text-decoration: none;">
                    Lihat laporan lengkap &amp; CSV &rarr;
                </a>
            </div>

            @if ($recentOrdersCollection->isEmpty())
                <div style="padding: 3rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                    Belum ada transaksi yang tercatat di platform.
                </div>
            @else
                <div style="width: 100%; overflow-x: auto;">
                    <table class="admin-tx-table">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Toko</th>
                                <th>Pembeli</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrdersCollection as $order)
                                <tr>
                                    <td style="font-weight: 800; color: #18181b; white-space: nowrap;">
                                        {{ $order->invoice_number }}
                                    </td>
                                    <td style="font-weight: 600; color: #27272a;">
                                        {{ $order->store->name ?? '-' }}
                                    </td>
                                    <td style="color: #52525b;">
                                        {{ $order->user->name ?? '-' }}
                                    </td>
                                    <td style="font-weight: 800; color: #18181b; white-space: nowrap;">
                                        Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                    </td>
                                    <td style="white-space: nowrap;">
                                        @if ($order->payment_status === 'paid')
                                            <span
                                                style="padding: 0.22rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                                Lunas
                                            </span>
                                        @else
                                            <span
                                                style="padding: 0.22rem 0.7rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700;">
                                                Belum Dibayar
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <script>
        function switchAdminTab(tabName) {
            const isTransactions = tabName === 'transactions';
            const btnStores = document.getElementById('adminTabBtnStores');
            const btnTransactions = document.getElementById('adminTabBtnTransactions');
            const panelStores = document.getElementById('adminPanelStores');
            const panelTransactions = document.getElementById('adminPanelTransactions');

            btnStores.classList.toggle('is-active', !isTransactions);
            btnTransactions.classList.toggle('is-active', isTransactions);
            btnStores.setAttribute('aria-selected', String(!isTransactions));
            btnTransactions.setAttribute('aria-selected', String(isTransactions));

            panelStores.style.display = isTransactions ? 'none' : 'block';
            panelTransactions.style.display = isTransactions ? 'block' : 'none';

            if (window.location.hash !== (isTransactions ? '#transactions' : '#stores')) {
                history.replaceState(null, '', isTransactions ? '#transactions' : '#stores');
            }
        }

        function filterAdminStores() {
            const statusVal = document.getElementById('storeStatusFilter')?.value || 'all';
            const searchVal = (document.getElementById('storeSearchInput')?.value || '').trim().toLowerCase();
            const rows = document.querySelectorAll('.admin-store-row');
            const emptyEl = document.getElementById('storeFilterEmpty');
            let visibleCount = 0;

            rows.forEach((row) => {
                const rowStatus = row.dataset.status || '';
                const rowSearch = row.dataset.search || '';
                const matchesStatus = statusVal === 'all' || rowStatus === statusVal;
                const matchesSearch = searchVal === '' || rowSearch.includes(searchVal);
                const show = matchesStatus && matchesSearch;

                row.style.display = show ? 'flex' : 'none';
                if (show) visibleCount++;
            });

            if (emptyEl) {
                emptyEl.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            if (window.location.hash === '#transactions') {
                switchAdminTab('transactions');
            }
        });
    </script>
@endsection
