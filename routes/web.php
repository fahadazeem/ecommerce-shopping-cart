<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ProductList;
use App\Livewire\Cart;
use App\Livewire\Checkout;
use App\Livewire\Orders;
use App\Livewire\OrderDetail;

require __DIR__.'/auth.php';

Route::view('/', 'welcome');

// e-commerce routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // products
    Route::get(
    '/products',
ProductList::class
    )->name('products');
    
    // cart
    Route::get('/cart', Cart::class)->name('cart');

    // checkout
    Route::get('/checkout', Checkout::class)->name('checkout');
    
    // Orders
    Route::get('/orders', Orders::class)->name('orders');
    Route::get('/orders/{id}', OrderDetail::class)->name('orders.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');
});

require __DIR__.'/auth.php';
