<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',  // Email verification required
])->group(function () {
    Route::get('/dashboard', \App\Livewire\Customer\Dashboard::class)->name('dashboard');
});

// Admin routes - No email verification required for admin
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/admin/products', \App\Livewire\Admin\ProductManager::class)->name('admin.products');
});
  
// Customer routes - Email verification required
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/products', \App\Livewire\Shop\ProductList::class)->name('products');
    Route::get('/cart', \App\Livewire\Shop\ShoppingCart::class)->name('cart');
    Route::get('/checkout', \App\Livewire\Shop\Checkout::class)->name('checkout');
    Route::get('/order/success/{orderId}', \App\Livewire\Shop\OrderSuccess::class)->name('order.success');
});