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

        .pickup-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 9999px;
            border: 1px solid #d1fae5;
            background-color: #ecfdf5;
            color: #047857;
            font-size: 0.72rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pickup-chip:hover {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .pickup-info-box {
            padding: 0.85rem 1rem;
            border-radius: 0.9rem;
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 0.75rem;
            line-height: 1.5;
        }

        .payment-option-card {
            display: flex;
            align-items: flex-start;
            gap: 0.7rem;
            padding: 0.85rem 1rem;
            border-radius: 1rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }
    </style>

    <div class="checkout-wrapper">
        {{-- Header & Navigasi --}}
        <div
            style="display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.75rem;">
            <div>
                <a href="{{ route('cart.index') }}"
                    style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.75rem; font-weight: 600; color: #71717a; text-decoration: none; margin-bottom: 0.65rem;">
                    <span>&larr;</span>
                    <span>Kembali ke Keranjang</span>
                </a>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-zinc-900" style="margin: 0;">
                    Checkout Pesanan
                </h1>
                <div
                    style="margin-top: 0.6rem; display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background: #ffffff; border: 1px solid #e4e4e7; font-size: 0.75rem; color: #52525b;">
                    <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; background-color: #10b981;"></span>
                    <span>Toko penjual: <strong style="color: #18181b;">{{ $store->name }}</strong></span>
                </div>
            </div>

            {{-- Indikator Langkah --}}
            <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.75rem; font-weight: 600;">
                <span style="padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #18181b; color: #ffffff;">1.
                    Pengiriman</span>
                <span style="color: #d4d4d8;">&rarr;</span>
                <span style="padding: 0.4rem 0.9rem; border-radius: 9999px; background-color: #f4f4f5; color: #71717a;">2.
                    Pembayaran</span>
            </div>
        </div>

        @if ($errors->any())
            <div
                style="margin-bottom: 1.25rem; padding: 0.9rem 1.15rem; border-radius: 1rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.8rem;">
                <strong style="display: block; margin-bottom: 0.25rem;">Periksa kembali data checkout:</strong>
                <ul style="margin: 0; padding-left: 1.15rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store', $store) }}" method="POST" id="checkoutForm" class="checkout-grid">
            @csrf
            <input type="hidden" name="destination_city_name" id="destinationCityName"
                value="{{ old('destination_city_name', 'Kabupaten Bogor') }}">
            <input type="hidden" name="shipping_service" id="shippingServiceInput"
                value="{{ old('shipping_service', '') }}">
            <input type="hidden" name="shipping_cost" id="shippingCostInput" value="{{ old('shipping_cost', 0) }}">

            {{-- Kolom Kiri: Alamat & Metode Pengiriman --}}
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                {{-- Kartu 1: Alamat Penerima / Titik Temu --}}
                <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                    <div
                        style="display: flex; align-items: center; gap: 0.75rem; padding-bottom: 1.1rem; margin-bottom: 1.25rem; border-bottom: 1px solid #f4f4f5;">
                        <span class="step-badge">1</span>
                        <div>
                            <h2 id="step1Title" style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Titik
                                Temu &amp; Data Penerima</h2>
                            <p id="step1Subtitle" style="font-size: 0.75rem; color: #71717a; margin: 0.15rem 0 0;">Sepakati
                                titik temu di area kampus atau isi alamat pengiriman bila pakai ekspedisi.</p>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1.1rem;">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Penerima</label>
                                <input type="text" name="recipient_name"
                                    value="{{ old('recipient_name', auth()->user()->name) }}" required
                                    class="checkout-input">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">No. WhatsApp /
                                    Telepon</label>
                                <input type="text" name="recipient_phone"
                                    value="{{ old('recipient_phone', auth()->user()->phone) }}" required
                                    placeholder="0812xxxxxxxx" class="checkout-input">
                            </div>
                        </div>

                        <div id="cityFieldWrapper">
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kota / Kabupaten Tujuan</label>
                            <select id="citySelect" class="checkout-input">
                                @foreach ($cities as $city)
                                    <option value="{{ $city['id'] }}" data-name="{{ $city['name'] }}">
                                        {{ $city['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="pickupPresetWrapper">
                            <div class="pickup-info-box" style="margin-bottom: 0.75rem;">
                                <strong>Ambil di Kampus (Tanpa Ongkir / Rp 0):</strong> Pilih area kampus di bawah atau
                                tulis lokasi &amp; waktu kesepakatan. Kamu bisa memilih bayar tunai saat ketemuan (COD)
                                atau bayar online via Midtrans.
                            </div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Pilih Cepat Area Kampus /
                                Kesepakatan</label>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.45rem;">
                                <button type="button" class="pickup-chip" data-preset="Asrama Putra Bina Tauhid">Asrama
                                    Putra Bina Tauhid</button>
                                <button type="button" class="pickup-chip" data-preset="Asrama Putri Bina Tauhid">Asrama
                                    Putri Bina Tauhid</button>
                                <button type="button" class="pickup-chip"
                                    data-preset="Area Fakultas / Ruang Kuliah">Fakultas / Ruang Kuliah</button>
                                <button type="button" class="pickup-chip" data-preset="Masjid Kampus">Masjid
                                    Kampus</button>
                                <button type="button" class="pickup-chip" data-preset="Kantin / Gazebo Kampus">Kantin /
                                    Gazebo</button>
                                <button type="button" class="pickup-chip" data-preset="Deal lokasi & jam via WhatsApp">Deal
                                    via WhatsApp</button>
                            </div>
                        </div>

                        <div>
                            <label id="addressDetailLabel" class="block text-xs font-semibold text-zinc-700 mb-1.5">
                                Titik Temu di Kampus &amp; Catatan Waktu
                            </label>
                            <textarea name="address_detail" id="addressDetailInput" rows="3" required
                                placeholder="Contoh: Ketemu di depan Masjid / Lobi Fakultas setelah Dzuhur, atau tulis usulan waktu & lokasi..."
                                class="checkout-input" style="resize: vertical;">{{ old('address_detail') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Kartu 2: Metode Pengiriman & Pembayaran --}}
                <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                    <div
                        style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; padding-bottom: 1.1rem; margin-bottom: 1.25rem; border-bottom: 1px solid #f4f4f5;">
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            <span class="step-badge">2</span>
                            <div>
                                <h2 style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Metode Pengiriman
                                </h2>
                                <p style="font-size: 0.75rem; color: #71717a; margin: 0.15rem 0 0;">Ambil langsung di kampus
                                    gratis ongkir atau pilih ekspedisi.</p>
                            </div>
                        </div>
                        <span
                            style="padding: 0.3rem 0.75rem; border-radius: 9999px; background-color: #f4f4f5; color: #3f3f46; font-size: 0.75rem; font-weight: 600;">
                            Berat: {{ number_format($totalWeight, 0, ',', '.') }} gr
                        </span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Pilih Kurir</label>
                            <select name="courier" id="courierSelect" required class="checkout-input">
                                <option value="pickup" {{ old('courier', 'pickup') === 'pickup' ? 'selected' : '' }}>Ambil
                                    di Kampus / Area Bina Tauhid (Gratis)</option>
                                <option value="jne" {{ old('courier') === 'jne' ? 'selected' : '' }}>JNE Express
                                </option>
                                <option value="pos" {{ old('courier') === 'pos' ? 'selected' : '' }}>POS Indonesia
                                </option>
                                <option value="tiki" {{ old('courier') === 'tiki' ? 'selected' : '' }}>TIKI</option>
                            </select>
                        </div>

                        <div id="serviceOptionsContainer" style="display: flex; flex-direction: column; gap: 0.65rem;">
                            <p class="text-xs text-zinc-400">Memuat layanan pengiriman...</p>
                        </div>

                        {{-- Opsi Pembayaran Khusus Ambil di Kampus (COD / Midtrans) --}}
                        <div id="paymentMethodWrapper"
                            style="padding-top: 0.85rem; border-top: 1px solid #f4f4f5; display: flex; flex-direction: column; gap: 0.55rem;">
                            <label class="block text-xs font-semibold text-zinc-700">Metode Pembayaran (Ambil di
                                Kampus)</label>

                            <label class="payment-option-card" id="codCard">
                                <input type="radio" name="payment_method" value="cod" id="payMethodCod"
                                    {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                    style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                                <div>
                                    <p style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0;">
                                        COD / Bayar di Tempat saat Ketemuan
                                    </p>
                                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.4;">
                                        Bayar langsung ke penjual saat serah-terima di area kampus. Pesanan langsung masuk
                                        antrean proses penjual.
                                    </p>
                                </div>
                            </label>

                            <label class="payment-option-card" id="midtransCard">
                                <input type="radio" name="payment_method" value="midtrans" id="payMethodMidtrans"
                                    {{ old('payment_method') === 'midtrans' ? 'checked' : '' }}
                                    style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                                <div>
                                    <p style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0;">
                                        Bayar Online via Midtrans
                                    </p>
                                    <p style="font-size: 0.7rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.4;">
                                        Pembayaran digital (QRIS, Transfer Bank, E-Wallet) sebelum pengambilan barang.
                                    </p>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Belanja --}}
            <div class="checkout-sticky">
                <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 1rem; margin-bottom: 1.1rem; border-bottom: 1px solid #f4f4f5;">
                        <h2 style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">Ringkasan Belanja</h2>
                        <span style="font-size: 0.75rem; font-weight: 500; color: #a1a1aa;">{{ $items->sum('quantity') }}
                            barang</span>
                    </div>

                    {{-- Daftar Produk --}}
                    <div
                        style="display: flex; flex-direction: column; gap: 0.9rem; max-height: 16rem; overflow-y: auto; margin-bottom: 1.25rem;">
                        @foreach ($items as $item)
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                                <div style="display: flex; align-items: center; gap: 0.75rem; min-width: 0;">
                                    <div class="summary-thumb">
                                        @if ($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}">
                                        @else
                                            <span style="font-weight: 700; color: #a1a1aa; font-size: 0.875rem;">
                                                {{ strtoupper(substr($item->product->name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="min-width: 0;">
                                        <p
                                            style="font-size: 0.8125rem; font-weight: 700; color: #18181b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $item->product->name }}
                                        </p>
                                        <p style="font-size: 0.7rem; color: #71717a; margin: 0.2rem 0 0;">
                                            {{ $item->quantity }} &times; Rp
                                            {{ number_format($item->product->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <span
                                    style="font-size: 0.8125rem; font-weight: 700; color: #18181b; white-space: nowrap; flex-shrink: 0;">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Rincian Biaya --}}
                    <div
                        style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 1rem; display: flex; flex-direction: column; gap: 0.65rem; font-size: 0.75rem; margin-bottom: 1.35rem;">
                        <div style="display: flex; align-items: center; justify-content: space-between; color: #52525b;">
                            <span>Subtotal Produk</span>
                            <span style="font-weight: 600; color: #18181b; white-space: nowrap;">Rp
                                {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div style="display: flex; align-items: center; justify-content: space-between; color: #52525b;">
                            <span>Ongkos Kirim</span>
                            <span id="shippingCostDisplay"
                                style="font-weight: 600; color: #18181b; white-space: nowrap;">Rp 0</span>
                        </div>
                        <div
                            style="display: flex; align-items: center; justify-content: space-between; font-size: 0.875rem; font-weight: 800; color: #18181b; padding-top: 0.75rem; border-top: 1px solid #e4e4e7;">
                            <span>Total Tagihan</span>
                            <span id="grandTotalDisplay" style="font-size: 1rem; color: #047857; white-space: nowrap;">Rp
                                {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" id="submitOrderBtn"
                        style="width: 100%; padding: 0.9rem 1.5rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.8125rem; font-weight: 700;"
                        class="bg-zinc-900 hover:bg-emerald-600 text-white transition shadow-sm cursor-pointer active:scale-[0.99]">
                        <span id="submitOrderBtnText">Buat Pesanan &amp; Lanjut Bayar</span>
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
        const cityFieldWrapper = document.getElementById('cityFieldWrapper');
        const pickupPresetWrapper = document.getElementById('pickupPresetWrapper');
        const paymentMethodWrapper = document.getElementById('paymentMethodWrapper');
        const payMethodCod = document.getElementById('payMethodCod');
        const payMethodMidtrans = document.getElementById('payMethodMidtrans');
        const codCard = document.getElementById('codCard');
        const midtransCard = document.getElementById('midtransCard');
        const submitOrderBtnText = document.getElementById('submitOrderBtnText');
        const step1Title = document.getElementById('step1Title');
        const step1Subtitle = document.getElementById('step1Subtitle');
        const addressDetailLabel = document.getElementById('addressDetailLabel');
        const addressDetailInput = document.getElementById('addressDetailInput');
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

        function syncPaymentMethodUI(isPickup) {
            if (!isPickup) {
                paymentMethodWrapper.style.display = 'none';
                payMethodMidtrans.checked = true;
            } else {
                paymentMethodWrapper.style.display = 'flex';
            }

            const isCodSelected = isPickup && payMethodCod.checked;

            [{
                    card: codCard,
                    active: isCodSelected
                },
                {
                    card: midtransCard,
                    active: !isCodSelected
                },
            ].forEach(({
                card,
                active
            }) => {
                if (!card) return;
                card.style.borderColor = active ? '#10b981' : '#e4e4e7';
                card.style.backgroundColor = active ? 'rgba(236, 253, 245, 0.45)' : '#ffffff';
            });

            submitOrderBtnText.textContent = isCodSelected ?
                'Buat Pesanan COD (Bayar di Kampus)' :
                'Buat Pesanan & Lanjut Bayar';
        }

        function selectShippingService(serviceName, cost) {
            serviceInput.value = serviceName;
            costInput.value = cost;
            costDisplay.textContent = Number(cost) === 0 ? 'Rp 0 (Gratis)' : formatRupiah(cost);
            grandTotalDisplay.textContent = formatRupiah(subtotal + Number(cost));
            highlightSelectedCard();
        }

        function syncPickupFormMode(isPickup) {
            if (isPickup) {
                cityFieldWrapper.style.display = 'none';
                citySelect.required = false;
                cityNameInput.value = 'Area Kampus / Bina Tauhid';
                pickupPresetWrapper.style.display = 'block';
                step1Title.textContent = 'Titik Temu & Data Penerima';
                step1Subtitle.textContent = 'Pilih area kampus atau tuliskan kesepakatan lokasi & waktu pengambilan.';
                addressDetailLabel.textContent = 'Titik Temu di Kampus & Catatan Waktu / Kesepakatan';
                addressDetailInput.placeholder =
                    'Contoh: Depan Masjid / Lobi Fakultas jam 13.00, atau tulis usulan waktu & lokasi...';
            } else {
                cityFieldWrapper.style.display = 'block';
                citySelect.required = true;
                const selectedOption = citySelect.options[citySelect.selectedIndex];
                if (selectedOption) {
                    cityNameInput.value = selectedOption.dataset.name;
                }
                pickupPresetWrapper.style.display = 'none';
                step1Title.textContent = 'Alamat Penerima';
                step1Subtitle.textContent = 'Pastikan nomor WhatsApp aktif untuk koordinasi pengantaran.';
                addressDetailLabel.textContent = 'Detail Alamat Lengkap (Asrama / Kos / Jalan / Patokan)';
                addressDetailInput.placeholder = 'Contoh: Asrama Putra Bina Tauhid Kamar 12, Jl. Raya Ciawi...';
            }

            syncPaymentMethodUI(isPickup);
        }

        function renderPickupOptions() {
            const services = [{
                service: 'Ambil di Kampus (Gratis)',
                description: 'Ketemu langsung di area kampus sesuai kesepakatan',
                etd: 'Sesuai kesepakatan',
                cost: 0,
            }];

            container.innerHTML = services.map((srv, idx) => `
            <label class="shipping-option-card"
                   style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.9rem 1rem; border-radius: 1rem; border: 1px solid #e4e4e7; cursor: pointer; transition: all 0.15s ease;">
                <div style="display: flex; align-items: flex-start; gap: 0.7rem; min-width: 0;">
                    <input type="radio" name="service_radio" ${idx === 0 ? 'checked' : ''}
                           onchange="selectShippingService('${srv.service}', ${srv.cost})"
                           style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                    <div style="min-width: 0;">
                        <p style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0;">${srv.service}</p>
                        <p style="font-size: 0.7rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.4;">${srv.description} &bull; ${srv.etd}</p>
                    </div>
                </div>
                <span style="font-size: 0.75rem; font-weight: 800; color: #047857; white-space: nowrap; flex-shrink: 0;">Gratis (Rp 0)</span>
            </label>
        `).join('');

            selectShippingService(services[0].service, 0);
        }

        async function fetchShippingCost() {
            const isPickup = courierSelect.value === 'pickup';
            syncPickupFormMode(isPickup);

            if (isPickup) {
                renderPickupOptions();
                return;
            }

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

        document.querySelectorAll('.pickup-chip').forEach((btn) => {
            btn.addEventListener('click', () => {
                const preset = btn.dataset.preset;
                const current = addressDetailInput.value.trim();

                if (!current) {
                    addressDetailInput.value = preset;
                } else if (!current.includes(preset)) {
                    addressDetailInput.value = `${preset} — ${current}`;
                }

                addressDetailInput.focus();
            });
        });

        payMethodCod.addEventListener('change', () => syncPaymentMethodUI(courierSelect.value === 'pickup'));
        payMethodMidtrans.addEventListener('change', () => syncPaymentMethodUI(courierSelect.value === 'pickup'));
        citySelect.addEventListener('change', fetchShippingCost);
        courierSelect.addEventListener('change', fetchShippingCost);
        fetchShippingCost();
    </script>
@endsection
s