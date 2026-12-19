<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [SearchController::class, 'index'])->name('search');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Master Data
    Route::resource('members', MemberController::class);
    Route::patch('/members/{member}/toggle-status', [MemberController::class, 'toggleStatus'])
        ->name('members.toggle-status');
    Route::redirect('/Member', '/members');

    Route::resource('categories', CategoryController::class);

    Route::resource('products', ProductController::class);
    Route::patch('/products/{product}/adjust-stock', [ProductController::class, 'adjustStock'])
        ->name('products.adjust-stock');

    Route::resource('users', UserController::class);

    // Transactions
    Route::prefix('transactions')->name('transactions.')->group(function (): void {
        Route::get('/order', [OrderController::class, 'create'])->name('order');
        Route::post('/order', [OrderController::class, 'store'])->name('order.store');
        Route::get('/history', [OrderController::class, 'index'])->name('history');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/receipt', [OrderController::class, 'receipt'])->name('receipt');
        Route::patch('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function (): void {
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
        Route::get('/products', [ReportController::class, 'products'])->name('products');
        Route::get('/members', [ReportController::class, 'members'])->name('members');
    });
});
