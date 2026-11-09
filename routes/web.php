<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Customer\FitnessMatcherController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\Customer\OrderController as CustomerOrderController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Customer\CustomerDashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController as CustomerProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactPageController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\BMIController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Customer\StripeController;
use App\Http\Controllers\AIController;
use App\Models\ProductInteraction;
use App\Http\Controllers\Customer\ProductRecommendationController;
use App\Http\Controllers\Admin\DemandForecastController;




Route::get('/', [HomeController::class, 'index'])->name('home');

//guest access
Route::get('/products', [CustomerProductController::class, 'index'])
    ->name('products.index');
Route::get('/products/{product}', [CustomerProductController::class, 'show'])
    ->name('products.show');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/categories/index', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/contact', [ContactPageController::class, "index"])->name('contact.index');




Route::middleware('auth')->group(function () {
    //profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //customer dashboard
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('customers.dashboard');
    //orders 
    Route::get('/orders', [CustomerOrderController::class, 'index'])
        ->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])
        ->name('orders.show');
    //checkout
    Route::get('/checkout', [CustomerOrderController::class, 'checkout'])
        ->name('checkout.index');
    Route::post('/checkout', [CustomerOrderController::class, 'store'])
        ->name('checkout.store');
    Route::get('/checkout/success', [CustomerOrderController::class, 'success'])
        ->name('checkout.success');

    //wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'store'])
        ->name('wishlist.store');
    Route::delete('/wishlist/{product}', [WishlistController::class, 'destroy'])
        ->name('wishlist.destroy');
    //BMI calculator
    Route::get('/bmi', [BMIController::class, 'index'])->name('bmi.index');
    //reviews
    Route::post('/products/{product}/review', [ReviewController::class, 'store'])
        ->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('reviews.destroy');

    //stripe checkout


    Route::post('/stripe/checkout', [StripeController::class, 'checkout'])
        ->name('stripe.checkout');

    Route::get('/stripe/success', [StripeController::class, 'success'])
        ->name('stripe.success');

    Route::get('/stripe/cancel', [StripeController::class, 'cancel'])
        ->name('stripe.cancel');


    //ai chatbot 

    Route::post('/ai/chat', [AIController::class, 'chat'])
        ->name('ai.chat');

    //goal matcher
    Route::get('/fitness-matcher', [
        FitnessMatcherController::class,
        'index',
    ])->name('fitness-matcher.index');

    Route::post('/fitness-matcher', [
        FitnessMatcherController::class,
        'recommend',
    ])->name('fitness-matcher.recommend');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('orders', OrderController::class)
            ->only(['index', 'show', 'update']);

        Route::get('/demand-forecasts', [
            DemandForecastController::class,
            'index'
        ])->name('demand-forecasts.index');
    });


Route::get(
    '/my-recommendations',
    [ProductRecommendationController::class, 'index']
)->middleware('auth')->name('recommendations.index');



require __DIR__ . '/auth.php';
