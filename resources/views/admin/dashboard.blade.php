@extends('layouts.app')

@section('title', 'Super Admin — Mabitpreneur')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-6">Dashboard Super Admin Mabitpreneur</h1>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs text-slate-500">Total Pengguna</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['users'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs text-slate-500">Total Toko Mahasiswa</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['stores'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs text-slate-500">Total Produk</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['products'] }}</p>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200">
        <p class="text-xs text-slate-500">Total Transaksi</p>
        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $stats['orders'] }}</p>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200">
        <h2 class="font-bold text-slate-900">Verifikasi Toko Mahasiswa</h2>
    </div>
    <div class="divide-y divide-slate-100">
        @foreach($stores as $store)
            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-sm">
                <div>
                    <p class="font-bold text-slate-900">{{ $store->name }}</p>
                    <p class="text-slate-500">Pemilik: {{ $store->user->name }} ({{ $store->user->email }})</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $store->is_verified ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ $store->is_verified ? 'Terverifikasi' : 'Belum Diverifikasi' }}
                    </span>
                    <form action="{{ route('admin.stores.verify', $store) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-xs font-medium">
                            {{ $store->is_verified ? 'Nonaktifkan' : 'Verifikasi Toko' }}
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection