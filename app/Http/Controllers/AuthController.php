<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = Str::lower(trim($credentials['email']));
        $throttleKey = 'login:' . Str::transliterate($email . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$seconds} detik."])
                ->onlyInput('email');
        }

        if (Auth::attempt(['email' => $email, 'password' => $credentials['password']], $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user());
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
            'role' => ['required', 'string', 'in:customer,seller'],
            'store_name' => ['required_if:role,seller', 'nullable', 'string', 'min:2', 'max:120'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $cleanEmail = Str::lower(trim($validated['email']));
        $cleanName = strip_tags(trim($validated['name']));
        $cleanPhone = trim($validated['phone']);
        $cleanAddress = strip_tags(trim($validated['address']));
        $cleanStoreName = isset($validated['store_name']) ? strip_tags(trim($validated['store_name'])) : null;

        $user = DB::transaction(function () use ($validated, $cleanEmail, $cleanName, $cleanPhone, $cleanAddress, $cleanStoreName) {
            $user = User::create([
                'name' => $cleanName,
                'email' => $cleanEmail,
                'phone' => $cleanPhone,
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'address' => $cleanAddress,
            ]);

            if ($validated['role'] === 'seller' && $cleanStoreName) {
                Store::create([
                    'user_id' => $user->id,
                    'name' => $cleanStoreName,
                    'slug' => Str::slug($cleanStoreName) . '-' . Str::lower(Str::random(4)),
                    'address' => $cleanAddress,
                    'is_verified' => false,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'super_admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('home'),
        };
    }
}
