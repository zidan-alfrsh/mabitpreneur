@extends('layouts.app')

@section('title', 'masuk — mabitpreneur')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 sm:p-10 rounded-3xl shadow-sm border border-zinc-200/80">
    <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 mb-1">Selamat Datang Kembali</h1>
    <p class="text-sm text-zinc-500 mb-7">Masuk ke akun customer, seller, atau admin mabitpreneur.</p>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Password</label>
            <input type="password" name="password" required placeholder="••••••••"
                class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
        </div>

        <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 text-zinc-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-zinc-300 text-emerald-600 focus:ring-emerald-500">
                <span>Ingat sesi saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-sm font-bold transition shadow-xs cursor-pointer mt-2">
            Masuk
        </button>
    </form>

    <p class="mt-7 text-center text-xs text-zinc-500">
        Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-600 font-bold hover:underline">Daftar sekarang</a>
    </p>
</div>
@endsection