@extends('layouts.app')

@section('title', $product->name . ' — mabitpreneur')

@section('content')
    <style>
        .pdp-container {
            max-width: 72rem;
            margin: 0 auto;
        }

        .pdp-main-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: start;
        }

        @media (min-width: 1024px) {
            .pdp-main-grid {
                grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
                gap: 2.5rem;
            }
        }

        .pdp-image-frame {
            width: 100%;
            aspect-ratio: 4 / 3;
            background: linear-gradient(135deg, #f4f4f5 0%, #ecfdf5 100%);
            border: 1px solid #e4e4e7;
            border-radius: 1.75rem;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pdp-image-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            border: 1px solid #d4d4d8;
            border-radius: 9999px;
            background-color: #ffffff;
            overflow: hidden;
            height: 2.75rem;
        }

        .qty-stepper button {
            width: 2.5rem;
            height: 100%;
            border: none;
            background: transparent;
            font-size: 1rem;
            font-weight: 700;
            color: #18181b;
            cursor: pointer;
        }

        .qty-stepper button:hover {
            background-color: #f4f4f5;
        }

        .qty-stepper input {
            width: 2.75rem;
            text-align: center;
            border: none;
            font-size: 0.875rem;
            font-weight: 700;
            color: #18181b;
            outline: none;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(1, minmax(0, 1fr));
            gap: 1.25rem;
        }

        @media (min-width: 640px) {
            .related-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .related-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
    </style>

    <div class="pdp-container">
        {{-- Breadcrumb --}}
        <nav
            style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.45rem; font-size: 0.75rem; color: #71717a; margin-bottom: 1.5rem;">
            <a href="{{ route('home') }}" style="color: #52525b; text-decoration: none; font-weight: 600;">Katalog</a>
            <span>/</span>
            <a href="{{ route('stores.show', $product->store->slug) }}"
                style="color: #52525b; text-decoration: none; font-weight: 600;">
                {{ $product->store->name }}
            </a>
            <span>/</span>
            <span style="color: #18181b; font-weight: 700;">{{ $product->name }}</span>
        </nav>

        {{-- Kartu Utama Detail Produk --}}
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem;">
            <div class="pdp-main-grid">
                {{-- Kolom Kiri: Galeri Foto & Spesifikasi Singkat --}}
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div class="pdp-image-frame">
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                            <div style="text-align: center; padding: 2rem;">
                                <div
                                    style="width: 4rem; height: 4rem; margin: 0 auto 0.75rem; border-radius: 1.25rem; background: #ffffff; border: 1px solid #e4e4e7; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800; color: #059669;">
                                    {{ strtoupper(substr($product->name, 0, 1)) }}
                                </div>
                                <span style="font-size: 0.75rem; color: #71717a;">Foto produk belum tersedia</span>
                            </div>
                        @endif

                        <span
                            style="position: absolute; top: 1rem; left: 1rem; padding: 0.35rem 0.85rem; border-radius: 9999px; background: rgba(255,255,255,0.92); border: 1px solid #e4e4e7; font-size: 0.72rem; font-weight: 700; color: #18181b;">
                            {{ $product->category->name }}
                        </span>
                    </div>

                    {{-- Strip Spesifikasi Produk --}}
                    <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0.65rem;">
                        <div
                            style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 0.75rem 0.85rem;">
                            <span style="display: block; font-size: 0.68rem; color: #71717a;">Berat Satuan</span>
                            <strong
                                style="font-size: 0.8125rem; color: #18181b;">{{ number_format($product->weight ?? 0, 0, ',', '.') }}
                                gr</strong>
                        </div>
                        <div
                            style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 0.75rem 0.85rem;">
                            <span style="display: block; font-size: 0.68rem; color: #71717a;">Stok Tersedia</span>
                            <strong style="font-size: 0.8125rem; color: {{ $product->stock > 0 ? '#059669' : '#dc2626' }};">
                                {{ $product->stock > 0 ? $product->stock . ' item' : 'Habis' }}
                            </strong>
                        </div>
                        <div
                            style="background-color: #fafafa; border: 1px solid #f4f4f5; border-radius: 1rem; padding: 0.75rem 0.85rem;">
                            <span style="display: block; font-size: 0.68rem; color: #71717a;">Pengiriman</span>
                            <strong style="font-size: 0.8125rem; color: #18181b;">Kurir / Pickup</strong>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Info Produk, Aksi Keranjang & Profil Toko --}}
                <div style="display: flex; flex-direction: column; gap: 1.35rem;">
                    <div>
                        <h1
                            style="font-size: 1.65rem; font-weight: 800; color: #18181b; margin: 0; line-height: 1.25; letter-spacing: -0.015em;">
                            {{ $product->name }}
                        </h1>
                        @php
                            $avgRating = round((float) ($product->reviews_avg_rating ?? 0), 1);
                            $totalReviews = (int) ($product->reviews_count ?? 0);
                        @endphp
                        <div
                            style="display: flex; align-items: center; gap: 0.5rem; margin-top: 0.45rem; font-size: 0.8125rem;">
                            <span style="color: #f59e0b; font-size: 1rem; line-height: 1;">&#9733;</span>
                            @if ($totalReviews > 0)
                                <strong style="color: #18181b;">{{ number_format($avgRating, 1) }}</strong>
                                <span style="color: #71717a;">({{ $totalReviews }} ulasan pembeli)</span>
                            @else
                                <span style="color: #71717a;">Belum ada ulasan</span>
                            @endif
                        </div>
                        <p style="font-size: 1.65rem; font-weight: 800; color: #059669; margin: 0.6rem 0 0;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                    </div>

                    {{-- Form Tambah ke Keranjang --}}
                    <div
                        style="padding: 1.15rem; border-radius: 1.25rem; background-color: #fafafa; border: 1px solid #e4e4e7;">
                        @auth
                            @if (auth()->user()->isCustomer())
                                @if ($product->stock > 0)
                                    <form action="{{ route('cart.store', $product) }}" method="POST" id="pdpCartForm"
                                        style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.85rem;">
                                        @csrf
                                        <div>
                                            <span
                                                style="display: block; font-size: 0.68rem; font-weight: 600; color: #71717a; margin-bottom: 0.3rem;">Jumlah</span>
                                            <div class="qty-stepper">
                                                <button type="button" id="qtyMinusBtn">&minus;</button>
                                                <input type="number" name="quantity" id="qtyInput" value="1"
                                                    min="1" max="{{ $product->stock }}" readonly>
                                                <button type="button" id="qtyPlusBtn">+</button>
                                            </div>
                                        </div>

                                        <div style="flex: 1; min-width: 12rem; padding-top: 1.1rem;">
                                            <button type="submit" id="pdpAddBtn"
                                                style="width: 100%; height: 2.75rem; border-radius: 9999px; border: none; font-size: 0.8125rem; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; gap: 0.45rem;"
                                                class="bg-emerald-600 hover:bg-emerald-500 text-white transition shadow-xs cursor-pointer">
                                                <span>+ Tambah ke Keranjang</span>
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div
                                        style="text-align: center; padding: 0.5rem; font-size: 0.8125rem; font-weight: 700; color: #71717a;">
                                        Maaf, stok produk ini sedang habis.
                                    </div>
                                @endif
                            @else
                                <p style="font-size: 0.78rem; color: #52525b; margin: 0;">
                                    Anda sedang masuk sebagai <strong>{{ auth()->user()->role }}</strong>. Gunakan akun
                                    <strong>Customer</strong> untuk melakukan pembelian.
                                </p>
                            @endif
                        @else
                            <div
                                style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem;">
                                <span style="font-size: 0.78rem; color: #52525b;">Masuk sebagai pembeli untuk menambahkan ke
                                    keranjang.</span>
                                <a href="{{ route('login') }}"
                                    style="padding: 0.65rem 1.35rem; border-radius: 9999px; text-decoration: none; font-size: 0.78rem; font-weight: 700;"
                                    class="bg-zinc-900 hover:bg-emerald-600 text-white transition">
                                    Masuk Sekarang &rarr;
                                </a>
                            </div>
                        @endauth
                    </div>

                    {{-- Kartu Profil Toko Penjual --}}
                    <div
                        style="padding: 1.1rem 1.25rem; border-radius: 1.25rem; border: 1px solid #e4e4e7; background-color: #ffffff; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem;">
                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            style="display: flex; align-items: center; gap: 0.85rem; text-decoration: none; min-width: 0;">
                            <div
                                style="width: 2.85rem; height: 2.85rem; border-radius: 0.9rem; background: linear-gradient(135deg, #18181b, #064e3b); color: #ffffff; font-weight: 800; font-size: 1rem; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                @if ($product->store->logo)
                                    <img src="{{ asset('storage/' . $product->store->logo) }}"
                                        alt="{{ $product->store->name }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span>{{ strtoupper(substr($product->store->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div style="min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.4rem;">
                                    <span
                                        style="font-size: 0.9rem; font-weight: 800; color: #18181b;">{{ $product->store->name }}</span>
                                    <span
                                        style="padding: 0.12rem 0.5rem; border-radius: 9999px; background-color: #ecfdf5; color: #047857; font-size: 0.65rem; font-weight: 700;">
                                        Terverifikasi
                                    </span>
                                </div>
                                <p style="font-size: 0.72rem; color: #71717a; margin: 0.2rem 0 0;">
                                    {{ $product->store->products_count }} produk aktif &bull; Dikelola
                                    {{ $product->store->user->name }}
                                </p>
                            </div>
                        </a>

                        <a href="{{ route('stores.show', $product->store->slug) }}"
                            style="padding: 0.5rem 1rem; border-radius: 9999px; border: 1px solid #e4e4e7; background-color: #fafafa; color: #18181b; font-size: 0.75rem; font-weight: 700; text-decoration: none;"
                            class="hover:border-emerald-500 hover:text-emerald-700 transition">
                            Kunjungi Toko &rarr;
                        </a>
                    </div>

                    {{-- Deskripsi Lengkap Produk --}}
                    <div style="border-top: 1px solid #f4f4f5; padding-top: 1.25rem;">
                        <h2
                            style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #71717a; margin: 0 0 0.65rem;">
                            Deskripsi Produk
                        </h2>
                        <div style="font-size: 0.875rem; color: #3f3f46; line-height: 1.7;">
                            {!! nl2br(e($product->description ?: 'Penjual belum menambahkan deskripsi rinci untuk produk ini.')) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian Ulasan Pembeli --}}
        <div class="bg-white rounded-3xl border border-zinc-200/80 shadow-xs" style="padding: 1.75rem; margin-top: 2rem;">
            <div
                style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: 1.25rem; margin-bottom: 1.35rem; border-bottom: 1px solid #f4f4f5;">
                <div>
                    <h2 style="font-size: 1.1rem; font-weight: 800; color: #18181b; margin: 0;">Ulasan Pembeli</h2>
                    <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                        Penilaian asli dari mahasiswa yang telah menyelesaikan transaksi.
                    </p>
                </div>

                @if ($totalReviews > 0)
                    <div
                        style="display: inline-flex; align-items: center; gap: 0.65rem; padding: 0.55rem 1rem; border-radius: 1rem; background-color: #fffbeb; border: 1px solid #fde68a;">
                        <span
                            style="font-size: 1.35rem; font-weight: 800; color: #18181b;">{{ number_format($avgRating, 1) }}</span>
                        <div>
                            <div style="color: #f59e0b; font-size: 0.85rem; line-height: 1;">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= round($avgRating) ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                            <span style="font-size: 0.68rem; color: #78350f; font-weight: 600;">Dari {{ $totalReviews }}
                                ulasan</span>
                        </div>
                    </div>
                @endif
            </div>

            @if ($product->reviews->isEmpty())
                <div style="padding: 2rem 1rem; text-align: center; font-size: 0.8125rem; color: #71717a;">
                    Belum ada ulasan untuk produk ini. Jadilah pembeli pertama yang memberikan penilaian!
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach ($product->reviews as $review)
                        <div
                            style="padding: 1.15rem 1.25rem; border-radius: 1.25rem; background-color: #fafafa; border: 1px solid #f4f4f5;">
                            <div
                                style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 0.45rem;">
                                <div style="display: flex; align-items: center; gap: 0.55rem;">
                                    <div
                                        style="width: 2rem; height: 2rem; border-radius: 9999px; background-color: #18181b; color: #ffffff; font-size: 0.75rem; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                                        {{ strtoupper(substr($review->user->name ?? 'P', 0, 1)) }}
                                    </div>
                                    <div>
                                        <strong
                                            style="font-size: 0.8125rem; color: #18181b;">{{ $review->user->name ?? 'Pembeli' }}</strong>
                                        <div style="color: #f59e0b; font-size: 0.8rem; line-height: 1.1;">
                                            @for ($s = 1; $s <= 5; $s++)
                                                <span>{{ $s <= $review->rating ? '★' : '☆' }}</span>
                                            @endfor
                                        </div>
                                    </div>
                                </div>
                                <span
                                    style="font-size: 0.7rem; color: #a1a1aa;">{{ $review->created_at->diffForHumans() }}</span>
                            </div>

                            @if ($review->comment)
                                <p style="font-size: 0.8125rem; color: #3f3f46; line-height: 1.55; margin: 0.5rem 0 0;">
                                    {{ $review->comment }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Produk Lainnya dari Toko Ini --}}
        @if ($otherProducts->isNotEmpty())
            <div style="margin-top: 2.75rem;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.25rem;">
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 800; color: #18181b; margin: 0;">
                            Produk Lainnya dari {{ $product->store->name }}
                        </h2>
                        <p style="font-size: 0.75rem; color: #71717a; margin: 0.2rem 0 0;">
                            Belanja dari toko yang sama untuk hemat ongkos kirim.
                        </p>
                    </div>
                    <a href="{{ route('stores.show', $product->store->slug) }}"
                        style="font-size: 0.78rem; font-weight: 700; color: #059669; text-decoration: none;">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="related-grid">
                    @foreach ($otherProducts as $item)
                        <a href="{{ route('products.show', $item) }}"
                            style="display: flex; flex-direction: column; justify-content: space-between; background: #ffffff; border: 1px solid #e4e4e7; border-radius: 1.35rem; overflow: hidden; text-decoration: none; transition: transform 0.2s ease, box-shadow 0.2s ease;"
                            class="hover:-translate-y-1 hover:shadow-md">
                            <div>
                                <div
                                    style="width: 100%; aspect-ratio: 16 / 10; background-color: #f4f4f5; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <span
                                            style="font-weight: 800; color: #a1a1aa; font-size: 1.25rem;">{{ strtoupper(substr($item->name, 0, 1)) }}</span>
                                    @endif
                                </div>
                                <div style="padding: 1rem;">
                                    <span
                                        style="font-size: 0.68rem; font-weight: 600; color: #71717a;">{{ $item->category->name }}</span>
                                    <h3
                                        style="font-size: 0.875rem; font-weight: 700; color: #18181b; margin: 0.25rem 0 0; line-height: 1.35;">
                                        {{ $item->name }}
                                    </h3>
                                </div>
                            </div>
                            <div
                                style="padding: 0.75rem 1rem; border-top: 1px solid #f4f4f5; background-color: #fafafa; display: flex; align-items: center; justify-content: space-between;">
                                <span style="font-size: 0.875rem; font-weight: 800; color: #059669;">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                                <span style="font-size: 0.7rem; color: #71717a;">Stok {{ $item->stock }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <script>
        const qtyInput = document.getElementById('qtyInput');
        const qtyMinusBtn = document.getElementById('qtyMinusBtn');
        const qtyPlusBtn = document.getElementById('qtyPlusBtn');
        const maxStock = {{ (int) $product->stock }};

        if (qtyMinusBtn && qtyPlusBtn && qtyInput) {
            qtyMinusBtn.addEventListener('click', () => {
                const current = parseInt(qtyInput.value || '1', 10);
                if (current > 1) qtyInput.value = current - 1;
            });

            qtyPlusBtn.addEventListener('click', () => {
                const current = parseInt(qtyInput.value || '1', 10);
                if (current < maxStock) qtyInput.value = current + 1;
            });
        }

        const pdpCartForm = document.getElementById('pdpCartForm');
        if (pdpCartForm) {
            pdpCartForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const btn = document.getElementById('pdpAddBtn');
                const originalHTML = btn.innerHTML;
                btn.disabled = true;
                btn.textContent = 'Menambahkan...';

                try {
                    const response = await fetch(pdpCartForm.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': pdpCartForm.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json',
                        },
                        body: new FormData(pdpCartForm),
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        window.showToast && window.showToast(data.message || 'Gagal menambahkan produk.', true);
                        return;
                    }

                    const badge = document.getElementById('cartCountBadge');
                    if (badge && data.cart_count !== undefined) {
                        badge.textContent = data.cart_count;
                        badge.classList.remove('hidden');
                    }

                    window.showToast && window.showToast(data.message);
                } catch (err) {
                    window.showToast && window.showToast('Terjadi kesalahan koneksi.', true);
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            });
        }
    </script>
@endsection
