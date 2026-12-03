@extends('layouts.app')

@section('title', 'Masuk — Mabitpreneur')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Masuk ke Mabitpreneur</h1>
    <p class="text-sm text-slate-500 mb-6">Gunakan akun Customer, Seller, atau Super Admin.</p>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" name="password" required
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun? <a href="{{ route('register') }}" class="text-emerald-700 font-semibold hover:underline">Daftar sekarang</a>
    </p>
</div>
@endsection