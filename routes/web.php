<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductModelController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('account', 'account')->middleware(['auth', 'verified'])->name('account');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__ . '/auth.php';

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('manage-admins', [AdminController::class, 'index'])->name('manage-admins');
    Route::patch('manage-admins/{id}', [AdminController::class, 'update'])->name('manage-admins.update');
    Route::delete('manage-admins/{id}', [AdminController::class, 'destroy'])->name('manage-admins.destroy');
    Route::post('manage-admins', [AdminController::class, 'store'])->name('manage-admins.store');

    Route::get('manage-customers', [CustomerController::class, 'index'])->name('manage-customers');
    Route::patch('manage-customers/{id}', [CustomerController::class, 'update'])->name('manage-customers.update');
    Route::delete('manage-customers/{id}', [CustomerController::class, 'destroy'])->name('manage-customers.destroy');

    Route::get('manage-products', [ProductController::class, 'index'])->name('manage-products');
    // Admin dashboard route
    Route::get('admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::post('manage-products', [ProductController::class, 'store'])->name('manage-products.store');
    Route::patch('manage-products/{id}', [ProductController::class, 'update'])->name('manage-products.update');
    Route::post('manage-products/{id}', [ProductController::class, 'update']);
    Route::delete('manage-products/{id}', [ProductController::class, 'destroy'])->name('manage-products.destroy');
    Route::post('manage-products/{id}/stock', [ProductController::class, 'updateStock'])->name('manage-products.stock');

    Route::post('manage-product-models', [ProductModelController::class, 'store'])->name('manage-product-models.store');
    Route::patch('manage-product-models/{id}', [ProductModelController::class, 'update'])->name('manage-product-models.update');
    Route::delete('manage-product-models/{id}', [ProductModelController::class, 'destroy'])->name('manage-product-models.destroy');

    Route::get('manage-orders', [OrderController::class, 'index'])->name('manage-orders');
    Route::patch('manage-orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::delete('manage-orders/{id}', [OrderController::class, 'destroy']);
});


Route::get('/products', function () {
    return view('products');
})->name('products');

// Product details route
Route::get('/products/{id}', [App\Http\Controllers\ProductController::class, 'show'])->name('products.details');

Route::get('/about', function () {
    return view('about-us');
})->name('about');

Route::view('/cart', 'components.cart')->name('cart.index');
Route::view('/cart-component', 'components.cart')->name('cart.component');
Route::view('/userdashboard', 'userdashboard')->name('userdashboard.show');
Route::post('/user/notifications/clear', function () {
    session()->forget(['profile_updated', 'password_updated', 'cart_action', 'order_action', 'discountMessage']);
    return redirect()->back();
})->name('user.notifications.clear');

Route::get('/orders', function () {
    return view('orderpage');
})->name('orderpage');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/checkout', function () {
    $user = Auth::user();
    $cart = \App\Models\Cart::where('user_id', (string)$user->_id)->where('status', 'active')->first();
    $items = $cart ? $cart->items()->count() : 0;
    if ($items === 0) {
        return redirect()->route('cart.index')->with('cart_remove', 'Your Cart is Empty.');
    }
    return view('checkout-page');
})->name('checkout.page');
Route::post('/checkout/place', [OrderController::class, 'place'])->name('checkout.place');
    // You can replace this closure with a controller method for real order logic.
    // For now, just redirect back with a success message.
