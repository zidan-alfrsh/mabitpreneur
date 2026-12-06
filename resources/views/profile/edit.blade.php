@extends('layouts.app')

@section('title', 'Edit Profil — mabitpreneur')

@section('content')
    @php
        $roleBadge = $user->isSuperAdmin()
            ? 'Super Admin'
            : ($user->isSeller()
                ? 'Penjual (Seller)'
                : 'Pembeli (Customer)');
        $initial = mb_strtoupper(mb_substr(trim($user->name), 0, 1));
    @endphp

    <style>
        .mp-profile-wrap {
            max-width: 64rem;
            margin: 0 auto;
        }

        .mp-profile-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .mp-profile-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        @media (min-width: 1024px) {
            .mp-profile-grid {
                grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            }
        }

        .mp-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 1.5rem;
            padding: 1.5rem;
            box-shadow: 0 1px 2px rgba(24, 24, 27, 0.04);
            min-width: 0;
        }

        @media (min-width: 640px) {
            .mp-card {
                padding: 1.75rem;
            }
        }

        .mp-avatar-row {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 1.15rem;
            padding-bottom: 1.35rem;
            margin-bottom: 1.35rem;
            border-bottom: 1px solid #f4f4f5;
        }

        .mp-avatar-circle {
            width: 4.5rem;
            height: 4.5rem;
            min-width: 4.5rem;
            min-height: 4.5rem;
            border-radius: 9999px;
            background-color: #ecfdf5;
            color: #047857;
            border: 2px solid #a7f3d0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.65rem;
            font-weight: 800;
            overflow: hidden;
            position: relative;
        }

        .mp-avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .mp-field-group {
            margin-bottom: 1.1rem;
            min-width: 0;
        }

        .mp-two-cols {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.1rem;
        }

        @media (min-width: 640px) {
            .mp-two-cols {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            }
        }

        .mp-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #52525b;
            margin-bottom: 0.4rem;
        }

        .mp-input,
        .mp-textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 0.65rem 0.9rem;
            border-radius: 0.85rem;
            border: 1px solid #d4d4d8;
            background-color: #fafafa;
            color: #18181b;
            font-size: 0.875rem;
            line-height: 1.45;
            outline: none;
            transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
        }

        .mp-input:focus,
        .mp-textarea:focus {
            background-color: #ffffff;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.14);
        }

        .mp-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.7rem 1.35rem;
            border-radius: 0.85rem;
            border: none;
            background-color: #059669;
            color: #ffffff;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .mp-btn-primary:hover {
            background-color: #047857;
        }

        .mp-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            box-sizing: border-box;
            padding: 0.7rem 1.15rem;
            border-radius: 0.85rem;
            border: 1px solid #d4d4d8;
            background-color: #ffffff;
            color: #18181b;
            font-size: 0.8125rem;
            font-weight: 700;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease, color 0.15s ease;
        }

        .mp-btn-secondary:hover {
            border-color: #059669;
            background-color: #ecfdf5;
            color: #047857;
        }

        .mp-btn-pick {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 0.95rem;
            border-radius: 0.75rem;
            background-color: #18181b;
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .mp-btn-pick:hover {
            background-color: #059669;
        }
    </style>

    <div class="mp-profile-wrap">
        {{-- Header --}}
        <div class="mp-profile-header">
            <div>
                <h1 style="margin: 0; font-size: 1.5rem; font-weight: 800; letter-spacing: -0.02em; color: #18181b;">
                    Edit Profil
                </h1>
                <p style="margin: 0.25rem 0 0; font-size: 0.875rem; color: #71717a;">
                    Perbarui foto profil, informasi akun, dan keamanan password kamu.
                </p>
            </div>

            <span
                style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.35rem 0.85rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                <span style="width: 0.45rem; height: 0.45rem; border-radius: 9999px; background-color: #10b981;"></span>
                <span>{{ $roleBadge }}</span>
            </span>
        </div>

        <div class="mp-profile-grid">
            {{-- Form Informasi & Foto Profil --}}
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="mp-card">
                @csrf
                @method('PATCH')

                {{-- Upload & Preview Foto Profil --}}
                <div class="mp-avatar-row">
                    <div id="avatarPreviewBox" class="mp-avatar-circle">
                        @if ($user->avatar_url)
                            <img id="avatarPreviewImg" src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}">
                            <span id="avatarPreviewInitial" style="display: none;">{{ $initial }}</span>
                        @else
                            <img id="avatarPreviewImg" src="" alt="Preview foto profil" style="display: none;">
                            <span id="avatarPreviewInitial">{{ $initial }}</span>
                        @endif
                    </div>

                    <div style="flex: 1; min-width: 0;">
                        <p style="margin: 0; font-size: 0.875rem; font-weight: 700; color: #18181b;">Foto Profil</p>
                        <p style="margin: 0.15rem 0 0.65rem; font-size: 0.75rem; color: #71717a;">
                            JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem;">
                            <label for="avatarInput" class="mp-btn-pick">
                                <span>Pilih Foto</span>
                            </label>
                            <input id="avatarInput" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
                                style="display: none;">

                            @if ($user->avatar)
                                <label
                                    style="display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.45rem 0.75rem; border-radius: 0.75rem; border: 1px solid #e4e4e7; background-color: #fafafa; font-size: 0.75rem; font-weight: 600; color: #52525b; cursor: pointer;">
                                    <input type="checkbox" name="remove_avatar" value="1">
                                    <span>Hapus Foto</span>
                                </label>
                            @endif
                        </div>

                        @error('avatar')
                            <p style="margin: 0.4rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                                {{ $message }}</p>
                        @enderror
                        @error('remove_avatar')
                            <p style="margin: 0.4rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                                {{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Nama Lengkap --}}
                <div class="mp-field-group">
                    <label for="name" class="mp-label">Nama Lengkap</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                        class="mp-input">
                    @error('name')
                        <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                            {{ $message }}</p>
                    @enderror
                </div>

                {{-- Email & No. HP --}}
                <div class="mp-two-cols mp-field-group">
                    <div>
                        <label for="email" class="mp-label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                            required class="mp-input">
                        @error('email')
                            <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                                {{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mp-label">No. HP / WhatsApp</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}"
                            placeholder="08xxxxxxxxxx" class="mp-input">
                        @error('phone')
                            <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                                {{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="mp-field-group">
                    <label for="address" class="mp-label">Alamat</label>
                    <textarea id="address" name="address" rows="3" placeholder="Alamat lengkap atau titik temu di kampus..."
                        class="mp-textarea">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                            {{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; justify-content: flex-end; padding-top: 0.35rem;">
                    <button type="submit" class="mp-btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            {{-- Form Ganti Password --}}
            <form action="{{ route('profile.password.update') }}" method="POST" class="mp-card">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 1.15rem;">
                    <h2 style="margin: 0; font-size: 1rem; font-weight: 800; color: #18181b;">Ganti Password</h2>
                    <p style="margin: 0.2rem 0 0; font-size: 0.75rem; color: #71717a;">
                        Gunakan minimal 8 karakter yang kuat.
                    </p>
                </div>

                <div class="mp-field-group">
                    <label for="current_password" class="mp-label">Password Saat Ini</label>
                    <input id="current_password" name="current_password" type="password" required class="mp-input">
                    @error('current_password')
                        <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                            {{ $message }}</p>
                    @enderror
                </div>

                <div class="mp-field-group">
                    <label for="password" class="mp-label">Password Baru</label>
                    <input id="password" name="password" type="password" required class="mp-input">
                    @error('password')
                        <p style="margin: 0.35rem 0 0; font-size: 0.75rem; font-weight: 600; color: #dc2626;">
                            {{ $message }}</p>
                    @enderror
                </div>

                <div class="mp-field-group">
                    <label for="password_confirmation" class="mp-label">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="mp-input">
                </div>

                <div style="padding-top: 0.35rem;">
                    <button type="submit" class="mp-btn-secondary">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('avatarInput');
            const removeCheckbox = document.querySelector('input[name="remove_avatar"]');
            const img = document.getElementById('avatarPreviewImg');
            const initial = document.getElementById('avatarPreviewInitial');

            if (!input || !img) return;

            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                if (!file) return;

                if (removeCheckbox) removeCheckbox.checked = false;

                const reader = new FileReader();
                reader.onload = (e) => {
                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (initial) initial.style.display = 'none';
                };
                reader.readAsDataURL(file);
            });

            if (removeCheckbox) {
                removeCheckbox.addEventListener('change', () => {
                    if (removeCheckbox.checked) {
                        input.value = '';
                        img.src = '';
                        img.style.display = 'none';
                        if (initial) initial.style.display = 'inline';
                    }
                });
            }
        });
    </script>
@endsection
