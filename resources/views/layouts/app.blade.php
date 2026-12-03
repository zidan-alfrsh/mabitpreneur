<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mabitpreneur — Marketplace Mahasiswa')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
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
<body class="bg-zinc-50 text-zinc-900 antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.svg') }}"
                     alt="logo mabitpreneur"
                     class="h-8 w-auto object-contain">
                <span class="font-extrabold text-xl tracking-tight lowercase text-zinc-900 group-hover:text-emerald-600 transition">
                    mabitpreneur
                </span>
            </a>

            <div class="flex items-center gap-2 sm:gap-3 text-sm font-medium">
                <a href="{{ route('home') }}"
                   class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('home') ? 'bg-zinc-100 text-zinc-900 font-semibold' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-100/70' }}">
                    Katalog
                </a>

                <span class="h-4 w-px bg-zinc-200 mx-0.5 hidden sm:inline-block"></span>

                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-emerald-600 hover:bg-emerald-50 font-semibold' }}">
                            Dashboard Admin
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}"
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('seller.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-emerald-600 hover:bg-emerald-50 font-semibold' }}">
                            Dashboard Toko
                        </a>
                    @else
                        {{-- 1. Tombol Keranjang khusus Customer --}}
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', auth()->id())->sum('quantity');
                        @endphp
                        <a href="{{ route('cart.index') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full transition {{ request()->routeIs('cart.*') ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-zinc-700 hover:bg-zinc-100 font-medium' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <span>Keranjang</span>
                            @if($cartCount > 0)
                                <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-emerald-600 text-white">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>

                        <span class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 text-xs font-semibold hidden sm:inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ auth()->user()->name }}
                        </span>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 rounded-full border border-zinc-200 bg-white hover:bg-red-50 hover:border-red-200 hover:text-red-600 text-zinc-700 font-medium transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-full text-zinc-700 hover:text-zinc-900 hover:bg-zinc-100 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white font-semibold shadow-xs hover:shadow transition-all duration-200 active:scale-95">
                        <span>Daftar</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    {{-- 2. Notifikasi Error (misal stok tidak mencukupi) --}}
    @if(session('error'))
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-5">
            <div class="p-4 rounded-2xl bg-red-50 border border-red-200/80 text-red-700 text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        @yield('content')
    </main>

    <footer class="border-t border-zinc-200/70 bg-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-zinc-500 lowercase">
            <span class="font-semibold text-zinc-700">mabitpreneur</span>
            <span>&copy; {{ date('Y') }} mabitpreneur. platform wirausaha mahasiswa.</span>
        </div>
    </footer>

</body>
</html>