<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\CustomAuthRedirect;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Root route - redirect to login
Route::get('/', function () {
    return redirect()->route('buyer.loginForm');
});

// Registration Form
Route::get('/registeration-form', [AuthController::class, 'registerationForm'])->name('buyer.registerationForm');
// Login Form 
Route::get('/login-form', [AuthController::class, 'loginForm'])->name('buyer.loginForm');

// login loginCheck
Route::post('/login-auth', [AuthController::class, 'loginAuth'])->name('admin.authLogin');
Route::post('/register-user', [AuthController::class, 'registerUser'])->name('admin.registerUser');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// with middleware
//seller routes

Route::middleware('role:admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/products', [ProductController::class, 'index'])->name('admin.products');
    Route::get('/add-products-form', [ProductController::class, 'addProductForm'])->name('admin.addProductsForm');
    Route::post('/add-product-db', [ProductController::class, 'addProductDB'])->name('admin.addProductsDB');
    Route::get('/edit-product/{id}', [ProductController::class, 'editProduct'])->name('admin.editProducts');
    Route::post('/update-product/{id}', [ProductController::class, 'updateProduct'])->name('admin.updateProducts');
    Route::get('/delete-product/{id}', [ProductController::class, 'deleteProduct'])->name('admin.deleteProducts');
    Route::get('/users', [AdminController::class, 'showUser'])->name('admin.showUser');
    Route::get('/delete-user/{id}', [AdminController::class, 'deleteUser'])->name('admin.deleteUser');
    Route::get('/all-orders', [AdminController::class, 'allOrder'])->name('admin.allOrder');
    Route::get('/order-place/{id}', [AdminController::class, 'orderPlace'])->name('admin.orderPlace');

    // Profile Management
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('admin.profile');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.updateProfile');
});

Route::middleware('role:buyer')->prefix('buyer')->group(function () {
    Route::get('/dashboard', [BuyerController::class, 'index'])->name('buyer.dashboard');
    Route::get('/order-success/{id}', [OrderController::class, 'orderSuccess'])->name('buyer.orderSuccess');
    Route::get('/order-history', [OrderController::class, 'orderHistory'])->name('buyer.orderHistory');
    Route::post('/order-confirm', [OrderController::class, 'orderConfirm'])->name('buyer.orderConfirm');
});


Route::middleware('role:buyer')->prefix('cart')->group(function () {
    Route::get('/your-cart', [CartController::class, 'showCart'])->name('cart.showCart');
    Route::post('/add-to-cart/{productId}', [CartController::class, 'addToCart'])->name('cart.add');
    Route::post('/remove-from-cart/{productId}', [CartController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/manage-quantity/{productId}', [CartController::class, 'manageQuantity'])->name('cart.manageQuantity');
});


















