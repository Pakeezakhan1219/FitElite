<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController as CustomerOrderController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController as CustomerProductController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [CustomerProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [CustomerProductController::class, 'show'])
    ->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware('auth')->group(function () {
    //profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', [CustomerDashboardController::class , 'index'])->name('customers.dashboard');
   //orders and checkout
   Route::get('/orders', [CustomerOrderController::class, 'index'])
        ->name('orders.index');
   Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])
        ->name('orders.show');
   Route::get('/checkout', [CustomerOrderController::class, 'checkout'])
        ->name('checkout.index');
   Route::post('/checkout', [CustomerOrderController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/success', [CustomerOrderController::class, 'success'])
        ->name('checkout.success');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('categories', CategoryController::class);

        Route::resource('products', ProductController::class);

        Route::resource('orders', OrderController::class)
            ->only(['index', 'show', 'update']);

    });
require __DIR__.'/auth.php';
