<?php
dd(app()->make('isuseradmin'));

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShopController;
use App\Models\Product;

// ----------------------------
// Public Shop routes
// ----------------------------
Route::get('/', function () {
    $products = Product::all();
    return view('home', compact('products'));
})->name('home');

Route::get('/shop', [ShopController::class, 'index'])->name('products.index');
Route::get('/categories', [ShopController::class, 'categories'])->name('categories.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// ----------------------------
// Dashboard (Authenticated users)
// ----------------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ----------------------------
// Profile routes (Authenticated users)
// ----------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ----------------------------
// Cart routes
// ----------------------------
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

// ----------------------------
// Checkout & Orders (Authenticated users)
// ----------------------------
Route::middleware('auth')->group(function () {
    // Checkout process
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create'); // Show checkout form
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store'); // Submit checkout
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success'); // Success page

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); // Show all orders for user
    Route::get('/orders/{order}/download/{item}', [OrderController::class, 'download'])->name('orders.download');
});

// ----------------------------
// Admin routes (Only for Admins)
// ----------------------------
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'isuseradmin'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Admin Product CRUD
        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);

        // Admin Category CRUD
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
    });

// ----------------------------
// Categories CRUD (for regular users if needed)
// ----------------------------
Route::middleware('auth')->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});

// ----------------------------
// Authentication routes
// ----------------------------
require __DIR__.'/auth.php';
