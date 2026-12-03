<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'mabitpreneur — marketplace mahasiswa')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-zinc-50 text-zinc-900 antialiased min-h-screen flex flex-col selection:bg-emerald-500 selection:text-white">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-zinc-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/logo.png') }}"
                     alt="logo mabitpreneur"
                     class="h-8 w-auto object-contain"
                     onerror="this.style.display='none'">
                <span class="font-extrabold text-xl tracking-tight lowercase text-zinc-900 group-hover:text-emerald-600 transition">
                    mabitpreneur
                </span>
            </a>

            <div class="flex items-center gap-5 text-sm font-medium lowercase">
                <a href="{{ route('home') }}" class="text-zinc-600 hover:text-zinc-900 transition">
                    katalog
                </a>

                @auth
                    @if(auth()->user()->isSuperAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition">
                            dashboard admin
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="text-emerald-600 font-semibold hover:text-emerald-700 transition">
                            dashboard toko
                        </a>
                    @else
                        <span class="text-zinc-500 hidden sm:inline">halo, {{ strtolower(auth()->user()->name) }}</span>
                    @endif

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 rounded-full bg-zinc-100 hover:bg-red-50 hover:text-red-600 text-zinc-700 font-medium lowercase transition cursor-pointer">
                            keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-zinc-600 hover:text-zinc-900 transition">
                        masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-zinc-900 text-white hover:bg-emerald-600 transition shadow-xs">
                        daftar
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