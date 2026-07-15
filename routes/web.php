<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BroadcastEmailController as AdminBroadcastEmailController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PasswordResetController as AdminPasswordResetController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerPasswordController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketingPreferenceController;
use App\Http\Controllers\newcontroller;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::match(['get', 'post'], '/email/preferences/unsubscribe/{user}', MarketingPreferenceController::class)
    ->middleware('signed')
    ->name('marketing.unsubscribe');
Route::get('/customer-password/{user}', [CustomerPasswordController::class, 'create'])->middleware('signed')->name('customer.password.create');
Route::post('/customer-password/{user}', [CustomerPasswordController::class, 'store'])->middleware(['signed', 'throttle:5,1'])->name('customer.password.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])->name('password.email');
    Route::get('/forgot-password/verify', [PasswordResetController::class, 'show'])->name('password.reset.show');
    Route::post('/forgot-password/verify', [PasswordResetController::class, 'update'])->name('password.reset.update');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
    Route::get('/forgot-password', [AdminPasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [AdminPasswordResetController::class, 'email'])->name('password.email');
    Route::get('/forgot-password/verify', [AdminPasswordResetController::class, 'show'])->name('password.reset.show');
    Route::post('/forgot-password/verify', [AdminPasswordResetController::class, 'update'])->name('password.reset.update');
});

Route::middleware('throttle:6,1')->group(function () {
    Route::get('/verify-email', [EmailVerificationController::class, 'show'])->name('verification.otp.show');
    Route::post('/verify-email', [EmailVerificationController::class, 'verify'])->name('verification.otp.verify');
    Route::post('/verify-email/resend', [EmailVerificationController::class, 'resend'])->name('verification.otp.resend');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->middleware('profile.complete')->name('home');
    Route::get('/home', fn () => redirect()->route('home'));

    Route::get('/email/verify', [EmailVerificationController::class, 'show'])
        ->middleware('throttle:6,1')
        ->name('verification.notice');

    Route::get('/complete-profile', [ProfileController::class, 'complete'])->name('profile.complete');
    Route::post('/complete-profile', [ProfileController::class, 'storeCompletion'])->name('profile.complete.store');
    Route::get('/dashboard', fn () => redirect()->route('home'))->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('verified')->group(function () {
        Route::get('/profile/addresses', [AddressController::class, 'index'])->name('profile.addresses.index');
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
        Route::get('/profile/addresses/create', [AddressController::class, 'create'])->name('profile.addresses.create');
        Route::post('/profile/addresses', [AddressController::class, 'store'])->name('profile.addresses.store');
        Route::get('/profile/addresses/{address}/edit', [AddressController::class, 'edit'])->name('profile.addresses.edit');
        Route::put('/profile/addresses/{address}', [AddressController::class, 'update'])->name('profile.addresses.update');
        Route::delete('/profile/addresses/{address}', [AddressController::class, 'destroy'])->name('profile.addresses.destroy');
    });

    Route::middleware('profile.complete')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
        Route::put('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
        Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
    });

    Route::middleware(['verified', 'profile.complete'])->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:3,1')->name('checkout.store');
        Route::get('/sync-state', [OrderController::class, 'syncState'])->name('sync.state');
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->middleware('throttle:3,1')->name('orders.cancel');
        Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt.show');
        Route::get('/orders/{order}/receipt/download', [OrderController::class, 'downloadReceipt'])->name('orders.receipt.download');
    });
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'super_admin'])
    ->group(function () {
        Route::get('/', AdminDashboardController::class)->name('dashboard');
        Route::post('categories/reorder', [AdminCategoryController::class, 'reorder'])->name('categories.reorder');
        Route::resource('categories', AdminCategoryController::class)->except('show');
        Route::get('products/{product}/attachment', [AdminProductController::class, 'downloadAttachment'])->name('products.attachment.download');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::resource('customers', AdminCustomerController::class);
        Route::get('broadcast-emails', [AdminBroadcastEmailController::class, 'create'])->name('broadcast-emails.create');
        Route::post('broadcast-emails', [AdminBroadcastEmailController::class, 'store'])->name('broadcast-emails.store');
        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status.update');
    });
Route::get('SendMail',[newcontroller::class,'sendMail'])->name('SendWelcomeMail');
Route::get('send',[newcontroller::class,'sendBtn']);
