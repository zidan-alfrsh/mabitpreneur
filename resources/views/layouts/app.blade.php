<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mabitpreneur — Marketplace Mahasiswa')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        select {
            appearance: none;
            -webkit-appearance: none;
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke-width='2.2' stroke='%2352525b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='m19.5 8.25-7.5 7.5-7.5-7.5' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.9rem center;
            background-size: 1rem 1rem;
            padding-right: 2.5rem !important;
        }
    </style>
</head>

<body
    class="bg-zinc-50 text-zinc-900 antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-zinc-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            {{-- Logo Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <img src="{{ asset('images/logo.svg') }}" alt="logo mabitpreneur" class="h-8 w-auto object-contain">
                <span style="display: inline-flex; align-items: baseline; font-size: 1.25rem; line-height: 1;">
                    <span style="font-weight: 800; letter-spacing: -0.03em; color: #18181b;">mabit</span>
                    <span
                        style="font-style: italic; font-weight: 800; letter-spacing: 0.005em; color: #047857;">preneur</span>
                </span>
            </a>

            {{-- Menu Navigasi & Profil --}}
            <div class="flex items-center gap-1.5 sm:gap-2 text-sm font-medium overflow-x-auto py-1">
                <a href="{{ route('home') }}"
                    class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('home') ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'bg-zinc-100/80 text-zinc-700 hover:bg-zinc-200/70 hover:text-zinc-900' }}">
                    Katalog
                </a>

                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold' }}">
                            Dashboard Admin
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('admin.reports.*') ? 'bg-zinc-900 text-white font-semibold' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-emerald-400 hover:text-emerald-700' }}">
                            Laporan
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold' }}">
                            Dashboard Toko
                        </a>

                        <a href="{{ route('seller.reports.index') }}"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('seller.reports.*') ? 'bg-zinc-900 text-white font-semibold' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-emerald-400 hover:text-emerald-700' }}">
                            Laporan
                        </a>
                    @else
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                            $isOrdersActive = request()->routeIs('orders.*');
                        @endphp

                        <a href="{{ route('cart.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ request()->routeIs('cart.*') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 hover:border-zinc-300' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <span>Keranjang</span>
                            <span id="cartCountBadge"
                                class="px-1.5 py-0.5 text-[11px] font-bold rounded-full {{ request()->routeIs('cart.*') ? 'bg-white text-emerald-700' : 'bg-emerald-600 text-white' }} {{ $cartCount > 0 ? '' : 'hidden' }}">
                                {{ $cartCount }}
                            </span>
                        </a>

                        <a href="{{ route('orders.index') }}"
                            class="px-3.5 py-1.5 rounded-full whitespace-nowrap transition {{ $isOrdersActive ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'border border-zinc-200 bg-white text-zinc-700 hover:bg-zinc-50 hover:border-zinc-300' }}">
                            Pesanan
                        </a>
                    @endif

                    <span class="h-4 w-px bg-zinc-200 mx-0.5 hidden md:inline-block"></span>

                    {{-- Badge Nama & Role --}}
                    <span
                        class="px-3 py-1.5 rounded-full bg-zinc-100 border border-zinc-200/80 text-zinc-800 text-xs font-semibold hidden md:inline-flex items-center gap-1.5 whitespace-nowrap">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>{{ auth()->user()->name }}</span>
                        <span
                            class="px-1.5 py-0.2 rounded-full bg-white text-zinc-600 text-[10px] font-bold uppercase border border-zinc-200">
                            {{ auth()->user()->isSuperAdmin() ? 'Admin' : (auth()->user()->isSeller() ? 'Seller' : 'Customer') }}
                        </span>
                    </span>

                    <form action="{{ route('logout') }}" method="POST" class="inline shrink-0">
                        @csrf
                        <button type="submit"
                            class="px-3.5 py-1.5 rounded-full border border-zinc-200 bg-white hover:bg-red-50 hover:border-red-200 hover:text-red-600 text-zinc-700 text-xs font-semibold whitespace-nowrap transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="px-3.5 py-1.5 rounded-full border border-zinc-200 bg-white text-zinc-700 hover:text-zinc-900 hover:bg-zinc-50 whitespace-nowrap transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white font-semibold whitespace-nowrap shadow-xs hover:shadow transition-all duration-200 active:scale-95">
                        <span>Daftar</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @if (session('success'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div
                class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- 2. Notifikasi Error (misal stok tidak mencukupi) --}}
    @if (session('error'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200/80 text-red-700 text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @yield('content')
    </main>

    <style>
        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.25rem;
        }

        @media (min-width: 640px) {
            .footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .footer-grid {
                grid-template-columns: 1.4fr 0.8fr 0.95fr 1.45fr;
                gap: 2.25rem;
            }
        }

        .footer-link {
            color: #52525b;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .footer-link:hover {
            color: #059669;
        }
    </style>

    <footer class="border-t border-zinc-200/80 bg-white mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" style="padding-top: 3.25rem; padding-bottom: 2.5rem;">
            <div class="footer-grid">
                {{-- Kolom 1: Identitas Brand --}}
                <div>
                    <a href="{{ route('home') }}"
                        style="display: inline-flex; align-items: center; gap: 0.6rem; text-decoration: none;">
                        <img src="{{ asset('images/logo.svg') }}" alt="logo mabitpreneur"
                            style="height: 1.95rem; width: auto; object-fit: contain;">
                        <span style="display: inline-flex; align-items: baseline; font-size: 1.25rem; line-height: 1;">
                            <span style="font-weight: 800; letter-spacing: -0.03em; color: #18181b;">mabit</span>
                            <span
                                style="font-style: italic; font-weight: 800; letter-spacing: 0.005em; color: #047857;">preneur</span>
                        </span>
                    </a>
                    <p
                        style="font-size: 0.8125rem; color: #71717a; line-height: 1.65; margin: 0.9rem 0 1.2rem; max-width: 21rem;">
                        Platform marketplace dan inkubator wirausaha mahasiswa untuk memasarkan karya, kuliner, dan
                        produk kreatif secara mandiri.
                    </p>
                    <div
                        style="display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background-color: #ecfdf5; border: 1px solid #a7f3d0; color: #047857; font-size: 0.7rem; font-weight: 700;">
                        <span
                            style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                        <span>Komunitas Wirausaha Mahasiswa</span>
                    </div>
                </div>

                {{-- Kolom 2: Navigasi --}}
                <div>
                    <h3
                        style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em; color: #18181b; margin: 0 0 1rem;">
                        Navigasi
                    </h3>
                    <ul
                        style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.7rem; font-size: 0.8125rem;">
                        <li>
                            <a href="{{ route('home') }}" class="footer-link">Beranda &amp; Katalog</a>
                        </li>
                        @auth
                            @if (auth()->user()->isCustomer())
                                <li><a href="{{ route('cart.index') }}" class="footer-link">Keranjang Belanja</a></li>
                                <li><a href="{{ route('orders.index') }}" class="footer-link">Pesanan Saya</a></li>
                            @elseif(auth()->user()->isSeller())
                                <li><a href="{{ route('seller.dashboard') }}" class="footer-link">Dashboard Toko</a></li>
                            @elseif(auth()->user()->isSuperAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="footer-link">Dashboard Admin</a></li>
                            @endif
                        @else
                            <li><a href="{{ route('login') }}" class="footer-link">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}" class="footer-link">Daftar &amp; Buka Toko</a></li>
                        @endauth
                    </ul>
                </div>

                {{-- Kolom 3: Layanan Transaksi --}}
                <div>
                    <h3
                        style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em; color: #18181b; margin: 0 0 1rem;">
                        Layanan Transaksi
                    </h3>
                    <p style="font-size: 0.78rem; color: #71717a; margin: 0 0 0.85rem; line-height: 1.55;">
                        Pembayaran instan terverifikasi otomatis serta pengiriman ekspedisi maupun ambil di kampus.
                    </p>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.45rem;">
                        <span
                            style="padding: 0.32rem 0.75rem; border-radius: 9999px; background-color: #fafafa; border: 1px solid #e4e4e7; font-size: 0.7rem; font-weight: 700; color: #3f3f46;">
                            Midtrans
                        </span>
                        <span
                            style="padding: 0.32rem 0.75rem; border-radius: 9999px; background-color: #fafafa; border: 1px solid #e4e4e7; font-size: 0.7rem; font-weight: 700; color: #3f3f46;">
                            RajaOngkir
                        </span>
                        <span
                            style="padding: 0.32rem 0.75rem; border-radius: 9999px; background-color: #fafafa; border: 1px solid #e4e4e7; font-size: 0.7rem; font-weight: 700; color: #3f3f46;">
                            Pickup Kampus
                        </span>
                    </div>
                </div>

                {{-- Kolom 4: Lokasi & Embed Google Maps --}}
                <div>
                    <h3
                        style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em; color: #18181b; margin: 0 0 1rem;">
                        Lokasi &amp; Titik Temu
                    </h3>
                    <div
                        style="background-color: #fafafa; border: 1px solid #e4e4e7; border-radius: 1.15rem; overflow: hidden;">
                        <div style="width: 100%; height: 145px; overflow: hidden;">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.9382309549555!2d106.84977649999999!3d-6.654578499999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c95387c8d3eb%3A0x941f12ea770a2c9e!2sUniversitas%20Djuanda!5e0!3m2!1sid!2sid!4v1796291470138!5m2!1sid!2sid"
                                style="width: 100%; height: 100%; border: 0; display: block;" allowfullscreen=""
                                loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        </div>
                        <div
                            style="padding: 0.75rem 0.9rem; display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; border-top: 1px solid #e4e4e7; background-color: #ffffff;">
                            <div style="min-width: 0;">
                                <p
                                    style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    Universitas Djuanda
                                </p>
                                <p style="font-size: 0.68rem; color: #71717a; margin: 0.1rem 0 0;">
                                    Titik temu pickup pesanan
                                </p>
                            </div>
                            <a href="https://share.google/ApllnnCjgcQ3b2YLO" target="_blank"
                                rel="noopener noreferrer"
                                style="padding: 0.35rem 0.7rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.68rem; font-weight: 700; text-decoration: none; white-space: nowrap; flex-shrink: 0;">
                                Rute &nearr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Baris Hak Cipta Bawah --}}
            <div
                style="margin-top: 2.5rem; padding-top: 1.35rem; border-top: 1px solid #f4f4f5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; font-size: 0.75rem; color: #a1a1aa;">
                <span>&copy; {{ date('Y') }} <strong style="color: #52525b;">mabitpreneur</strong>. Seluruh hak
                    cipta dilindungi.</span>
                <span>Dibangun untuk ekosistem wirausaha mahasiswa.</span>
            </div>
        </div>
    </footer>

    {{-- Notifikasi Toast Modern (Pojok Kanan Bawah) --}}
    <div id="toastNotification"
        style="position: fixed; bottom: 1.5rem; right: 1.5rem; z-index: 9999; transform: translateY(1.25rem) scale(0.96); opacity: 0; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); pointer-events: none; max-width: 23rem; width: calc(100% - 3rem);">
        <div
            style="background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid #e4e4e7; border-radius: 1.25rem; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04); overflow: hidden;">
            <div style="display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.95rem 1rem;">
                {{-- Ikon Status --}}
                <div id="toastIconWrap"
                    style="width: 2.25rem; height: 2.25rem; border-radius: 0.75rem; background-color: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg id="toastIconSuccess" style="width: 1.15rem; height: 1.15rem;" fill="none"
                        stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                    </svg>
                    <svg id="toastIconError" style="width: 1.15rem; height: 1.15rem; display: none;" fill="none"
                        stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>

                {{-- Teks & Pintasan --}}
                <div style="flex: 1; min-width: 0;">
                    <p id="toastTitle"
                        style="font-size: 0.8125rem; font-weight: 700; color: #18181b; margin: 0; line-height: 1.3;">
                        Masuk ke Keranjang
                    </p>
                    <p id="toastMessage"
                        style="font-size: 0.75rem; color: #52525b; margin: 0.2rem 0 0; line-height: 1.4;">
                        Produk berhasil ditambahkan.
                    </p>
                    <a id="toastCartLink" href="{{ route('cart.index') }}"
                        style="display: inline-flex; align-items: center; gap: 0.25rem; margin-top: 0.5rem; font-size: 0.75rem; font-weight: 700; color: #059669; text-decoration: none;">
                        <span>Lihat Keranjang</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                {{-- Tombol Tutup --}}
                <button type="button" onclick="window.hideToast()" aria-label="Tutup notifikasi"
                    style="background: transparent; border: none; color: #a1a1aa; cursor: pointer; padding: 0.2rem; border-radius: 0.5rem; line-height: 1; flex-shrink: 0;">
                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Progress Bar Durasi --}}
            <div style="height: 3px; width: 100%; background-color: #f4f4f5;">
                <div id="toastProgress"
                    style="height: 100%; width: 100%; background-color: #10b981; transform-origin: left;"></div>
            </div>
        </div>
    </div>

    <script>
        let toastTimer;

        window.hideToast = function() {
            const toast = document.getElementById('toastNotification');
            if (!toast) return;
            toast.style.transform = 'translateY(1.25rem) scale(0.96)';
            toast.style.opacity = '0';
            toast.style.pointerEvents = 'none';
        };

        window.showToast = function(message, isError = false) {
            const toast = document.getElementById('toastNotification');
            const iconWrap = document.getElementById('toastIconWrap');
            const iconSuccess = document.getElementById('toastIconSuccess');
            const iconError = document.getElementById('toastIconError');
            const title = document.getElementById('toastTitle');
            const text = document.getElementById('toastMessage');
            const cartLink = document.getElementById('toastCartLink');
            const progress = document.getElementById('toastProgress');

            title.textContent = isError ? 'Tidak Dapat Menambahkan' : 'Masuk ke Keranjang';
            text.textContent = message;

            if (isError) {
                iconWrap.style.backgroundColor = '#fef2f2';
                iconWrap.style.color = '#dc2626';
                iconSuccess.style.display = 'none';
                iconError.style.display = 'block';
                cartLink.style.display = 'none';
                progress.style.backgroundColor = '#ef4444';
            } else {
                iconWrap.style.backgroundColor = '#ecfdf5';
                iconWrap.style.color = '#059669';
                iconSuccess.style.display = 'block';
                iconError.style.display = 'none';
                cartLink.style.display = 'inline-flex';
                progress.style.backgroundColor = '#10b981';
            }

            progress.style.transition = 'none';
            progress.style.transform = 'scaleX(1)';
            void progress.offsetWidth;
            progress.style.transition = 'transform 3.2s linear';
            progress.style.transform = 'scaleX(0)';

            toast.style.transform = 'translateY(0) scale(1)';
            toast.style.opacity = '1';
            toast.style.pointerEvents = 'auto';

            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                window.hideToast();
            }, 3200);
        };
    </script>
</body>

</html>
