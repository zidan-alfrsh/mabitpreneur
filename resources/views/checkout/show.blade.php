@extends('layouts.app')

@section('title', 'Checkout — mabitpreneur')

@section('content')
    <style>
        .checkout-wrapper {
            max-width: 72rem;
            margin: 0 auto;
            min-width: 0;
            padding-bottom: 1.5rem;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.85rem;
            align-items: start;
        }

        @media (min-width: 640px) {
            .checkout-grid {
                gap: 1.35rem;
            }
        }

        @media (min-width: 1024px) {
            .checkout-grid {
                grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
                gap: 1.75rem;
            }

            .checkout-sticky {
                position: sticky;
                top: 5.5rem;
            }
        }

        .checkout-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.15rem;
            padding: 1rem;
            min-width: 0;
            max-width: 100%;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        @media (min-width: 640px) {
            .checkout-card {
                border-radius: 1.5rem;
                padding: 1.65rem;
            }
        }

        .fulfillment-choice-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.55rem;
        }

        @media (min-width: 640px) {
            .fulfillment-choice-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.7rem;
            }
        }

        .fulfillment-choice-card {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.65rem;
            padding: 0.8rem 0.9rem;
            border-radius: 0.9rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .fulfillment-choice-card.is-active {
            border-color: #059669;
            background-color: rgba(236, 253, 245, 0.55);
        }

        .address-summary-card {
            width: 100%;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.85rem 0.95rem;
            border-radius: 1rem;
            border: 1px solid #e4e4e7;
            background-color: #fafafa;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .address-summary-card:hover {
            border-color: #a7f3d0;
            background-color: rgba(236, 253, 245, 0.35);
        }

        .address-picker-modal {
            position: fixed;
            inset: 0;
            z-index: 60;
            background-color: #f4f4f5;
            display: none;
            flex-direction: column;
        }

        .address-picker-modal.is-open {
            display: flex;
        }

        .address-picker-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e4e4e7;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .address-picker-body {
            flex: 1;
            overflow-y: auto;
            padding: 0.85rem 0.85rem 6.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .address-item-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 0.85rem;
            padding: 0.85rem 0.95rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .address-item-card.is-selected {
            border-color: #059669;
        }

        .address-badge-utama {
            display: inline-block;
            margin-top: 0.45rem;
            padding: 0.15rem 0.45rem;
            border: 1px solid #10b981;
            border-radius: 0.25rem;
            color: #059669;
            font-size: 0.6875rem;
            font-weight: 600;
            line-height: 1.2;
        }

        .address-picker-footer {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ffffff;
            border-top: 1px solid #e4e4e7;
            padding: 0.7rem 0.9rem;
            z-index: 65;
        }

        .address-add-btn {
            width: 100%;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            border: 1px solid #059669;
            background-color: #ffffff;
            color: #059669;
            font-size: 0.85rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            cursor: pointer;
        }

        .address-add-btn:hover {
            background-color: #ecfdf5;
        }

        .summary-thumb {
            width: 3rem;
            height: 3rem;
            min-width: 3rem;
            border-radius: 0.7rem;
            background-color: #f4f4f5;
            border: 1px solid #e4e4e7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        @media (min-width: 640px) {
            .summary-thumb {
                width: 3.5rem;
                height: 3.5rem;
                min-width: 3.5rem;
                border-radius: 0.875rem;
            }
        }

        .summary-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .checkout-input {
            width: 100%;
            max-width: 100%;
            box-sizing: border-box;
            padding: 0.6rem 0.8rem;
            border-radius: 0.7rem;
            border: 1px solid #d4d4d8;
            font-size: 0.8rem;
            line-height: 1.35;
            color: #18181b;
            background-color: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        @media (min-width: 640px) {
            .checkout-input {
                padding: 0.7rem 0.95rem;
                border-radius: 0.75rem;
                font-size: 0.875rem;
            }
        }

        .checkout-input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        }

        .pickup-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.62rem;
            border-radius: 9999px;
            border: 1px solid #a7f3d0;
            background-color: #ecfdf5;
            color: #047857;
            font-size: 0.6875rem;
            font-weight: 600;
            line-height: 1.2;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        @media (min-width: 640px) {
            .pickup-chip {
                padding: 0.35rem 0.75rem;
                font-size: 0.72rem;
            }
        }

        .pickup-chip:hover {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
        }

        .pickup-info-box {
            padding: 0.7rem 0.8rem;
            border-radius: 0.8rem;
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-size: 0.6875rem;
            line-height: 1.42;
        }

        @media (min-width: 640px) {
            .pickup-info-box {
                padding: 0.85rem 1rem;
                border-radius: 0.9rem;
                font-size: 0.75rem;
                line-height: 1.5;
            }
        }

        .payment-option-card {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            padding: 0.7rem 0.8rem;
            border-radius: 0.85rem;
            border: 1px solid #e4e4e7;
            background-color: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        @media (min-width: 640px) {
            .payment-option-card {
                gap: 0.7rem;
                padding: 0.85rem 1rem;
                border-radius: 1rem;
            }
        }

        .checkout-mobile-bar {
            position: fixed;
            left: 0.5rem;
            right: 0.5rem;
            bottom: 0.5rem;
            z-index: 40;
            background-color: #ffffff;
            border: 1px solid #dcfce7;
            border-radius: 1rem;
            box-shadow: 0 -4px 18px rgba(0, 0, 0, 0.08);
            padding: 1.15rem 1.05rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        @media (min-width: 1024px) {
            .checkout-mobile-bar {
                display: none;
            }
        }

        .checkout-mobile-totals {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            line-height: 1.25;
            min-width: 0;
        }

        .checkout-mobile-total-row {
            display: inline-flex;
            align-items: baseline;
            gap: 0.3rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: #18181b;
        }

        .checkout-mobile-total-val {
            font-size: 0.95rem;
            font-weight: 800;
            color: #059669;
            white-space: nowrap;
        }

        .checkout-mobile-sub {
            font-size: 0.7rem;
            font-weight: 600;
            color: #047857;
            margin-top: 0.2rem;
            white-space: nowrap;
        }

        .checkout-mobile-submit {
            padding: 0.9rem 1.25rem;
            border-radius: 0.65rem;
            border: none;
            background-color: #059669;
            color: #ffffff;
            font-size: 0.8125rem;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            flex-shrink: 0;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .checkout-mobile-submit:hover {
            background-color: #047857;
        }

        .checkout-mobile-submit:active {
            transform: scale(0.98);
        }

        @media (max-width: 1023px) {
            .checkout-wrapper {
                padding-bottom: 7.5rem !important;
            }

            .checkout-desktop-submit-wrap {
                display: none;
            }
        }
    </style>

    @php
        $authUser = auth()->user();
        $profileName = $authUser?->name ?? '';
        $profilePhone = $authUser?->phone ?? ($authUser?->whatsapp ?? ($authUser?->no_hp ?? ''));
        $profileAddress = $authUser?->address ?? ($authUser?->alamat ?? ($authUser?->full_address ?? ''));

        $defaultRecipientName = old('recipient_name', $profileName);
        $defaultRecipientPhone = old('recipient_phone', $profilePhone);
        $defaultAddressDetail = old('address_detail', $profileAddress);
        $initialFulfillment = old('courier', 'pickup') === 'pickup' ? 'pickup' : 'delivery';
    @endphp

    <div class="checkout-wrapper">
        {{-- Header & Navigasi --}}
        <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 0.65rem; margin-bottom: 0.95rem;"
            class="sm:items-end sm:gap-4 sm:mb-7">
            <div style="min-width: 0;">
                <a href="{{ route('cart.index') }}"
                    style="display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.7rem; font-weight: 600; color: #71717a; text-decoration: none; margin-bottom: 0.35rem;"
                    class="sm:text-xs sm:mb-2.5">
                    <span>&larr;</span>
                    <span>Kembali ke Keranjang</span>
                </a>
                <h1 class="text-xl sm:text-3xl font-extrabold tracking-tight text-zinc-900"
                    style="margin: 0; line-height: 1.2;">
                    Checkout <span style="color: #059669;">Pesanan</span>
                </h1>
                <div style="margin-top: 0.45rem; display: inline-flex; align-items: center; gap: 0.45rem; padding: 0.28rem 0.7rem; border-radius: 9999px; background: #ffffff; border: 1px solid #e4e4e7; font-size: 0.6875rem; color: #52525b; max-width: 100%;"
                    class="sm:text-xs sm:px-3.5 sm:py-1.5">
                    <span
                        style="width: 0.42rem; height: 0.42rem; border-radius: 9999px; background-color: #10b981; flex-shrink: 0;"></span>
                    <span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Toko penjual: <strong style="color: #18181b;">{{ $store->name }}</strong>
                    </span>
                </div>
            </div>

            {{-- Indikator Tahap --}}
            <div style="display: flex; align-items: center; gap: 0.35rem; font-size: 0.6875rem; font-weight: 600; flex-shrink: 0;"
                class="sm:text-xs sm:gap-2">
                <span style="padding: 0.3rem 0.7rem; border-radius: 9999px; background-color: #18181b; color: #ffffff;"
                    class="sm:px-3.5 sm:py-1.5">Pengiriman</span>
                <span style="color: #d4d4d8;">&rarr;</span>
                <span style="padding: 0.3rem 0.7rem; border-radius: 9999px; background-color: #f4f4f5; color: #71717a;"
                    class="sm:px-3.5 sm:py-1.5">Pembayaran</span>
            </div>
        </div>

        @if ($errors->any())
            <div
                style="margin-bottom: 0.85rem; padding: 0.75rem 0.9rem; border-radius: 0.9rem; background-color: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; font-size: 0.72rem;">
                <strong style="display: block; margin-bottom: 0.2rem;">Periksa kembali data checkout:</strong>
                <ul style="margin: 0; padding-left: 1.1rem;">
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

            {{-- Field utama yang dikirim saat submit (diperbarui otomatis dari Profil / Pilih Alamat / Form) --}}
            <input type="hidden" name="recipient_name" id="recipientNameInput" value="{{ $defaultRecipientName }}">
            <input type="hidden" name="recipient_phone" id="recipientPhoneInput" value="{{ $defaultRecipientPhone }}">
            <textarea name="address_detail" id="addressDetailInput" required style="display: none;">{{ $defaultAddressDetail }}</textarea>

            {{-- Kolom Kiri --}}
            <div style="display: flex; flex-direction: column; gap: 0.85rem; min-width: 0;" class="sm:gap-5">
                {{-- Paling Atas: Alamat Pengiriman & Penerima (Dari Profil, Klik untuk buka Pilih Alamat) --}}
                <div class="checkout-card" style="padding: 0.85rem;" class="sm:p-5">
                    <div
                        style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.65rem;">
                        <h2 id="addressSectionTitle"
                            style="font-size: 0.85rem; font-weight: 700; color: #18181b; margin: 0;" class="sm:text-sm">
                            Alamat Pengiriman &amp; Penerima</h2>
                        <span id="addressSectionBadge" style="font-size: 0.6875rem; font-weight: 700; color: #059669;">
                            Alamat Profil
                        </span>
                    </div>

                    <button type="button" id="openAddressPickerBtn" class="address-summary-card">
                        <div style="display: flex; align-items: flex-start; gap: 0.65rem; min-width: 0;">
                            <span style="color: #059669; font-size: 1.05rem; line-height: 1.25; flex-shrink: 0;">
                                &#128205;
                            </span>
                            <div style="min-width: 0;">
                                <div
                                    style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.35rem; line-height: 1.3;">
                                    <span id="cardRecipientName"
                                        style="font-size: 0.85rem; font-weight: 700; color: #18181b;">
                                        {{ $defaultRecipientName ?: 'Penerima' }}
                                    </span>
                                    <span id="cardRecipientPhone"
                                        style="font-size: 0.78rem; font-weight: 500; color: #71717a;">
                                        {{ $defaultRecipientPhone ? "({$defaultRecipientPhone})" : 'Belum ada no. WA' }}
                                    </span>
                                </div>
                                <p id="cardAddressDetail"
                                    style="font-size: 0.76rem; color: #52525b; margin: 0.25rem 0 0; line-height: 1.4; word-break: break-word;">
                                    {{ $defaultAddressDetail ?: 'Ketuk untuk memilih atau mengisi alamat / titik temu...' }}
                                </p>
                            </div>
                        </div>

                        <span
                            style="color: #a1a1aa; font-size: 1.2rem; line-height: 1; flex-shrink: 0; align-self: center;">
                            &rsaquo;
                        </span>
                    </button>
                </div>

                {{-- Cara Terima Pesanan (Ambil di Kampus vs Ekspedisi) --}}
                <div class="checkout-card">
                    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.45rem; padding-bottom: 0.75rem; margin-bottom: 0.85rem; border-bottom: 1px solid #f4f4f5;"
                        class="sm:pb-4 sm:mb-4">
                        <div style="min-width: 0;">
                            <h2 style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0;"
                                class="sm:text-base">Cara Terima Pesanan</h2>
                            <p style="font-size: 0.6875rem; color: #71717a; margin: 0.12rem 0 0;" class="sm:text-xs">
                                Pilih ambil di kampus (gratis ongkir) atau kirim via ekspedisi.</p>
                        </div>
                        <span
                            style="padding: 0.22rem 0.6rem; border-radius: 9999px; background-color: #f4f4f5; color: #3f3f46; font-size: 0.6875rem; font-weight: 600; white-space: nowrap;"
                            class="sm:text-xs sm:px-3 sm:py-1">
                            Berat: {{ number_format($totalWeight, 0, ',', '.') }} gr
                        </span>
                    </div>

                    <div class="fulfillment-choice-grid">
                        <label class="fulfillment-choice-card {{ $initialFulfillment === 'pickup' ? 'is-active' : '' }}"
                            id="choicePickupCard">
                            <div style="display: flex; align-items: flex-start; gap: 0.6rem; min-width: 0;">
                                <input type="radio" name="fulfillment_mode" value="pickup" id="modePickupRadio"
                                    {{ $initialFulfillment === 'pickup' ? 'checked' : '' }}
                                    style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                                <div style="min-width: 0;">
                                    <p style="font-size: 0.78rem; font-weight: 700; color: #18181b; margin: 0;"
                                        class="sm:text-sm">
                                        Ambil di Kampus
                                    </p>
                                    <p style="font-size: 0.6875rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.35;"
                                        class="sm:text-xs">
                                        Ketemuan di area kampus &amp; sepakati waktu.
                                    </p>
                                </div>
                            </div>
                            <span
                                style="font-size: 0.6875rem; font-weight: 800; color: #047857; background-color: #ecfdf5; border: 1px solid #a7f3d0; padding: 0.18rem 0.5rem; border-radius: 9999px; white-space: nowrap; flex-shrink: 0;">
                                Gratis
                            </span>
                        </label>

                        <label class="fulfillment-choice-card {{ $initialFulfillment === 'delivery' ? 'is-active' : '' }}"
                            id="choiceDeliveryCard">
                            <div style="display: flex; align-items: flex-start; gap: 0.6rem; min-width: 0;">
                                <input type="radio" name="fulfillment_mode" value="delivery" id="modeDeliveryRadio"
                                    {{ $initialFulfillment === 'delivery' ? 'checked' : '' }}
                                    style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0;">
                                <div style="min-width: 0;">
                                    <p style="font-size: 0.78rem; font-weight: 700; color: #18181b; margin: 0;"
                                        class="sm:text-sm">
                                        Kirim Ekspedisi
                                    </p>
                                    <p style="font-size: 0.6875rem; color: #71717a; margin: 0.15rem 0 0; line-height: 1.35;"
                                        class="sm:text-xs">
                                        Dikirim ke alamat tujuan via kurir pilihan.
                                    </p>
                                </div>
                            </div>
                            <span
                                style="font-size: 0.6875rem; font-weight: 700; color: #52525b; background-color: #f4f4f5; padding: 0.18rem 0.5rem; border-radius: 9999px; white-space: nowrap; flex-shrink: 0;">
                                Ongkir
                            </span>
                        </label>
                    </div>

                    {{-- Detail Kurir & Layanan (Muncul saat Kirim Ekspedisi dipilih) --}}
                    <div id="deliveryOptionsWrapper"
                        style="display: none; flex-direction: column; gap: 0.75rem; margin-top: 0.85rem; padding-top: 0.85rem; border-top: 1px solid #f4f4f5;">
                        <div style="min-width: 0;">
                            <label class="block text-[0.72rem] sm:text-xs font-semibold text-zinc-700 mb-1">Pilih
                                Kurir</label>
                            <select name="courier" id="courierSelect" required class="checkout-input">
                                <option value="pickup" {{ old('courier', 'pickup') === 'pickup' ? 'selected' : '' }}>Ambil
                                    di Kampus (Gratis)</option>
                                <option value="jne" {{ old('courier') === 'jne' ? 'selected' : '' }}>JNE Express
                                </option>
                                <option value="pos" {{ old('courier') === 'pos' ? 'selected' : '' }}>POS Indonesia
                                </option>
                                <option value="tiki" {{ old('courier') === 'tiki' ? 'selected' : '' }}>TIKI</option>
                            </select>
                        </div>

                        <div id="serviceOptionsContainer" style="display: flex; flex-direction: column; gap: 0.5rem;">
                            <p class="text-xs text-zinc-400">Memuat layanan pengiriman...</p>
                        </div>
                    </div>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="checkout-card" id="paymentStepCard">
                    <div style="padding-bottom: 0.7rem; margin-bottom: 0.75rem; border-bottom: 1px solid #f4f4f5;"
                        class="sm:pb-3.5 sm:mb-4">
                        <h2 style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0;" class="sm:text-base">
                            Metode Pembayaran</h2>
                        <p id="paymentStepSubtitle" style="font-size: 0.6875rem; color: #71717a; margin: 0.12rem 0 0;"
                            class="sm:text-xs">Pilih bayar tunai saat ketemuan (COD) atau bayar online.</p>
                    </div>

                    <div id="paymentMethodWrapper" style="display: flex; flex-direction: column; gap: 0.45rem;">
                        <label class="payment-option-card" id="codCard">
                            <input type="radio" name="payment_method" value="cod" id="payMethodCod"
                                {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                style="margin-top: 0.18rem; accent-color: #059669; flex-shrink: 0;">
                            <div style="min-width: 0;">
                                <p style="font-size: 0.74rem; font-weight: 700; color: #18181b; margin: 0;"
                                    class="sm:text-xs">
                                    COD / Bayar di Tempat saat Ketemuan
                                </p>
                                <p style="font-size: 0.675rem; color: #71717a; margin: 0.12rem 0 0; line-height: 1.35;"
                                    class="sm:text-[0.72rem]">
                                    Bayar langsung ke penjual saat serah-terima di area kampus. Pesanan langsung masuk
                                    antrean proses penjual.
                                </p>
                            </div>
                        </label>

                        <label class="payment-option-card" id="midtransCard">
                            <input type="radio" name="payment_method" value="midtrans" id="payMethodMidtrans"
                                {{ old('payment_method') === 'midtrans' ? 'checked' : '' }}
                                style="margin-top: 0.18rem; accent-color: #059669; flex-shrink: 0;">
                            <div style="min-width: 0;">
                                <p style="font-size: 0.74rem; font-weight: 700; color: #18181b; margin: 0;"
                                    class="sm:text-xs">
                                    Bayar Online via Midtrans
                                </p>
                                <p style="font-size: 0.675rem; color: #71717a; margin: 0.12rem 0 0; line-height: 1.35;"
                                    class="sm:text-[0.72rem]">
                                    Pembayaran digital (QRIS, Transfer Bank, E-Wallet).
                                </p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Ringkasan Belanja --}}
            <div class="checkout-sticky" style="min-width: 0;">
                <div class="checkout-card">
                    <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 0.7rem; margin-bottom: 0.8rem; border-bottom: 1px solid #f4f4f5;"
                        class="sm:pb-4 sm:mb-4">
                        <h2 style="font-size: 0.9rem; font-weight: 700; color: #18181b; margin: 0;" class="sm:text-base">
                            Ringkasan Belanja</h2>
                        <span style="font-size: 0.7rem; font-weight: 500; color: #71717a;"
                            class="sm:text-xs">{{ $items->sum('quantity') }} barang</span>
                    </div>

                    {{-- Daftar Produk --}}
                    <div style="display: flex; flex-direction: column; gap: 0.65rem; max-height: 13.5rem; overflow-y: auto; margin-bottom: 0.85rem;"
                        class="sm:gap-3.5 sm:mb-5">
                        @foreach ($items as $item)
                            <div
                                style="display: flex; align-items: center; justify-content: space-between; gap: 0.55rem; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.55rem; min-width: 0;">
                                    <div class="summary-thumb">
                                        @if ($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}">
                                        @else
                                            <span style="font-weight: 700; color: #a1a1aa; font-size: 0.85rem;">
                                                {{ strtoupper(substr($item->product->name, 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>
                                    <div style="min-width: 0;">
                                        <p style="font-size: 0.75rem; font-weight: 700; color: #18181b; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                                            class="sm:text-[0.8125rem]">
                                            {{ $item->product->name }}
                                        </p>
                                        <p style="font-size: 0.675rem; color: #71717a; margin: 0.12rem 0 0;">
                                            {{ $item->quantity }} &times; Rp
                                            {{ number_format($item->product->price, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <span
                                    style="font-size: 0.75rem; font-weight: 700; color: #18181b; white-space: nowrap; flex-shrink: 0;"
                                    class="sm:text-[0.8125rem]">
                                    Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    {{-- Rincian Biaya --}}
                    <div style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 0.85rem; padding: 0.75rem 0.85rem; display: flex; flex-direction: column; gap: 0.45rem; font-size: 0.7rem; margin-bottom: 0.95rem;"
                        class="sm:p-4 sm:rounded-2xl sm:text-xs sm:mb-5">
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
                        <div style="display: flex; align-items: center; justify-content: space-between; font-size: 0.82rem; font-weight: 800; color: #18181b; padding-top: 0.55rem; border-top: 1px solid #e4e4e7;"
                            class="sm:text-sm">
                            <span>Total Tagihan</span>
                            <span id="grandTotalDisplay" style="font-size: 0.92rem; color: #059669; white-space: nowrap;"
                                class="sm:text-base">Rp
                                {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="checkout-desktop-submit-wrap">
                        <button type="submit" id="submitOrderBtn"
                            style="width: 100%; padding: 0.75rem 1.15rem; border-radius: 9999px; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; font-size: 0.75rem; font-weight: 700;"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-xs cursor-pointer active:scale-[0.99] sm:py-3.5 sm:px-6 sm:text-[0.8125rem]">
                            <span id="submitOrderBtnText">Buat Pesanan &amp; Lanjut Bayar</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Sticky Bottom Bar khusus Mobile (< 1024px) --}}
            <div class="checkout-mobile-bar">
                <div class="checkout-mobile-totals">
                    <div class="checkout-mobile-total-row">
                        <span>Total</span>
                        <span id="mobileGrandTotalDisplay" class="checkout-mobile-total-val">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                    <span id="mobileShippingNoteDisplay" class="checkout-mobile-sub">
                        Gratis Ongkir Kampus
                    </span>
                </div>

                <button type="submit" id="mobileSubmitOrderBtn" class="checkout-mobile-submit">
                    Buat Pesanan
                </button>
            </div>
        </form>
    </div>

    {{-- Halaman / Modal "Pilih Alamat" (Muncul saat kartu alamat diklik) --}}
    <div id="addressPickerModal" class="address-picker-modal" role="dialog" aria-modal="true"
        aria-labelledby="pickerTitle">
        <div class="address-picker-header">
            <div style="display: flex; align-items: center; gap: 0.7rem;">
                <button type="button" id="closeAddressPickerBtn"
                    style="background: none; border: none; font-size: 1.35rem; color: #059669; cursor: pointer; padding: 0 0.25rem; line-height: 1;">
                    &larr;
                </button>
                <h2 id="pickerTitle" style="font-size: 1rem; font-weight: 700; color: #18181b; margin: 0;">
                    Pilih Alamat
                </h2>
            </div>
            <button type="button" id="toggleEditCurrentBtn"
                style="background: none; border: none; font-size: 0.85rem; font-weight: 600; color: #059669; cursor: pointer;">
                Ubah
            </button>
        </div>

        <div class="address-picker-body">
            <div style="font-size: 0.75rem; font-weight: 600; color: #71717a; padding: 0 0.15rem;">
                Alamat / Titik Temu
            </div>

            <div id="savedAddressList" style="display: flex; flex-direction: column; gap: 0.65rem;"></div>

            {{-- Form Tambah / Ubah Alamat & Titik Temu --}}
            <div id="addressFormBox"
                style="display: none; background-color: #ffffff; border: 1px solid #e4e4e7; border-radius: 0.9rem; padding: 0.95rem; flex-direction: column; gap: 0.7rem;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <span id="addressFormTitle" style="font-size: 0.82rem; font-weight: 700; color: #18181b;">
                        Tambah Alamat Baru
                    </span>
                    <button type="button" id="cancelAddressFormBtn"
                        style="background: none; border: none; font-size: 0.75rem; color: #71717a; cursor: pointer;">
                        Tutup
                    </button>
                </div>

                <div>
                    <label class="block text-[0.72rem] font-semibold text-zinc-700 mb-1">Nama Penerima</label>
                    <input type="text" id="modalRecipientName" class="checkout-input" placeholder="Nama lengkap">
                </div>

                <div>
                    <label class="block text-[0.72rem] font-semibold text-zinc-700 mb-1">No. WhatsApp / Telepon</label>
                    <input type="text" id="modalRecipientPhone" class="checkout-input" placeholder="0812xxxxxxxx">
                </div>

                <div id="cityFieldWrapper">
                    <label class="block text-[0.72rem] font-semibold text-zinc-700 mb-1">Kota / Kabupaten Tujuan</label>
                    <select id="citySelect" class="checkout-input">
                        @foreach ($cities as $city)
                            <option value="{{ $city['id'] }}" data-name="{{ $city['name'] }}">
                                {{ $city['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="pickupPresetWrapper">
                    <div class="pickup-info-box" style="margin-bottom: 0.55rem;">
                        <strong>Ambil di Kampus (Tanpa Ongkir / Rp 0):</strong> Pilih area kampus atau tulis lokasi &amp;
                        waktu kesepakatan.
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem;">
                        <button type="button" class="pickup-chip" data-preset="Asrama Putra Bina Tauhid">Asrama Putra
                            Bina Tauhid</button>
                        <button type="button" class="pickup-chip" data-preset="Asrama Putri Bina Tauhid">Asrama Putri
                            Bina Tauhid</button>
                        <button type="button" class="pickup-chip" data-preset="Area Fakultas / Ruang Kuliah">Fakultas /
                            Ruang Kuliah</button>
                        <button type="button" class="pickup-chip" data-preset="Masjid Kampus">Masjid Kampus</button>
                        <button type="button" class="pickup-chip" data-preset="Kantin / Gazebo Kampus">Kantin /
                            Gazebo</button>
                        <button type="button" class="pickup-chip" data-preset="Deal lokasi & jam via WhatsApp">Deal via
                            WhatsApp</button>
                    </div>
                </div>

                <div>
                    <label id="addressDetailLabel" class="block text-[0.72rem] font-semibold text-zinc-700 mb-1">
                        Titik Temu / Detail Alamat
                    </label>
                    <textarea id="modalAddressDetail" rows="2" class="checkout-input"
                        placeholder="Contoh: Depan Masjid / Lobi Fakultas jam 13.00 atau alamat lengkap..."></textarea>
                </div>

                <button type="button" id="saveAddressFormBtn" class="checkout-mobile-submit" style="width: 100%;">
                    Simpan &amp; Gunakan Alamat
                </button>
            </div>
        </div>

        <div class="address-picker-footer">
            <button type="button" id="openNewAddressFormBtn" class="address-add-btn">
                <span>+</span>
                <span>Tambah Alamat Baru</span>
            </button>
        </div>
    </div>

    <script>
        const subtotal = {{ (int) $subtotal }};
        const totalWeight = {{ (int) $totalWeight }};
        const storeId = {{ (int) $store->id }};
        const hasValidationErrors = {{ $errors->any() ? 'true' : 'false' }};
        const userIdKey = {{ (int) ($authUser?->id ?? 0) }};
        const STORAGE_KEY = `mabitpreneur_checkout_addresses_user_${userIdKey}_v1`;

        const profileAddressData = {
            name: @json($profileName ?: 'Penerima'),
            phone: @json($profilePhone),
            address: @json($profileAddress),
            isPrimary: true,
        };

        const modePickupRadio = document.getElementById('modePickupRadio');
        const modeDeliveryRadio = document.getElementById('modeDeliveryRadio');
        const choicePickupCard = document.getElementById('choicePickupCard');
        const choiceDeliveryCard = document.getElementById('choiceDeliveryCard');
        const deliveryOptionsWrapper = document.getElementById('deliveryOptionsWrapper');
        const addressSectionTitle = document.getElementById('addressSectionTitle');
        const addressSectionBadge = document.getElementById('addressSectionBadge');
        const paymentStepSubtitle = document.getElementById('paymentStepSubtitle');

        const citySelect = document.getElementById('citySelect');
        const cityFieldWrapper = document.getElementById('cityFieldWrapper');
        const pickupPresetWrapper = document.getElementById('pickupPresetWrapper');
        const paymentMethodWrapper = document.getElementById('paymentMethodWrapper');
        const payMethodCod = document.getElementById('payMethodCod');
        const payMethodMidtrans = document.getElementById('payMethodMidtrans');
        const codCard = document.getElementById('codCard');
        const midtransCard = document.getElementById('midtransCard');
        const submitOrderBtnText = document.getElementById('submitOrderBtnText');
        const mobileGrandTotalDisplay = document.getElementById('mobileGrandTotalDisplay');
        const mobileShippingNoteDisplay = document.getElementById('mobileShippingNoteDisplay');
        const mobileSubmitOrderBtn = document.getElementById('mobileSubmitOrderBtn');
        const addressDetailLabel = document.getElementById('addressDetailLabel');
        const addressDetailInput = document.getElementById('addressDetailInput');
        const recipientNameInput = document.getElementById('recipientNameInput');
        const recipientPhoneInput = document.getElementById('recipientPhoneInput');
        const cardRecipientName = document.getElementById('cardRecipientName');
        const cardRecipientPhone = document.getElementById('cardRecipientPhone');
        const cardAddressDetail = document.getElementById('cardAddressDetail');
        const addressPickerModal = document.getElementById('addressPickerModal');
        const openAddressPickerBtn = document.getElementById('openAddressPickerBtn');
        const closeAddressPickerBtn = document.getElementById('closeAddressPickerBtn');
        const savedAddressList = document.getElementById('savedAddressList');
        const addressFormBox = document.getElementById('addressFormBox');
        const addressFormTitle = document.getElementById('addressFormTitle');
        const modalRecipientName = document.getElementById('modalRecipientName');
        const modalRecipientPhone = document.getElementById('modalRecipientPhone');
        const modalAddressDetail = document.getElementById('modalAddressDetail');
        const openNewAddressFormBtn = document.getElementById('openNewAddressFormBtn');
        const toggleEditCurrentBtn = document.getElementById('toggleEditCurrentBtn');
        const cancelAddressFormBtn = document.getElementById('cancelAddressFormBtn');
        const saveAddressFormBtn = document.getElementById('saveAddressFormBtn');
        const courierSelect = document.getElementById('courierSelect');
        const container = document.getElementById('serviceOptionsContainer');
        const cityNameInput = document.getElementById('destinationCityName');
        const serviceInput = document.getElementById('shippingServiceInput');
        const costInput = document.getElementById('shippingCostInput');
        const costDisplay = document.getElementById('shippingCostDisplay');
        const grandTotalDisplay = document.getElementById('grandTotalDisplay');

        let editingIndex = null;

        function loadAddresses() {
            const primaryFromProfile = {
                name: profileAddressData.name || 'Penerima',
                phone: profileAddressData.phone || '',
                address: profileAddressData.address || '',
                isPrimary: true,
            };

            try {
                const raw = localStorage.getItem(STORAGE_KEY);
                if (raw) {
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        // Sinkronkan item Utama dengan data profil bila belum diubah manual
                        if (parsed[0] && parsed[0].isPrimary) {
                            parsed[0].name = parsed[0].name || primaryFromProfile.name;
                            parsed[0].phone = parsed[0].phone || primaryFromProfile.phone;
                            if (!parsed[0].address && primaryFromProfile.address) {
                                parsed[0].address = primaryFromProfile.address;
                            }
                        }
                        return parsed;
                    }
                }
            } catch (e) {}

            return [primaryFromProfile];
        }

        let addresses = loadAddresses();
        let selectedAddressIndex = 0;

        function saveAddresses() {
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(addresses));
            } catch (e) {}
        }

        function applySelectedAddressToForm() {
            const addr = addresses[selectedAddressIndex] || addresses[0];
            if (!addr) return;

            recipientNameInput.value = addr.name;
            recipientPhoneInput.value = addr.phone;
            addressDetailInput.value = addr.address;

            cardRecipientName.textContent = addr.name || 'Penerima';
            cardRecipientPhone.textContent = addr.phone ? `(${addr.phone})` : 'Belum ada no. WA';
            cardAddressDetail.textContent = addr.address || 'Ketuk untuk memilih atau mengisi alamat / titik temu...';
        }

        function renderSavedAddresses() {
            savedAddressList.innerHTML = addresses.map((addr, idx) => {
                const isChecked = idx === selectedAddressIndex;
                const displayAddress = addr.address || 'Belum ada alamat di profil — klik Ubah untuk mengisi';
                return `
                <div class="address-item-card ${isChecked ? 'is-selected' : ''}">
                    <input type="radio" name="saved_address_radio" ${isChecked ? 'checked' : ''}
                           onchange="selectSavedAddress(${idx})"
                           style="margin-top: 0.2rem; accent-color: #059669; flex-shrink: 0; cursor: pointer;">
                    <div style="min-width: 0; flex: 1;" onclick="selectSavedAddress(${idx})">
                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.35rem; font-size: 0.85rem; font-weight: 700; color: #18181b;">
                            <span>${escapeHtml(addr.name)}</span>
                            <span style="color: #d4d4d8; font-weight: 400;">|</span>
                            <span style="font-size: 0.78rem; font-weight: 500; color: #71717a;">${escapeHtml(addr.phone || '-')}</span>
                        </div>
                        <p style="font-size: 0.78rem; color: #52525b; margin: 0.25rem 0 0; line-height: 1.4; word-break: break-word;">
                            ${escapeHtml(displayAddress)}
                        </p>
                        ${addr.isPrimary ? '<span class="address-badge-utama">Utama</span>' : ''}
                    </div>
                </div>
            `;
            }).join('');
        }

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        window.selectSavedAddress = function(idx) {
            selectedAddressIndex = idx;
            applySelectedAddressToForm();
            renderSavedAddresses();
            addressPickerModal.classList.remove('is-open');
        };

        function openAddressForm(mode, idx = null) {
            editingIndex = mode === 'edit' ? idx : null;
            addressFormTitle.textContent = mode === 'edit' ? 'Ubah Alamat Terpilih' : 'Tambah Alamat Baru';

            if (mode === 'edit' && addresses[idx]) {
                modalRecipientName.value = addresses[idx].name;
                modalRecipientPhone.value = addresses[idx].phone;
                modalAddressDetail.value = addresses[idx].address;
            } else {
                modalRecipientName.value = profileAddressData.name || '';
                modalRecipientPhone.value = profileAddressData.phone || '';
                modalAddressDetail.value = '';
            }

            addressFormBox.style.display = 'flex';
            modalAddressDetail.focus();
        }

        openAddressPickerBtn.addEventListener('click', () => {
            renderSavedAddresses();
            addressFormBox.style.display = 'none';
            addressPickerModal.classList.add('is-open');
        });

        closeAddressPickerBtn.addEventListener('click', () => {
            addressPickerModal.classList.remove('is-open');
        });

        toggleEditCurrentBtn.addEventListener('click', () => {
            openAddressForm('edit', selectedAddressIndex);
        });

        openNewAddressFormBtn.addEventListener('click', () => {
            openAddressForm('new');
        });

        cancelAddressFormBtn.addEventListener('click', () => {
            addressFormBox.style.display = 'none';
        });

        saveAddressFormBtn.addEventListener('click', () => {
            const nameVal = modalRecipientName.value.trim() || 'Penerima';
            const phoneVal = modalRecipientPhone.value.trim();
            const addressVal = modalAddressDetail.value.trim();

            if (!addressVal) {
                modalAddressDetail.focus();
                return;
            }

            if (editingIndex !== null && addresses[editingIndex]) {
                addresses[editingIndex] = {
                    ...addresses[editingIndex],
                    name: nameVal,
                    phone: phoneVal,
                    address: addressVal,
                };
                selectedAddressIndex = editingIndex;
            } else {
                addresses.push({
                    name: nameVal,
                    phone: phoneVal,
                    address: addressVal,
                    isPrimary: addresses.length === 0,
                });
                selectedAddressIndex = addresses.length - 1;
            }

            saveAddresses();
            applySelectedAddressToForm();
            renderSavedAddresses();
            addressFormBox.style.display = 'none';
            addressPickerModal.classList.remove('is-open');
        });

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
                codCard.style.display = 'none';
                payMethodMidtrans.checked = true;
                paymentStepSubtitle.textContent = 'Pembayaran online untuk pengiriman ekspedisi.';
            } else {
                codCard.style.display = 'flex';
                paymentStepSubtitle.textContent = 'Pilih bayar tunai saat ketemuan (COD) atau bayar online.';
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

            if (mobileSubmitOrderBtn) {
                mobileSubmitOrderBtn.textContent = isCodSelected ? 'Buat Pesanan COD' : 'Buat Pesanan';
            }
        }

        function selectShippingService(serviceName, cost) {
            const numericCost = Number(cost) || 0;
            const totalVal = subtotal + numericCost;

            serviceInput.value = serviceName;
            costInput.value = numericCost;
            costDisplay.textContent = numericCost === 0 ? 'Rp 0 (Gratis)' : formatRupiah(numericCost);
            grandTotalDisplay.textContent = formatRupiah(totalVal);

            if (mobileGrandTotalDisplay) {
                mobileGrandTotalDisplay.textContent = formatRupiah(totalVal);
            }
            if (mobileShippingNoteDisplay) {
                mobileShippingNoteDisplay.textContent = numericCost === 0 ?
                    'Gratis Ongkir Kampus' :
                    'Termasuk Ongkir ' + formatRupiah(numericCost);
            }

            highlightSelectedCard();
        }

        function syncFulfillmentUI(isPickup) {
            choicePickupCard.classList.toggle('is-active', isPickup);
            choiceDeliveryCard.classList.toggle('is-active', !isPickup);

            if (isPickup) {
                deliveryOptionsWrapper.style.display = 'none';
                courierSelect.value = 'pickup';
                cityFieldWrapper.style.display = 'none';
                citySelect.required = false;
                cityNameInput.value = 'Area Kampus / Bina Tauhid';
                pickupPresetWrapper.style.display = 'block';
                addressSectionTitle.textContent = 'Alamat Pengiriman & Penerima';
                addressSectionBadge.textContent = 'Ambil di Kampus';
                addressDetailLabel.textContent = 'Titik Temu di Kampus & Catatan Waktu / Kesepakatan';
                modalAddressDetail.placeholder =
                    'Contoh: Depan Masjid / Lobi Fakultas jam 13.00, atau tulis usulan waktu & lokasi...';
            } else {
                deliveryOptionsWrapper.style.display = 'flex';
                if (courierSelect.value === 'pickup') {
                    courierSelect.value = 'jne';
                }
                cityFieldWrapper.style.display = 'block';
                citySelect.required = true;
                const selectedOption = citySelect.options[citySelect.selectedIndex];
                if (selectedOption) {
                    cityNameInput.value = selectedOption.dataset.name;
                }
                pickupPresetWrapper.style.display = 'none';
                addressSectionTitle.textContent = 'Alamat Pengiriman & Penerima';
                addressSectionBadge.textContent = 'Ekspedisi';
                addressDetailLabel.textContent = 'Detail Alamat Lengkap (Asrama / Kos / Jalan / Patokan)';
                modalAddressDetail.placeholder = 'Contoh: Asrama Putra Bina Tauhid Kamar 12, Jl. Raya Ciawi...';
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
                   style="display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; padding: 0.7rem 0.8rem; border-radius: 0.85rem; border: 1px solid #e4e4e7; cursor: pointer; transition: all 0.15s ease;">
                <div style="display: flex; align-items: flex-start; gap: 0.55rem; min-width: 0;">
                    <input type="radio" name="service_radio" ${idx === 0 ? 'checked' : ''}
                           onchange="selectShippingService('${srv.service}', ${srv.cost})"
                           style="margin-top: 0.18rem; accent-color: #059669; flex-shrink: 0;">
                    <div style="min-width: 0;">
                        <p style="font-size: 0.74rem; font-weight: 700; color: #18181b; margin: 0;">${srv.service}</p>
                        <p style="font-size: 0.675rem; color: #71717a; margin: 0.12rem 0 0; line-height: 1.35;">${srv.description} &bull; ${srv.etd}</p>
                    </div>
                </div>
                <span style="font-size: 0.72rem; font-weight: 800; color: #047857; white-space: nowrap; flex-shrink: 0;">Gratis (Rp 0)</span>
            </label>
        `).join('');

            selectShippingService(services[0].service, 0);
        }

        async function fetchShippingCost() {
            const isPickup = modePickupRadio.checked;
            syncFulfillmentUI(isPickup);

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
                       style="display: flex; align-items: center; justify-content: space-between; gap: 0.6rem; padding: 0.7rem 0.8rem; border-radius: 0.85rem; border: 1px solid #e4e4e7; cursor: pointer; transition: all 0.15s ease;">
                    <div style="display: flex; align-items: flex-start; gap: 0.55rem; min-width: 0;">
                        <input type="radio" name="service_radio" ${idx === 0 ? 'checked' : ''}
                               onchange="selectShippingService('${srv.service}', ${srv.cost})"
                               style="margin-top: 0.18rem; accent-color: #059669; flex-shrink: 0;">
                        <div style="min-width: 0;">
                            <p style="font-size: 0.74rem; font-weight: 700; color: #18181b; margin: 0;">${srv.service}</p>
                            <p style="font-size: 0.675rem; color: #71717a; margin: 0.12rem 0 0; line-height: 1.35;">${srv.description} &bull; Estimasi ${srv.etd}</p>
                        </div>
                    </div>
                    <span style="font-size: 0.72rem; font-weight: 800; color: #047857; white-space: nowrap; flex-shrink: 0;">${formatRupiah(srv.cost)}</span>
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
                const current = modalAddressDetail.value.trim();

                if (!current) {
                    modalAddressDetail.value = preset;
                } else if (!current.includes(preset)) {
                    modalAddressDetail.value = `${preset} — ${current}`;
                }

                modalAddressDetail.focus();
            });
        });

        applySelectedAddressToForm();
        if (hasValidationErrors) {
            renderSavedAddresses();
            addressPickerModal.classList.add('is-open');
            openAddressForm('edit', selectedAddressIndex);
        }

        modePickupRadio.addEventListener('change', fetchShippingCost);
        modeDeliveryRadio.addEventListener('change', fetchShippingCost);
        payMethodCod.addEventListener('change', () => syncPaymentMethodUI(modePickupRadio.checked));
        payMethodMidtrans.addEventListener('change', () => syncPaymentMethodUI(modePickupRadio.checked));
        citySelect.addEventListener('change', fetchShippingCost);
        courierSelect.addEventListener('change', fetchShippingCost);
        fetchShippingCost();
    </script>
@endsection
