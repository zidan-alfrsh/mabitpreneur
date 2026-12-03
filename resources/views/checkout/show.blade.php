@extends('layouts.app')

@section('title', 'Checkout — mabitpreneur')

@section('content')
<style>
    .checkout-wrapper {
        max-width: 72rem;
        margin: 0 auto;
    }
    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.75rem;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .checkout-grid {
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        }
        .checkout-sticky {
            position: sticky;
            top: 5.5rem;
        }
    }
    .step-badge {
        width: 1.75rem;
        height: 1.75rem;
        min-width: 1.75rem;
        border-radius: 9999px;
        background-color: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #047857;
        font-size: 0.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .summary-thumb {
        width: 3.5rem;
        height: 3.5rem;
        min-width: 3.5rem;
        border-radius: 0.875rem;
        background-color: #f4f4f5;
        border: 1px solid #e4e4e7;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .summary-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .checkout-input {
        width: 100%;
        padding: 0.7rem 0.95rem;
        border-radius: 0.75rem;
        border: 1px solid #d4d4d8;
        font-size: 0.875rem;
        color: #18181b;
        background-color: #ffffff;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .checkout-input:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
    }
</style>

<div class="checkout-wrapper">
    {{-- Header & Navigasi --}}
    <div style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem;">
        <div>
            <a href="{{ route('cart.index') }}"
               style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 600; color: #71717a; text-decoration: none; margin-bottom: 0.65rem;">
                <span>&larr;</span>
                <span>Kembali ke Keranjang</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                Checkout Pesanan
            </h1>
            <div style="margin-top: 0.6rem; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background: #ffffff; border: 1px solid #e4e4e7; font-size: 0.75rem; color: #52525b;">
                <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background-color: #10b981;"></span>
                <span>Toko penjual: <strong style="color: #18181b;">{{ $store->name }}</strong></span>
            </div>
        </div>

        {{-- Indikator Langkah --}}
        <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; font-weight: 600;">
            <span style="padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #18181b; color: #ffffff;">1. Pengiriman</span>
            <span style="color: #d4d4d8;">&rarr;</span>
            <span style="padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #f4f4f5; color: #71717a;">2. Pembayaran</span>
        </div>
    </div>

    <form action="{{ route('checkout.store', $store) }}" method="POST" id="checkoutForm" class="checkout-grid">
        @csrf
        <input type="hidden" name="destination_city_name" id="destinationCityName" value="Kabupaten Bogor">
        <input type="hidden" name="shipping_service" id="shippingServiceInput" value="">
        <input type="hidden" name="shipping_cost" id="shippingCostInput" value="0">

        {{-- Kolom Kiri: Alamat & Metode Pengiriman --}}
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            {{-- Kartu 1: Alamat Penerima --}}
            <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                <div style="display: flex; align-items: center; gap: 0.75rem; padding-bottom: 1.1rem; margin-bottom: 1.25rem; border-bottom: 1px solid #f4f4f5;">
                    <span class="step-badge">1</span>
                    <div>
                        <h2 style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Alamat Penerima</h2>
                        <p style="font-size: 0.75rem; color: #71717a; margin: 0.15rem 0 0;">Pastikan nomor WhatsApp aktif untuk koordinasi pengantaran.</p>
                    </div>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1.1rem;">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" required class="checkout-input">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">No. WhatsApp / Telepon</label>
                            <input type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" required placeholder="0812xxxxxxxx" class="checkout-input">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kota / Kabupaten Tujuan</label>
                        <select id="citySelect" required class="checkout-input">
                            @foreach($cities as $city)
                                <option value="{{ $city['id'] }}" data-name="{{ $city['name'] }}">{{ $city['name'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Detail Alamat Lengkap (Asrama / Kos / Jalan / Patokan)</label>
                        <textarea name="address_detail" rows="3" required placeholder="Contoh: Asrama Putra Bina Tauhid Kamar 12, Jl. Raya Ciawi..." class="checkout-input" style="resize: vertical;">{{ old('address_detail') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Kartu 2: Metode Pengiriman --}}
            <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; padding-bottom: 1.1rem; margin-bottom: 1.25rem; border-bottom: 1px solid #f4f4f5;">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span class="step-badge">2</span>
                        <div>
                            <h2 style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Metode Pengiriman</h2>
                            <p style="font-size: 0.75rem; color: #71717a; margin: 0.15rem 0 0;">Pilih kurir atau ambil langsung di area kampus.</p>
                        </div>
                    </div>
                    <span style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #f4f4f5; color: #3f3f46; font-size: 0.75rem; font-weight: 600;">
                        Berat: {{ number_format($totalWeight, 0, ',', '.') }} gr
                    </span>
                </div>

                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Pilih Kurir</label>
                        <select name="courier" id="courierSelect" required class="checkout-input">
                            <option value="pickup">Ambil di Kampus / Area Bina Tauhid (Gratis)</option>
                            <option value="jne">JNE Express</option>
                            <option value="pos">POS Indonesia</option>
                            <option value="tiki">TIKI</option>
                        </select>
                    </div>

                    <div id="serviceOptionsContainer" style="display: flex; flex-direction: column; gap: 0.65rem;">
                        <p class="text-xs text-zinc-400">Memuat layanan pengiriman...</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Belanja --}}
        <div class="checkout-sticky">
            <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1rem; margin-bottom: 1.1rem; border-bottom: 1px solid #f4f4f5;">
                    <h2 style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Ringkasan Belanja</h2>
                    <span style="font-size: 0.75rem; font-weight: 500; color: #a1a1aa;">{{ $items->sum('quantity') }} barang</span>
                </div>

                {{-- Daftar Produk --}}
                <div style="display: flex; flex-direction: column; gap: 0.9rem; max-height: 16rem; overflow-y: auto; margin-bottom: 1.25rem;">
                    @foreach($items as $item)
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0;">
                                <div class="summary-thumb">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                                    @else
                                        <span style="font-weight: 700; color: #a1a1aa; font-size: 0.875rem;">
                                            {{ strtoupper(substr($item->product->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div style="min-width: 0;">
                                    <p style="font-size: 0.8125rem; font-weight: 700; color: #18181b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $item->product->name }}
                                    </p>
                                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.2rem 0 0;">
                                        {{ $item->quantity }} &times; Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <span style="font-size: 0.8125rem; font-weight: 700; color: #18181b; white-space: nowrap; flex-shrink: 0;">
                                Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>

                {{-- Rincian Biaya --}}
                <div style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 1rem; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.75rem; margin-bottom: 1.35rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; color: #52525b;">
                        <span>Subtotal Produk</span>
                        <span style="font-weight: 600; color: #18181b; white-space: nowrap;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; color: #52525b;">
                        <span>Ongkos Kirim</span>
                        <span id="shippingCostDisplay" style="font-weight: 600; color: #18181b; white-space: nowrap;">Rp 0</span>
                    </div>
                    <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; font-weight: 800; color: #18181b; padding-top: 0.75rem; border-top: 1px solid #e4e4e7;">
                        <span>Total Tagihan</span>
                        <span id="grandTotalDisplay" style="font-size: 1rem; color: #047857; white-space: nowrap;">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>

                <button type="submit" id="submitOrderBtn"
                        style="width: 100%; padding: 0.9rem 1.5rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.8125rem; font-weight: 700;"
                        class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-sm cursor-pointer active:scale-[0.99]">
                    <span>Buat Pesanan &amp; Lanjut Bayar</span>
                    <span>&rarr;</span>
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    const subtotal = {{ (int) $subtotal }};
    const totalWeight = {{ (int) $totalWeight }};
    const storeId = {{ (int) $store->id }};

    const citySelect = document.getElementById('citySelect');
    const courierSelect = document.getElementById('courierSelect');
    const container = document.getElementById('serviceOptionsContainer');
    const cityNameInput = document.getElementById('destinationCityName');
    const serviceInput = document.getElementById('shippingServiceInput');
    const costInput = document.getElementById('shippingCostInput');
    const costDisplay = document.getElementById('shippingCostDisplay');
    const grandTotalDisplay = document.getElementById('grandTotalDisplay');

    function formatRupiah(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function highlightSelectedCard() {
        document.querySelectorAll('.shipping-option-card').forEach((card) => {
            const radio = card.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                card.style.borderColor = '#10b981';
                card.style.backgroundColor = 'rgba(236, 253, 245, 0.45)';
            } else {
                card.style.borderColor = '#e4e4e7';
                card.style.backgroundColor = '#ffffff';
            }
        });
    }

    function selectShippingService(serviceName, cost) {
        serviceInput.value = serviceName;
        costInput.value = cost;
        costDisplay.textContent = formatRupiah(cost);
        grandTotalDisplay.textContent = formatRupiah(subtotal + Number(cost));
        highlightSelectedCard();
    }

    async function fetchShippingCost() {
        const selectedOption = citySelect.options[citySelect.selectedIndex];
        cityNameInput.value = selectedOption.dataset.name;

        container.innerHTML = '<p class="text-xs text-zinc-400">Menghitung tarif pengiriman...</p>';

        try {
            const response = await fetch('{{ route('checkout.shipping-cost') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    store_id: storeId,
                    destination_city_id: citySelect.value,
                    courier: courierSelect.value,
                    weight: totalWeight,
                }),
            });

            const data = await response.json();
            const services = data.services || [];

            if (!services.length) {
                container.innerHTML = '<p class="text-xs text-red-500">Layanan pengiriman tidak tersedia.</p>';
                selectShippingService('', 0);
                return;
            }

            container.innerHTML = services.map((srv, idx) => `
                <label class="shipping-option-card"
                       style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.9rem 1rem; border-radius: 1rem; border: 1px solid #e4e4e7; cursor: pointer; transition: all 0.15s ease;">
                    <div style="display: flex; align-items: flex-start; gap: 0.7rem; min-width: 0;">
                        <input type="radio" name="service_radio" ${idx === 0 ? 'checked' : ''}
                               onchange="selectShippingService('${srv.service}', ${srv.cost})"
                               style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                        <div style="min-width: 0;">
                            <p style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0;">${srv.service}</p>
                            <p style="font-size: 0.7rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.4;">${srv.description} &bull; Estimasi ${srv.etd}</p>
                        </div>
                    </div>
                    <span style="font-size: 0.75rem; font-weight: 800; color: #047857; white-space: nowrap; flex-shrink: 0;">${formatRupiah(srv.cost)}</span>
                </label>
            `).join('');

            selectShippingService(services[0].service, services[0].cost);
        } catch (err) {
            container.innerHTML = '<p class="text-xs text-red-500">Gagal memuat ongkos kirim.</p>';
        }
    }

    citySelect.addEventListener('change', fetchShippingCost);
    courierSelect.addEventListener('change', fetchShippingCost);
    fetchShippingCost();
</script>
@endsection