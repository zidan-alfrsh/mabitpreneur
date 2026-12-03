@extends('layouts.app')

@section('title', 'Dashboard Super Admin — mabitpreneur')

@section('content')
<style>
    .admin-stats-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
        margin-bottom: 2rem;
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
        padding: 1.4rem 1.5rem;
        box-shadow: 0 2px 10px -2px rgba(0, 0, 0, 0.03);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1rem;
    }
    .admin-stat-icon {
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .admin-panel {
        background-color: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 1.75rem;
        box-shadow: 0 2px 14px -2px rgba(0, 0, 0, 0.03);
        overflow: hidden;
    }
    .store-avatar {
        width: 2.75rem;
        height: 2.75rem;
        min-width: 2.75rem;
        border-radius: 0.9rem;
        background: linear-gradient(135deg, #18181b, #064e3b);
        color: #ffffff;
        font-weight: 800;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .store-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div>
    {{-- Header Dashboard --}}
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem;">
        <div>
            <div style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.3rem 0.8rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700; margin-bottom: 0.6rem;">
                <span style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                <span>Panel Kendali Platform</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                Dashboard Super Admin
            </h1>
            <p style="font-size: 0.8125rem; color: #71717a; margin: 0.3rem 0 0;">
                Pantau pertumbuhan ekosistem wirausaha mahasiswa, verifikasi toko, dan aktivitas transaksi.
            </p>
        </div>

        {{-- Kartu Ringkasan Omzet --}}
        <div style="background: linear-gradient(135deg, #18181b 0%, #064e3b 100%); color: #ffffff; padding: 1rem 1.35rem; border-radius: 1.25rem; min-width: 15rem;">
            <span style="display: block; font-size: 0.6875rem; font-weight: 600; color: #a7f3d0; text-transform: uppercase; letter-spacing: 0.05em;">
                Total Transaksi Lunas
            </span>
            <span style="display: block; font-size: 1.35rem; font-weight: 800; margin-top: 0.2rem; letter-spacing: -0.01em;">
                Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
            </span>
        </div>
    </div>

    {{-- 4 Kartu Statistik Utama --}}
    <div class="admin-stats-grid">
        {{-- Total Pengguna --}}
        <div class="admin-stat-card">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Pengguna</span>
                <div class="admin-stat-icon" style="background-color: #eff6ff; color: #2563eb;">
                    <svg style="width: 1.2rem; height: 1.2rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
            </div>
            <div>
                <span style="font-size: 1.85rem; font-weight: 800; color: #18181b; line-height: 1;">{{ $stats['users'] }}</span>
                <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.35rem;">Admin, Seller &amp; Customer</span>
            </div>
        </div>

        {{-- Total Toko Mahasiswa --}}
        <div class="admin-stat-card">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Toko Mahasiswa</span>
                <div class="admin-stat-icon" style="background-color: #ecfdf5; color: #059669;">
                    <svg style="width: 1.2rem; height: 1.2rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z" />
                    </svg>
                </div>
            </div>
            <div>
                <span style="font-size: 1.85rem; font-weight: 800; color: #18181b; line-height: 1;">{{ $stats['stores'] }}</span>
                <span style="display: block; font-size: 0.7rem; color: #059669; font-weight: 600; margin-top: 0.35rem;">
                    {{ $stats['verified_stores'] ?? $stores->where('is_verified', true)->count() }} toko terverifikasi
                </span>
            </div>
        </div>

        {{-- Total Produk --}}
        <div class="admin-stat-card">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Produk</span>
                <div class="admin-stat-icon" style="background-color: #f5f3ff; color: #7c3aed;">
                    <svg style="width: 1.2rem; height: 1.2rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </div>
            </div>
            <div>
                <span style="font-size: 1.85rem; font-weight: 800; color: #18181b; line-height: 1;">{{ $stats['products'] }}</span>
                <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.35rem;">Terdaftar di katalog</span>
            </div>
        </div>

        {{-- Total Transaksi --}}
        <div class="admin-stat-card">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <span style="font-size: 0.75rem; font-weight: 600; color: #71717a;">Total Transaksi</span>
                <div class="admin-stat-icon" style="background-color: #fffbeb; color: #d97706;">
                    <svg style="width: 1.2rem; height: 1.2rem;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </div>
            </div>
            <div>
                <span style="font-size: 1.85rem; font-weight: 800; color: #18181b; line-height: 1;">{{ $stats['orders'] }}</span>
                <span style="display: block; font-size: 0.7rem; color: #a1a1aa; margin-top: 0.35rem;">Pesanan dibuat pembeli</span>
            </div>
        </div>
    </div>

    {{-- Panel 1: Verifikasi Toko Mahasiswa --}}
    <div class="admin-panel" style="margin-bottom: 2rem;">
        <div style="padding: 1.5rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
            <div>
                <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Verifikasi Toko Mahasiswa</h2>
                <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                    Hanya toko berstatus <strong>Terverifikasi</strong> yang produknya tampil di katalog depan.
                </p>
            </div>

            {{-- Filter & Pencarian Toko --}}
            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                <select id="storeStatusFilter"
                        style="padding: 0.5rem 2.2rem 0.5rem 0.9rem; border-radius: 9999px; border: 1px solid #e4e4e7; font-size: 0.75rem; font-weight: 600; color: #3f3f46; cursor: pointer;">
                    <option value="all">Semua Status ({{ $stores->count() }})</option>
                    <option value="verified">Terverifikasi</option>
                    <option value="unverified">Belum Verifikasi</option>
                </select>

                <input type="text" id="storeSearchInput" placeholder="Cari nama toko / pemilik..."
                       style="padding: 0.5rem 0.95rem; border-radius: 9999px; border: 1px solid #e4e4e7; font-size: 0.75rem; color: #18181b; outline: none; min-width: 13rem;">
            </div>
        </div>

        @if($stores->isEmpty())
            <div style="padding: 3rem 1.5rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                Belum ada toko mahasiswa yang terdaftar.
            </div>
        @else
            <div id="adminStoreList" style="display: flex; flex-direction: column;">
                @foreach($stores as $store)
                    <div class="admin-store-row"
                         data-status="{{ $store->is_verified ? 'verified' : 'unverified' }}"
                         data-search="{{ strtolower($store->name . ' ' . $store->user->name . ' ' . $store->user->email) }}"
                         style="padding: 1.35rem 1.75rem; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; {{ ! $loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                        <div style="display: flex; align-items: center; gap: 0.95rem; min-width: 0;">
                            <div class="store-avatar">
                                @if($store->logo)
                                    <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}">
                                @else
                                    <span>{{ strtoupper(substr($store->name, 0, 1)) }}</span>
                                @endif
                            </div>

                            <div style="min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                                    <h3 style="font-size: 0.9375rem; font-weight: 800; color: #18181b; margin: 0;">{{ $store->name }}</h3>
                                    <span style="padding: 0.15rem 0.6rem; border-radius: 9999px; background-color: #f4f4f5; color: #52525b; font-size: 0.6875rem; font-weight: 600;">
                                        {{ $store->products_count ?? $store->products()->count() }} produk
                                    </span>
                                </div>

                                <p style="font-size: 0.75rem; color: #71717a; margin: 0.25rem 0 0;">
                                    Pemilik: <strong style="color: #3f3f46;">{{ $store->user->name }}</strong> ({{ $store->user->email }})
                                    <span style="color: #d4d4d8; margin: 0 0.35rem;">&bull;</span>
                                    <span>Bergabung {{ $store->created_at->format('d M Y') }}</span>
                                </p>
                            </div>
                        </div>

                        <div style="display: flex; align-items: center; gap: 0.6rem; flex-shrink: 0;">
                            @if($store->is_verified)
                                <span style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                                    <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background-color: #10b981;"></span>
                                    Terverifikasi
                                </span>
                            @else
                                <span style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #fffbeb; border: 1px solid #fde68a; color: #b45309; font-size: 0.7rem; font-weight: 700;">
                                    <span style="width: 0.4rem; height: 0.4rem; border-radius: 9999px; background-color: #f59e0b;"></span>
                                    Menunggu Verifikasi
                                </span>
                            @endif

                            <form action="{{ route('admin.stores.verify', $store) }}" method="POST" style="margin: 0;">
                                @csrf
                                @method('PATCH')
                                @if($store->is_verified)
                                    <button type="submit"
                                            style="padding: 0.45rem 1rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #52525b; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                            class="hover:bg-red-50 hover:border-red-200 hover:text-red-600 transition">
                                        Nonaktifkan
                                    </button>
                                @else
                                    <button type="submit"
                                            style="padding: 0.45rem 1.05rem; border-radius: 9999px; border: none; font-size: 0.75rem; font-weight: 700; cursor: pointer;"
                                            class="bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-2xs">
                                        Verifikasi Toko
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Panel 2: Aktivitas Transaksi Terbaru --}}
    @if(isset($recentOrders) && $recentOrders->isNotEmpty())
        <div class="admin-panel">
            <div style="padding: 1.4rem 1.75rem; border-bottom: 1px solid #f4f4f5; display: flex; align-items: center; justify-content: space-between;">
                <div>
                    <h2 style="font-size: 1.05rem; font-weight: 800; color: #18181b; margin: 0;">Transaksi Terbaru</h2>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">5 pesanan terakhir yang masuk di seluruh toko mahasiswa.</p>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.8125rem;">
                    <thead>
                        <tr style="background-color: #fafafa; border-bottom: 1px solid #f4f4f5; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #71717a;">
                            <th style="padding: 0.85rem 1.75rem;">Invoice</th>
                            <th style="padding: 0.85rem 1rem;">Toko</th>
                            <th style="padding: 0.85rem 1rem;">Pembeli</th>
                            <th style="padding: 0.85rem 1rem;">Total</th>
                            <th style="padding: 0.85rem 1.75rem; text-align: right;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr style="{{ ! $loop->last ? 'border-bottom: 1px solid #f4f4f5;' : '' }}">
                                <td style="padding: 1rem 1.75rem; font-weight: 800; color: #18181b; white-space: nowrap;">
                                    {{ $order->invoice_number }}
                                </td>
                                <td style="padding: 1rem; color: #3f3f46; font-weight: 600;">
                                    {{ $order->store->name ?? '-' }}
                                </td>
                                <td style="padding: 1rem; color: #71717a;">
                                    {{ $order->user->name ?? '-' }}
                                </td>
                                <td style="padding: 1rem; font-weight: 700; color: #18181b; white-space: nowrap;">
                                    Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                </td>
                                <td style="padding: 1rem 1.75rem; text-align: right; white-space: nowrap;">
                                    @if($order->payment_status === 'paid')
                                        <span style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.7rem; font-weight: 700;">Lunas</span>
                                    @else
                                        <span style="padding: 0.25rem 0.7rem; border-radius: 9999px; background-color: #fffbeb; color: #b45309; font-size: 0.7rem; font-weight: 700;">Unpaid</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
    const statusFilter = document.getElementById('storeStatusFilter');
    const storeSearch = document.getElementById('storeSearchInput');
    const storeRows = document.querySelectorAll('.admin-store-row');

    function filterAdminStores() {
        const statusVal = statusFilter ? statusFilter.value : 'all';
        const keyword = (storeSearch ? storeSearch.value : '').trim().toLowerCase();

        storeRows.forEach((row) => {
            const matchStatus = statusVal === 'all' || row.dataset.status === statusVal;
            const matchSearch = !keyword || (row.dataset.search || '').includes(keyword);
            row.style.display = (matchStatus && matchSearch) ? 'flex' : 'none';
        });
    }

    if (statusFilter) statusFilter.addEventListener('change', filterAdminStores);
    if (storeSearch) storeSearch.addEventListener('input', filterAdminStores);
</script>
@endsection