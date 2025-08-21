<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');

// Product routes
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/type/{type}', [ProductController::class, 'bySoftwareType'])->name('products.by-type');
Route::get('/sellers/{seller}', [ProductController::class, 'sellerProfile'])->name('sellers.profile');

// Authentication routes
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // Product download (after purchase)
    Route::get('/products/{product}/download', [ProductController::class, 'download'])->name('products.download');
    
    // Seller routes
    Route::middleware('seller')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
        Route::put('/profile', [SellerController::class, 'updateProfile'])->name('profile.update');
        Route::get('/products', [SellerController::class, 'products'])->name('products');
        Route::get('/orders', [SellerController::class, 'orders'])->name('orders');
        Route::get('/messages', [SellerController::class, 'messages'])->name('messages');
        Route::get('/messages/{userId}', [SellerController::class, 'showConversation'])->name('messages.conversation');
        Route::post('/messages', [SellerController::class, 'sendMessage'])->name('messages.send');
        Route::get('/analytics', [SellerController::class, 'analytics'])->name('analytics');
    });

    // Product management (seller only)
    Route::middleware('seller')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Admin routes
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}', [AdminController::class, 'showUser'])->name('users.show');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        
        Route::get('/sellers', [AdminController::class, 'sellers'])->name('sellers');
        Route::get('/sellers/{seller}', [AdminController::class, 'showSeller'])->name('sellers.show');
        
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/{product}', [AdminController::class, 'showProduct'])->name('products.show');
        Route::patch('/products/{product}/toggle-status', [AdminController::class, 'toggleProductStatus'])->name('products.toggle-status');
        Route::delete('/products/{product}', [AdminController::class, 'deleteProduct'])->name('products.delete');
        
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/{order}', [AdminController::class, 'showOrder'])->name('orders.show');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.update-status');
        
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
        Route::get('/analytics', [AdminController::class, 'analytics'])->name('analytics');
    });
});
