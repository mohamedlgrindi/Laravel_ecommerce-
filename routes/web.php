<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Storefront\ProductController as StoreProductController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

Route::middleware(['auth', 'can:access-admin'])->group(function () {

    Route::resource('products', ProductController::class);

    Route::resource('categories', CategoryController::class);

       Route::get('/admin/orders', [AdminOrderController::class, 'index'])
        ->name('admin.orders.index');

        Route::get('/admin/orders/{order}', [AdminOrderController::class, 'show'])
    ->name('admin.orders.show');

    Route::patch('/admin/orders/{order}', [AdminOrderController::class, 'update'])
    ->name('admin.orders.update');
});

Route::get('/', function () {
    return redirect()->route('store.products.index');
});

Route::get('/shop', [StoreProductController::class, 'index'])
    ->name('store.products.index');

Route::get('/shop/{product}', [StoreProductController::class, 'show'])
    ->name('store.products.show');

    // Customer Registration
Route::get('/register', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'store'])
    ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');


    Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

    // Customer Cart
Route::middleware('auth')->group(function () {

    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

        Route::patch('/cart/items/{cartItem}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/items/{cartItem}', [CartController::class, 'destroy'])
    ->name('cart.destroy');


    Route::post('/checkout', [CartController::class, 'checkout'])
    ->name('checkout');


    Route::get('/orders/{order}', [OrderController::class, 'show'])
    ->name('orders.show');


    Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');
});



