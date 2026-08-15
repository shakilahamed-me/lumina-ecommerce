<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\CouponController as ShopCouponController;
use App\Http\Controllers\Storefront\OrderSuccessController;
use App\Http\Controllers\Storefront\PaymentResultController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\ShopController;
use App\Http\Controllers\Storefront\SslcommerzCallbackController;
use App\Http\Controllers\Storefront\StripeCallbackController;
use App\Http\Controllers\Storefront\WishlistController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/shop', ShopController::class)->name('shop.index');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('shop.products.show');

// Cart
Route::get('/cart', [CartController::class, 'index'])->name('shop.cart');
Route::post('/cart', [CartController::class, 'store'])->name('shop.cart.store');
Route::patch('/cart/{productId}', [CartController::class, 'update'])->name('shop.cart.update');
Route::delete('/cart', [CartController::class, 'clear'])->name('shop.cart.clear');
Route::delete('/cart/{productId}', [CartController::class, 'destroy'])->name('shop.cart.destroy');

// Coupons
Route::post('/coupon/apply', [ShopCouponController::class, 'apply'])->name('shop.coupon.apply');
Route::post('/coupon/remove', [ShopCouponController::class, 'remove'])->name('shop.coupon.remove');

Route::get('/wishlist', [WishlistController::class, 'index'])->name('shop.wishlist');
Route::middleware('auth')->group(function () {
    Route::post('/wishlist', [WishlistController::class, 'store'])->name('shop.wishlist.store');
    Route::delete('/wishlist', [WishlistController::class, 'clear'])->name('shop.wishlist.clear');
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'destroy'])->name('shop.wishlist.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/customer/dashboard', [\App\Http\Controllers\Storefront\CustomerDashboardController::class, 'index'])->name('shop.customer.dashboard');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('shop.checkout.store');
});

Route::get('/checkout', [CheckoutController::class, 'index'])->name('shop.checkout');
Route::get('/orders/success', OrderSuccessController::class)->name('shop.orders.success');

Route::get('/orders/payment/success', [PaymentResultController::class, 'success'])->name('shop.payments.success');
Route::get('/orders/payment/failed', [PaymentResultController::class, 'failed'])->name('shop.payments.failed');
Route::get('/orders/payment/cancelled', [PaymentResultController::class, 'cancelled'])->name('shop.payments.cancelled');

Route::post('/payments/sslcommerz/success', [SslcommerzCallbackController::class, 'success'])->name('shop.payments.sslcommerz.success');
Route::post('/payments/sslcommerz/failure', [SslcommerzCallbackController::class, 'failure'])->name('shop.payments.sslcommerz.failure');
Route::post('/payments/sslcommerz/cancel', [SslcommerzCallbackController::class, 'cancel'])->name('shop.payments.sslcommerz.cancel');

Route::get('/payments/stripe/success', [StripeCallbackController::class, 'success'])->name('shop.payments.stripe.success');
Route::get('/payments/stripe/cancel', [StripeCallbackController::class, 'cancel'])->name('shop.payments.stripe.cancel');

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('coupons', AdminCouponController::class)->except(['show'])->names('admin.coupons');
});

require __DIR__.'/settings.php';
