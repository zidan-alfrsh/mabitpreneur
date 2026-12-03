@extends('layouts.app')

@section('title', 'Daftar Akun — Mabitpreneur')

@section('content')
<div class="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Daftar Akun Baru</h1>
    <p class="text-sm text-slate-500 mb-6">Bergabung sebagai pembeli atau buka toko mahasiswa Bina Tauhid.</p>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Daftar Sebagai</label>
            <select name="role" id="roleSelect" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer (Pembeli)</option>
                <option value="seller" {{ old('role') === 'seller' ? 'selected' : '' }}>Seller (Mahasiswa Penjual)</option>
            </select>
        </div>

        <div id="storeNameField" class="{{ old('role') === 'seller' ? '' : 'hidden' }}">
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Toko</label>
            <input type="text" name="store_name" value="{{ old('store_name') }}" placeholder="Contoh: Kedai Kopi Mahasiswa"
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">No. WhatsApp / HP</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="0812..."
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" required class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">{{ old('address') }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:border-emerald-600">
            </div>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold transition">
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