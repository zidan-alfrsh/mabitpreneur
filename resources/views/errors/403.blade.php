@extends('layouts.app')

@section('title', '403 Akses Ditolak — mabitpreneur')

@section('content')
<div style="max-width: 34rem; margin: 2.5rem auto; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.75rem; padding: 2.25rem 1.85rem; text-align: center; box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.04);">
    <div style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.3rem 0.85rem; border-radius: 9999px; background-color: #fef2f2; border: 1px solid #fecaca; color: #dc2626; font-size: 0.72rem; font-weight: 700; margin-bottom: 1rem;">
        <span>Error 403</span>
        <span>&bull;</span>
        <span>Akses Ditolak</span>
    </div>

    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0 0 0.55rem;">
        Kamu Tidak Memiliki Akses
    </h1>

    <p style="font-size: 0.8125rem; color: #71717a; margin: 0 0 1.65rem; line-height: 1.6;">
        {{ $exception->getMessage() ?: 'Halaman atau aksi ini hanya dapat diakses oleh peran atau pemilik akun yang sesuai.' }}
    </p>

    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 0.65rem;">
        <a href="{{ route('home') }}"
           style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.75rem 1.4rem; border-radius: 9999px; text-decoration: none; font-size: 0.8rem; font-weight: 700;"
           class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
            <span>Kembali ke Katalog</span>
            <span>&rarr;</span>
        </a>

        <button type="button" onclick="window.history.back()"
                style="padding: 0.75rem 1.25rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #ffffff; color: #3f3f46; font-size: 0.8rem; font-weight: 700; cursor: pointer;">
            Halaman Sebelumnya
        </button>
    </div>
</div>
@endsection
