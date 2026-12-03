<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Depan / Storefront (Bisa diakses tanpa login)
Route::get('/', function () {
    $categories = Category::withCount('products')->get();
    $products = Product::with(['store', 'category'])
        ->withCount('reviews')
        ->withAvg('reviews', 'rating')
        ->where('is_active', true)
        ->whereHas('store', fn($q) => $q->where('is_verified', true))
        ->latest()
        ->get();

    return view('home', compact('categories', 'products'));
})->name('home');

// Halaman Detail Produk & Profil Toko Publik
Route::get('/products/{product}', [CatalogController::class, 'showProduct'])->name('products.show');
Route::get('/stores/{store:slug}', [CatalogController::class, 'showStore'])->name('stores.show');

// Autentikasi (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Customer / Pembeli
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'store'])->name('store');
        Route::patch('/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartController::class, 'destroy'])->name('destroy');
    });

    Route::get('/checkout/{store}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/shipping-cost', [CheckoutController::class, 'shippingCost'])->name('checkout.shipping-cost');
    Route::post('/checkout/{store}', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [PaymentController::class, 'createSnapToken'])->name('orders.pay');
    Route::post('/orders/{order}/confirm-paid', [PaymentController::class, 'markAsPaid'])->name('orders.confirm-paid');
    Route::patch('/orders/{order}/complete', [OrderController::class, 'complete'])->name('orders.complete');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/reviews', [ReviewController::class, 'store'])->name('orders.reviews.store');
});

// Area Seller / Admin Toko Mahasiswa
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', function () {
        $store = Store::with([
            'products' => fn($q) => $q->with('category')
                ->withCount('reviews')
                ->withAvg('reviews', 'rating'),
            'orders' => fn($q) => $q->with(['user', 'items.product', 'reviews.product'])->latest(),
        ])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('seller.dashboard', compact('store'));
    })->name('dashboard');

    Route::get('/store/edit', [SellerStoreController::class, 'edit'])->name('store.edit');
    Route::put('/store', [SellerStoreController::class, 'update'])->name('store.update');

    Route::resource('products', SellerProductController::class)->except(['index', 'show']);
    Route::patch('/orders/{order}/status', [SellerOrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::get('/reports', [SellerReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [SellerReportController::class, 'exportCsv'])->name('reports.export');
});

// Area Super Admin Mabitpreneur
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'users' => User::count(),
            'stores' => Store::count(),
            'verified_stores' => Store::where('is_verified', true)->count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('grand_total'),
        ];

        $stores = Store::with('user')
            ->withCount('products')
            ->latest()
            ->get();

        $recentOrders = Order::with(['user', 'store'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'stores', 'recentOrders'));
    })->name('dashboard');

    Route::patch('/stores/{store}/verify', function (Store $store) {
        $store->update(['is_verified' => ! $store->is_verified]);

        return back()->with('success', 'Status verifikasi toko berhasil diperbarui.');
    })->name('stores.verify');

    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');
});

// Webhook Midtrans
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');
