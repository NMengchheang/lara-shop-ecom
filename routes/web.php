<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderHistoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/', [App\Http\Controllers\Frontend\FrontendController::class, 'homeFrontend'])->name('home');
// Route::get('/contact', [App\Http\Controllers\Frontend\FrontendController::class, 'contact'])->name('contact');
// Route::get('/about', [App\Http\Controllers\Frontend\FrontendController::class, 'about'])->name('about');
Route::get('/portfolio', function () {
    return view('frontend.portfolio');
})->name('portfolio');
Route::get('/deal/{id}', [App\Http\Controllers\DealController::class, 'show'])
    ->name('deal.show');
Route::get('/category/{id}', [App\Http\Controllers\CategoryController::class, 'show'])->name('category.show');

Route::middleware(['auth'])->group(function () {
    // POST from cart page
    Route::post('/checkout', [App\Http\Controllers\CartController::class, 'checkout'])
        ->name('checkout.post');

    Route::get('/checkout', [App\Http\Controllers\CartController::class, 'checkout'])
        ->name('checkout');

     // Webhook
    Route::post('/webhook/khqr', [CartController::class, 'khqrWebhook'])
        ->name('webhook.khqr');

    // Order submission
    Route::post('/checkout/store', [App\Http\Controllers\CartController::class, 'checkoutStore'])
        ->name('checkout.store');

    // KHQR Status Polling
    Route::post('/khqr/status/check', [CartController::class, 'checkPaymentStatus'])
        ->name('khqr.status.check');

    // NEW: Secure payment routes
    Route::post('/payment/session/start', [CartController::class, 'startPaymentSession'])
        ->name('payment.session.start');

    Route::post('/payment/status/secure', [CartController::class, 'checkPaymentStatusSecure'])
        ->name('payment.status.secure');

    Route::post('/payment/submit-token', [CartController::class, 'generateSubmitToken'])
        ->name('payment.submit.token');

    Route::post('/payment/qr/validity', [CartController::class, 'checkQRValidity'])
        ->name('payment.qr.validity');

    Route::post('/payment/qr/invalidate', [CartController::class, 'invalidateQRCode'])
        ->name('payment.qr.invalidate');
    // ===================================
    Route::get('/order/{order}/receipt', [App\Http\Controllers\OrderController::class, 'showReceipt'])
    ->middleware('auth')
    ->name('order.receipt');

    Route::get('/order-history', [OrderHistoryController::class, 'index'])->name('order.history');

    Route::get('/cart', [CartController::class, 'showCart'])->name('cart');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');

    Route::patch('/cart/increase/{cartItem}', [CartController::class, 'increase'])->name('cart.increase');
    Route::patch('/cart/decrease/{cartItem}', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');

});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
