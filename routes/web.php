<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

// ─── Auth routes (guest only) ──────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// ─── Logout ────────────────────────────────────────────────────────────────
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Protected routes (auth required) ─────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // ─── Admin Only Routes ──────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        // Users CRUD
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        
        // Category CRUD
        Route::get('/category', [\App\Http\Controllers\CategoryController::class, 'index'])->name('category.index');
        Route::post('/category', [\App\Http\Controllers\CategoryController::class, 'store'])->name('category.store');
        Route::put('/category/{category}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('category.destroy');

        // Products CRUD
        Route::get('/products', [\App\Http\Controllers\ProductController::class, 'index'])->name('products.index');
        Route::post('/products', [\App\Http\Controllers\ProductController::class, 'store'])->name('products.store');
        Route::put('/products/{product}', [\App\Http\Controllers\ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [\App\Http\Controllers\ProductController::class, 'destroy'])->name('products.destroy');

        // Setting
        Route::get('/setting', [\App\Http\Controllers\SettingController::class, 'index'])->name('setting');
        Route::post('/setting', [\App\Http\Controllers\SettingController::class, 'update'])->name('setting.update');
    });

    // ─── Shared / Cashier Routes ────────────────────────────────────────────
    Route::get('/transaction', [\App\Http\Controllers\TransactionController::class, 'index'])->name('transaction');
    Route::get('/transaction/export', [\App\Http\Controllers\TransactionController::class, 'export'])->name('transaction.export');
    Route::get('/transaction/{id}', [\App\Http\Controllers\TransactionController::class, 'show'])->name('transaction.show');
    Route::post('/pos/checkout', [\App\Http\Controllers\TransactionController::class, 'store'])->name('pos.checkout');
    Route::get('/pos', [\App\Http\Controllers\PosController::class, 'index'])->name('pos');
    Route::get('/pos/products', [\App\Http\Controllers\PosController::class, 'getProducts'])->name('pos.products');
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [\App\Http\Controllers\ProfileController::class, 'updateDetails'])->name('profile.updateDetails');
    Route::post('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
});
