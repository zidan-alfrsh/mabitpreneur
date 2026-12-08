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

    @php
        $cartCount =
            auth()->check() && auth()->user()->isCustomer()
                ? (int) \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
                : 0;
        $isOrdersActive = request()->routeIs('orders.*');

        $currentUser = auth()->user();
        $roleLabel = $currentUser
            ? ($currentUser->isSuperAdmin()
                ? 'Admin'
                : ($currentUser->isSeller()
                    ? 'Seller'
                    : 'Customer'))
            : '';
        $roleSubLabel = $currentUser
            ? ($currentUser->isSuperAdmin()
                ? 'Super Admin'
                : ($currentUser->isSeller()
                    ? 'Penjual'
                    : 'Pembeli'))
            : '';

        $isSellerUser = $currentUser ? $currentUser->isSeller() : false;
        $avatarBg = $isSellerUser ? '#fef3c7' : '#d1fae5';
        $avatarColor = $isSellerUser ? '#b45309' : '#047857';
        $avatarBorder = $isSellerUser ? '#fcd34d' : '#a7f3d0';
        $statusDotColor = $isSellerUser ? '#f59e0b' : '#10b981';
        $roleTextColor = $isSellerUser ? '#d97706' : '#047857';

        $avatarUrl = null;
        if ($currentUser) {
            foreach (['avatar_url', 'avatar', 'profile_photo_url', 'photo_url', 'photo', 'image'] as $attr) {
                $val = $currentUser->{$attr} ?? null;
                if (is_string($val) && trim($val) !== '') {
                    $avatarUrl = \Illuminate\Support\Str::startsWith($val, ['http://', 'https://', '/'])
                        ? $val
                        : asset('storage/' . ltrim($val, '/'));
                    break;
                }
            }
        }
        $userInitial = $currentUser ? mb_strtoupper(mb_substr(trim($currentUser->name), 0, 1)) : 'U';

        $editProfileUrl = \Illuminate\Support\Facades\Route::has('profile.edit')
            ? route('profile.edit')
            : (\Illuminate\Support\Facades\Route::has('settings.profile')
                ? route('settings.profile')
                : '#');
    @endphp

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

            {{-- Menu Navigasi & Profil (Desktop) --}}
            <div class="mp-nav-desktop text-sm font-medium">
                {{-- Katalog --}}
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('home') ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'bg-zinc-100/80 text-zinc-700 hover:bg-zinc-200/70 hover:text-zinc-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72m-13.5 8.65h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .415.336.75.75.75Z" />
                    </svg>
                    <span>Katalog</span>
                </a>

                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>

                        <a href="{{ route('admin.reports.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('admin.reports.*') ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-emerald-400 hover:text-emerald-700' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                            <span>Laporan</span>
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Dashboard Toko</span>
                        </a>

                        <a href="{{ route('seller.reports.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('seller.reports.*') ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'border border-zinc-200 bg-white text-zinc-700 hover:border-emerald-400 hover:text-emerald-700' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                            <span>Laporan</span>
                        </a>
                    @else
                        {{-- Keranjang --}}
                        <a href="{{ route('cart.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ request()->routeIs('cart.*') ? 'bg-emerald-600 text-white font-semibold shadow-2xs' : 'border border-zinc-200/90 bg-white text-zinc-700 hover:bg-emerald-50/50 hover:border-emerald-300 hover:text-emerald-800' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <span>Keranjang</span>
                            <span id="cartCountBadge" style="display: {{ $cartCount > 0 ? 'inline-flex' : 'none' }};"
                                class="w-5 h-5 items-center justify-center text-[11px] font-bold rounded-full leading-none tabular-nums shrink-0 {{ request()->routeIs('cart.*') ? 'bg-white text-emerald-700' : 'bg-emerald-600 text-white' }}">
                                {{ $cartCount }}
                            </span>
                        </a>

                        {{-- Pesanan --}}
                        <a href="{{ route('orders.index') }}"
                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full whitespace-nowrap transition-all duration-150 {{ $isOrdersActive ? 'bg-zinc-900 text-white font-semibold shadow-2xs' : 'border border-zinc-200/90 bg-white text-zinc-700 hover:bg-zinc-50 hover:border-zinc-300 hover:text-zinc-900' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            <span>Pesanan</span>
                        </a>
                    @endif

                    <span class="h-5 w-px bg-zinc-200/90 mx-1"></span>

                    {{-- Dropdown Profil (Foto Profil + Nama + Role di Bawah + Pengaturan + Keluar) --}}
                    <div class="relative shrink-0" id="profileDropdownWrap">
                        <button type="button" id="profileDropdownBtn" aria-expanded="false"
                            aria-controls="profileDropdownMenu"
                            class="pl-1.5 pr-3 py-1 rounded-full bg-white hover:bg-zinc-50 border border-zinc-200/90 hover:border-zinc-300 text-zinc-800 inline-flex items-center gap-2 whitespace-nowrap transition-all duration-150 cursor-pointer shadow-2xs">
                            <span
                                style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 1.85rem; height: 1.85rem; flex-shrink: 0;">
                                <span
                                    style="display: inline-flex; align-items: center; justify-content: center; width: 100%; height: 100%; border-radius: 9999px; background-color: {{ $avatarBg }}; color: {{ $avatarColor }}; font-weight: 800; font-size: 0.78rem; line-height: 1; overflow: hidden; border: 1px solid {{ $avatarBorder }};">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Foto {{ auth()->user()->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover; display: block;">
                                    @else
                                        <span>{{ $userInitial }}</span>
                                    @endif
                                </span>
                                <span
                                    style="position: absolute; bottom: -1px; right: -1px; width: 0.62rem; height: 0.62rem; border-radius: 9999px; background-color: {{ $statusDotColor }}; border: 2px solid #ffffff; z-index: 2;"></span>
                            </span>

                            <span class="flex flex-col items-start text-left leading-tight">
                                <span class="text-xs font-bold text-zinc-900">{{ auth()->user()->name }}</span>
                                <span style="color: {{ $roleTextColor }};"
                                    class="text-[10px] font-semibold tracking-wide">
                                    {{ $roleLabel }}
                                </span>
                            </span>

                            <svg class="w-3.5 h-3.5 text-zinc-400 ml-0.5 shrink-0" fill="none" stroke="currentColor"
                                stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="profileDropdownMenu"
                            class="hidden absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-zinc-200/90 shadow-lg p-1.5 z-50">
                            <div class="flex items-center gap-2.5 px-3 py-2.5 border-b border-zinc-100 mb-1">
                                <span
                                    style="background-color: {{ $avatarBg }}; color: {{ $avatarColor }}; border-color: {{ $avatarBorder }};"
                                    class="inline-flex items-center justify-center w-9 h-9 rounded-full font-extrabold text-xs shrink-0 overflow-hidden border">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Foto {{ auth()->user()->name }}"
                                            class="w-full h-full object-cover">
                                    @else
                                        <span>{{ $userInitial }}</span>
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-zinc-900 truncate">{{ auth()->user()->name }}</p>
                                    <p style="color: {{ $roleTextColor }};" class="text-[11px] font-semibold">
                                        {{ $roleSubLabel }}
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-0.5">
                                <a href="{{ $editProfileUrl }}"
                                    class="w-full inline-flex items-center gap-2.5 px-3 py-2 rounded-xl text-left text-xs font-semibold text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900 transition">
                                    <svg class="w-4 h-4 text-zinc-500 shrink-0" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                    <span>Edit Profil</span>
                                </a>

                                @if (auth()->user()->isSeller() && \Illuminate\Support\Facades\Route::has('seller.dashboard'))
                                    <a href="{{ route('seller.dashboard') }}"
                                        class="w-full inline-flex items-center gap-2.5 px-3 py-2 rounded-xl text-left text-xs font-semibold text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900 transition">
                                        <svg class="w-4 h-4 text-zinc-500 shrink-0" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a7.723 7.723 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.47 6.47 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        <span>Pengaturan Toko</span>
                                    </a>
                                @elseif (auth()->user()->isCustomer() && \Illuminate\Support\Facades\Route::has('orders.index'))
                                    <a href="{{ route('orders.index') }}"
                                        class="w-full inline-flex items-center gap-2.5 px-3 py-2 rounded-xl text-left text-xs font-semibold text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900 transition">
                                        <svg class="w-4 h-4 text-zinc-500 shrink-0" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                        </svg>
                                        <span>Riwayat Pesanan</span>
                                    </a>
                                @endif
                            </div>

                            <div class="my-1 border-t border-zinc-100"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full inline-flex items-center gap-2.5 px-3 py-2 rounded-xl text-left text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-zinc-200/90 bg-white text-zinc-700 hover:text-zinc-900 hover:bg-zinc-50 whitespace-nowrap transition-all duration-150">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span>Masuk</span>
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white font-semibold whitespace-nowrap shadow-xs hover:shadow transition-all duration-200 active:scale-95">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                        </svg>
                        <span>Daftar</span>
                    </a>
                @endauth
            </div>

            {{-- Tombol Keranjang Ringkas & Hamburger (Mobile) --}}
            <div class="mp-nav-mobile">
                @auth
                    @if (auth()->user()->isCustomer())
                        <a href="{{ route('cart.index') }}" aria-label="Keranjang Belanja"
                            style="position: relative; display: inline-flex; align-items: center; justify-content: center; width: 2.35rem; height: 2.35rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #27272a; text-decoration: none;">
                            <svg style="width: 1.05rem; height: 1.05rem;" fill="none" stroke="currentColor"
                                stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                            </svg>
                            <span id="mobileCartCountBadge" data-cart-badge
                                style="position: absolute; top: -0.25rem; right: -0.25rem; width: 1.25rem; height: 1.25rem; display: {{ $cartCount > 0 ? 'inline-flex' : 'none' }}; align-items: center; justify-content: center; line-height: 1;"
                                class="rounded-full bg-emerald-500 text-white text-[11px] font-bold">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif
                @endauth

                <button type="button" id="mobileMenuBtn" aria-expanded="false" aria-controls="mobileNavDrawer"
                    aria-label="Buka atau tutup menu navigasi"
                    style="display: inline-flex; align-items: center; justify-content: center; width: 2.35rem; height: 2.35rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #18181b; cursor: pointer; padding: 0;">
                    <svg id="mobileMenuIconOpen" style="width: 1.15rem; height: 1.15rem;" fill="none"
                        stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg id="mobileMenuIconClose" style="width: 1.15rem; height: 1.15rem; display: none;"
                        fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Dropdown Menu Mobile Glossy (Tidak Mendorong Konten) --}}
        <div id="mobileNavDrawer" class="hidden border-t border-zinc-200/70 px-4 py-4 shadow-xl"
            style="position: absolute; left: 0; right: 0; top: 100%; z-index: 60; background-color: rgba(255, 255, 255, 0.84); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
            <div class="max-w-7xl mx-auto flex flex-col gap-1.5 text-sm font-medium">
                @auth
                    <div class="flex items-center gap-2.5 px-3.5 py-2.5 mb-1.5 rounded-2xl border border-zinc-200/70"
                        style="background-color: rgba(255, 255, 255, 0.65);">
                        <span
                            style="background-color: {{ $avatarBg }}; color: {{ $avatarColor }}; border-color: {{ $avatarBorder }};"
                            class="relative inline-flex items-center justify-center w-8 h-8 rounded-full font-extrabold text-xs shrink-0 overflow-hidden border">
                            @if ($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="Foto {{ auth()->user()->name }}"
                                    class="w-full h-full object-cover">
                            @else
                                <span>{{ $userInitial }}</span>
                            @endif
                        </span>
                        <div class="flex flex-col min-w-0 leading-tight">
                            <span class="font-bold text-zinc-900 truncate">{{ auth()->user()->name }}</span>
                            <span style="color: {{ $roleTextColor }};" class="text-[11px] font-semibold">
                                {{ $roleLabel }}
                            </span>
                        </div>
                    </div>
                @endauth

                {{-- Katalog --}}
                <a href="{{ route('home') }}"
                    class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('home') ? 'bg-zinc-900 text-white font-semibold' : 'text-zinc-800 hover:bg-white/75' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72m-13.5 8.65h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .415.336.75.75.75Z" />
                    </svg>
                    <span>Katalog</span>
                </a>

                @auth
                    @if (auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'text-emerald-700 bg-emerald-50/75 hover:bg-emerald-100/80 font-semibold' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-zinc-900 text-white font-semibold' : 'text-zinc-800 hover:bg-white/75' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                            <span>Laporan</span>
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('seller.dashboard') ? 'bg-emerald-600 text-white font-semibold' : 'text-emerald-700 bg-emerald-50/75 hover:bg-emerald-100/80 font-semibold' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                            </svg>
                            <span>Dashboard Toko</span>
                        </a>
                        <a href="{{ route('seller.reports.index') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ request()->routeIs('seller.reports.*') ? 'bg-zinc-900 text-white font-semibold' : 'text-zinc-800 hover:bg-white/75' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                            <span>Laporan</span>
                        </a>
                    @else
                        {{-- Keranjang --}}
                        <a href="{{ route('cart.index') }}"
                            class="flex items-center justify-between px-4 py-2.5 rounded-xl transition {{ request()->routeIs('cart.*') ? 'bg-emerald-600 text-white font-semibold' : 'text-zinc-800 hover:bg-white/75' }}">
                            <span class="inline-flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                                <span>Keranjang</span>
                            </span>
                            <span id="drawerCartCountBadge"
                                style="display: {{ $cartCount > 0 ? 'inline-flex' : 'none' }}; align-items: center; justify-content: center;"
                                class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('cart.*') ? 'bg-white text-emerald-700' : 'bg-emerald-600 text-white' }}">
                                {{ $cartCount }}
                            </span>
                        </a>

                        {{-- Pesanan --}}
                        <a href="{{ route('orders.index') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl transition {{ $isOrdersActive ? 'bg-zinc-900 text-white font-semibold' : 'text-zinc-800 hover:bg-white/75' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                            <span>Pesanan</span>
                        </a>
                    @endif

                    {{-- Edit Profil (Mobile) --}}
                    <a href="{{ $editProfileUrl }}"
                        class="flex items-center gap-2.5 px-4 py-2.5 rounded-xl text-zinc-800 hover:bg-white/75 transition">
                        <svg class="w-4 h-4 text-zinc-500 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span>Edit Profil</span>
                    </a>

                    {{-- Keluar --}}
                    <form action="{{ route('logout') }}" method="POST" class="mt-2 pt-2 border-t border-zinc-200/70">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-2.5 text-left px-4 py-2.5 rounded-xl hover:bg-red-50/80 text-red-600 font-semibold text-sm transition cursor-pointer"
                            style="background-color: rgba(254, 242, 242, 0.72);">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 mt-2 pt-2 border-t border-zinc-200/70">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-zinc-200/80 text-zinc-800 font-semibold hover:bg-white/90 transition"
                            style="background-color: rgba(255, 255, 255, 0.75);">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                            </svg>
                            <span>Masuk</span>
                        </a>
                        <a href="{{ route('register') }}"
                            class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-emerald-600 text-white font-semibold transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                            </svg>
                            <span>Daftar</span>
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    {{-- 1. Notifikasi Sukses --}}
    @if (session('success'))
        <div id="flashSuccessAlert" role="alert" style="transition: opacity 0.3s ease, transform 0.3s ease;"
            class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div style="border: 1.5px solid #86efac; background-color: #ecfdf5; color: #064e3b;"
                class="relative overflow-hidden rounded-2xl shadow-xs">
                <div class="flex items-center justify-between gap-4 px-5 py-4 sm:py-5 text-sm font-semibold">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span style="background-color: #d1fae5; color: #047857; border: 1px solid #86efac;"
                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <span class="leading-relaxed">{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="window.dismissFlashAlert('flashSuccessAlert')"
                        aria-label="Tutup notifikasi" style="color: #047857;"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl hover:bg-emerald-200/70 transition cursor-pointer shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div style="height: 4px; width: 100%; background-color: #dcfce7;">
                    <div id="flashSuccessProgress"
                        style="height: 100%; width: 100%; background-color: #4ade80; transform-origin: right center; transform: scaleX(1); transition: transform 3.5s linear;">
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 2. Notifikasi Error (misal stok tidak mencukupi) --}}
    @if (session('error'))
        <div id="flashErrorAlert" role="alert" style="transition: opacity 0.3s ease, transform 0.3s ease;"
            class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 mt-6">
            <div style="border: 1.5px solid #fca5a5; background-color: #fef2f2; color: #7f1d1d;"
                class="relative overflow-hidden rounded-2xl shadow-xs">
                <div class="flex items-center justify-between gap-4 px-5 py-4 sm:py-5 text-sm font-semibold">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span style="background-color: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;"
                            class="inline-flex items-center justify-center w-8 h-8 rounded-xl shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                            </svg>
                        </span>
                        <span class="leading-relaxed">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="window.dismissFlashAlert('flashErrorAlert')"
                        aria-label="Tutup notifikasi" style="color: #b91c1c;"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-xl hover:bg-red-200/70 transition cursor-pointer shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div style="height: 4px; width: 100%; background-color: #fee2e2;">
                    <div id="flashErrorProgress"
                        style="height: 100%; width: 100%; background-color: #f87171; transform-origin: left center; transform: scaleX(1); transition: transform 3.5s linear;">
                    </div>
                </div>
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

                <button type="button" onclick="window.hideToast()" aria-label="Tutup notifikasi"
                    style="background: transparent; border: none; color: #a1a1aa; cursor: pointer; padding: 0.2rem; border-radius: 0.5rem; line-height: 1; flex-shrink: 0;">
                    <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" stroke-width="2.2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div style="height: 3px; width: 100%; background-color: #f4f4f5;">
                <div id="toastProgress"
                    style="height: 100%; width: 100%; background-color: #10b981; transform-origin: left;"></div>
            </div>
        </div>
    </div>

    <script>
        let toastTimer;
        const flashTimers = {};
        const CART_COUNT_STORAGE_KEY = 'mp_cart_count_user_{{ auth()->id() ?? 'guest' }}';

        window.getStoredCartBadgeCount = function() {
            try {
                const raw = sessionStorage.getItem(CART_COUNT_STORAGE_KEY);
                if (raw === null) return null;
                const parsed = parseInt(raw, 10);
                return Number.isNaN(parsed) ? null : Math.max(0, parsed);
            } catch (e) {
                return null;
            }
        };

        window.hideToast = function() {
            clearTimeout(toastTimer);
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

        window.dismissFlashAlert = function(elementId) {
            const el = document.getElementById(elementId);
            if (!el || el.dataset.dismissed === 'true') return;
            el.dataset.dismissed = 'true';

            if (flashTimers[elementId]) {
                clearTimeout(flashTimers[elementId]);
            }

            el.style.opacity = '0';
            el.style.transform = 'translateY(-0.5rem)';

            setTimeout(() => {
                el.remove();
            }, 300);
        };

        window.updateCartBadge = function(newCount, persist = true) {
            const countNum = Math.max(0, Number(newCount ?? 0));

            if (persist) {
                try {
                    sessionStorage.setItem(CART_COUNT_STORAGE_KEY, String(countNum));
                } catch (e) {}
            }

            ['cartCountBadge', 'mobileCartCountBadge', 'drawerCartCountBadge'].forEach((id) => {
                const badge = document.getElementById(id);
                if (!badge) return;
                badge.textContent = String(countNum);
                if (countNum <= 0) {
                    badge.classList.add('hidden');
                    badge.style.display = 'none';
                } else {
                    badge.classList.remove('hidden');
                    badge.style.display = 'inline-flex';
                }
            });
        };

        function syncBadgeFromServerOrStorage() {
            const serverCount = {{ (int) $cartCount }};
            window.updateCartBadge(serverCount, true);
        }

        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                const storedCount = window.getStoredCartBadgeCount();
                if (storedCount !== null) {
                    window.updateCartBadge(storedCount, false);
                }
            } else {
                syncBadgeFromServerOrStorage();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            syncBadgeFromServerOrStorage();

            [{
                    id: 'flashSuccessAlert',
                    progressId: 'flashSuccessProgress'
                },
                {
                    id: 'flashErrorAlert',
                    progressId: 'flashErrorProgress'
                },
            ].forEach(({
                id,
                progressId
            }) => {
                const alertEl = document.getElementById(id);
                if (!alertEl) return;

                const progressEl = document.getElementById(progressId);
                if (progressEl) {
                    progressEl.style.transition = 'none';
                    progressEl.style.transformOrigin = 'left center';
                    progressEl.style.transform = 'scaleX(1)';
                    void progressEl.offsetWidth;
                    progressEl.style.transition = 'transform 3.5s linear';
                    progressEl.style.transform = 'scaleX(0)';
                }

                flashTimers[id] = setTimeout(() => {
                    window.dismissFlashAlert(id);
                }, 3500);
            });

            const menuBtn = document.getElementById('mobileMenuBtn');
            const drawer = document.getElementById('mobileNavDrawer');
            const iconOpen = document.getElementById('mobileMenuIconOpen');
            const iconClose = document.getElementById('mobileMenuIconClose');

            if (menuBtn && drawer) {
                menuBtn.addEventListener('click', () => {
                    const isOpen = !drawer.classList.contains('hidden');
                    drawer.classList.toggle('hidden', isOpen);
                    menuBtn.setAttribute('aria-expanded', String(!isOpen));
                    if (iconOpen) iconOpen.style.display = isOpen ? 'block' : 'none';
                    if (iconClose) iconClose.style.display = isOpen ? 'none' : 'block';
                });
            }

            const profileBtn = document.getElementById('profileDropdownBtn');
            const profileMenu = document.getElementById('profileDropdownMenu');
            const profileWrap = document.getElementById('profileDropdownWrap');

            if (profileBtn && profileMenu) {
                profileBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = !profileMenu.classList.contains('hidden');
                    profileMenu.classList.toggle('hidden', isOpen);
                    profileBtn.setAttribute('aria-expanded', String(!isOpen));
                });

                document.addEventListener('click', (e) => {
                    if (profileWrap && !profileWrap.contains(e.target)) {
                        profileMenu.classList.add('hidden');
                        profileBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
    </script>
</body>

</html>
