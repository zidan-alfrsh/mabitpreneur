<?php

use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Seller\OrderController as SellerOrderController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\Seller\ReportController as SellerReportController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik / Katalog
|--------------------------------------------------------------------------
*/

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

Route::get('/products/{product}', [CatalogController::class, 'showProduct'])->name('products.show');
Route::get('/stores/{store:slug}', [CatalogController::class, 'showStore'])->name('stores.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Profil Pengguna (Semua Role Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

/*
|--------------------------------------------------------------------------
| Area Customer / Pembeli
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::prefix('cart')->name('cart.')->group(function () {
        Route::get('/', [CartController::class, 'index'])->name('index');
        Route::post('/add/{product}', [CartController::class, 'store'])->name('store');
        Route::patch('/{cart}', [CartController::class, 'update'])->name('update');
        Route::delete('/{cart}', [CartController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::post('/shipping-cost', [CheckoutController::class, 'shippingCost'])->name('shipping-cost');
        Route::get('/{store}', [CheckoutController::class, 'show'])->name('show');
        Route::post('/{store}', [CheckoutController::class, 'store'])->name('store');
    });

    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::post('/{order}/pay', [PaymentController::class, 'createSnapToken'])->name('pay');
        Route::post('/{order}/confirm-paid', [PaymentController::class, 'markAsPaid'])->name('confirm-paid');
        Route::patch('/{order}/complete', [OrderController::class, 'complete'])->name('complete');
        Route::patch('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
        Route::post('/{order}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    });
});

/*
|--------------------------------------------------------------------------
| Area Seller / Admin Toko Mahasiswa
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', function () {
        $store = Store::with([
            'products' => fn($q) => $q->with('category')
                ->withCount('reviews')
                ->withAvg('reviews', 'rating'),
            'orders' => fn($q) => $q->with(['user', 'items.product', 'reviews.user', 'reviews.product'])->latest(),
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

/*
|--------------------------------------------------------------------------
| Area Super Admin
|--------------------------------------------------------------------------
*/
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

/*
|--------------------------------------------------------------------------
| Webhook Eksternal
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])->name('midtrans.notification');
