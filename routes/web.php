<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\HomeController;
use App\Http\Controllers\Store\PaymentController;
use App\Http\Controllers\Store\ProductController;
use App\Http\Controllers\Store\SearchController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// ── Public Store ──────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/search', SearchController::class)->name('search');

// ── Auth ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ── Authenticated Store ───────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');

    // Reviews
    Route::post('/products/{slug}/reviews', [ProductController::class, 'storeReview'])->name('products.reviews.store');

    // Checkout
    Route::middleware('App\Http\Middleware\EnsureCartNotEmpty')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    });

    // Payment Callback
    Route::get('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');

    // Customer Dashboard
    Route::prefix('account')->name('customer.')->group(function () {
        Route::get('/dashboard', [Customer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [Customer\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{orderNumber}', [Customer\OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{orderNumber}/cancel', [Customer\OrderController::class, 'cancel'])->name('orders.cancel');
        Route::get('/wishlist', [Customer\WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/toggle', [Customer\WishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::get('/addresses', [Customer\AddressController::class, 'index'])->name('addresses.index');
        Route::post('/addresses', [Customer\AddressController::class, 'store'])->name('addresses.store');
        Route::delete('/addresses/{address}', [Customer\AddressController::class, 'destroy'])->name('addresses.destroy');
        Route::post('/addresses/{address}/default', [Customer\AddressController::class, 'setDefault'])->name('addresses.default');
    });
});

// ── Paystack Webhook (no CSRF) ─────────────────────────────────────────────
Route::post('/webhooks/paystack', [PaymentController::class, 'webhook'])
    ->name('webhooks.paystack')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// ── Admin ─────────────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', Admin\ProductController::class);
    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{orderNumber}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [Admin\OrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}', [Admin\CustomerController::class, 'show'])->name('customers.show');

    Route::get('/coupons', [Admin\CouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [Admin\CouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [Admin\CouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [Admin\CouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/banners', [Admin\BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [Admin\BannerController::class, 'store'])->name('banners.store');
    Route::delete('/banners/{banner}', [Admin\BannerController::class, 'destroy'])->name('banners.destroy');
});
