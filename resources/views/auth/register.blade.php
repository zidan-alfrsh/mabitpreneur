@extends('layouts.app')

@section('title', 'Register — mabitpreneur')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 sm:p-10 rounded-3xl shadow-sm border border-zinc-200/80">
    <h1 class="text-2xl font-extrabold tracking-tight text-zinc-900 mb-1">Buat Akun Baru</h1>
    <p class="text-sm text-zinc-500 mb-7">Mulai belanja atau buka toko mahasiswa di mabitpreneur.</p>

    @if($errors->any())
        <div class="mb-5 p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Daftar Sebagai</label>
            <select name="role" id="roleSelect" class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer (Pembeli)</option>
                <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Seller (Penjual Mahasiswa)</option>
            </select>
        </div>

        <div id="storeNameField" class="{{ old('role') === 'seller' ? '' : 'hidden' }}">
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Kedai Kopi Mahasiswa"
                class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">No. WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812..."
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:border-emerald-600 focus:ring-2 focus:ring-emerald-500/20 transition">
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-full bg-zinc-900 hover:bg-emerald-600 text-white text-sm font-bold transition shadow-xs cursor-pointer mt-2">
            Buat Akun
        </button>
    </form>
</div>

<script>
    document.getElementById('roleSelect').addEventListener('change', function () {
        const storeField = document.getElementById('storeNameField');
        storeField.classList.toggle('hidden', this.value !== 'seller');
    });
</script>
@endsection