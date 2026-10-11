<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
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
    });


Route::get(
    '/my-recommendations',
    [ProductRecommendationController::class, 'index']
)->middleware('auth')->name('recommendations.index');

use Symfony\Component\Process\Process;

if (app()->environment('local')) {
    Route::get('/_diag/ml', function () {
        $python = 'C:\\Program Files\\Python312\\python.exe';

        // Write the probe to a file to avoid Windows quoting problems with -c
        $probePath = storage_path('app/ml_probe.py');
      $python = config('services.ml.python');

file_put_contents($probePath, <<<'PY'
import os, sys, json
out = {
    'sys.executable': sys.executable,
    'SYSTEMROOT': os.environ.get('SYSTEMROOT'),
    'WINDIR': os.environ.get('WINDIR'),
    'PATH_has_System32': 'system32' in os.environ.get('PATH', '').lower(),
    'env_var_count': len(os.environ),
}
try:
    import _overlapped
    out['_overlapped'] = 'ok'
except Exception as e:
    out['_overlapped'] = repr(e)
print(json.dumps(out))
PY);
        $run = function (array $cmd) {
            $p = new Process($cmd);
            $p->setWorkingDirectory(base_path());
            $p->setTimeout(30);
            $p->run();
            return [
                'command'   => $cmd,
                'exit_code' => $p->getExitCode(),
                'stdout'    => mb_substr($p->getOutput(), 0, 1500),
                'stderr'    => mb_substr($p->getErrorOutput(), 0, 1500),
            ];
        };

        return response()->json([
            'php' => [
                'sapi'         => PHP_SAPI,
                'binary'       => PHP_BINARY,
                'os_user'      => get_current_user(),
                'env_USERNAME' => getenv('USERNAME'),
                'env_APPDATA'  => getenv('APPDATA'),
                'php_ini'      => php_ini_loaded_file(),
                'server'       => $_SERVER['SERVER_SOFTWARE'] ?? null,
            ],
            'laravel' => [
                'base_path'    => base_path(),
                'routes_cached'=> app()->routesAreCached(),
                'service_file' => (new ReflectionClass(\App\Services\RecommendationService::class))->getFileName(),
                'service_mtime'=> date('c', filemtime((new ReflectionClass(\App\Services\RecommendationService::class))->getFileName())),
                'log_channel'  => config('logging.default'),
            ],
            'probe'     => $run([$python, $probePath]),
            'recommend' => $run([$python, base_path('ml/recommend.py'), '3', '--json']),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    });
}

require __DIR__ . '/auth.php';
