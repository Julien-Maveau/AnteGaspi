<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminStoreController;

// ── Public ──────────────────────────────────────────────────────
Route::get('/',                [HomeController::class, 'index'])->name('home');
Route::get('/lang/{locale}',   [HomeController::class, 'switchLang'])->name('lang.switch');

Route::get('/login',           [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',          [AuthController::class, 'login']);
Route::post('/logout',         [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/support',         [SupportController::class, 'index'])->name('support');
Route::post('/support',        [SupportController::class, 'send'])->name('support.send');

// ── Authentifié ─────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard',   [DashboardController::class, 'index'])->name('dashboard');

    // Prédictions & Commandes
    Route::prefix('predictions')->name('predictions.')->group(function () {
        Route::get('/',                    [PredictionController::class, 'index'])->name('index');
        Route::get('/product/{product}',   [PredictionController::class, 'show'])->name('show');
        Route::post('/order',              [PredictionController::class, 'placeOrder'])->name('order');
        Route::get('/history',             [PredictionController::class, 'history'])->name('history');
    });

    // Stock
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/',                    [StockController::class, 'index'])->name('index');
        Route::get('/product/{product}',   [StockController::class, 'show'])->name('show');
        Route::post('/update/{stock}',     [StockController::class, 'update'])->name('update');
        Route::get('/orders',              [StockController::class, 'orders'])->name('orders');
    });

    // Calendrier
    Route::prefix('calendar')->name('calendar.')->group(function () {
        Route::get('/',        [CalendarController::class, 'index'])->name('index');
        Route::get('/events',  [CalendarController::class, 'events'])->name('events');
    });

    // Import CSV/Excel
    Route::prefix('import')->name('import.')->group(function () {
        Route::get('/',              [ImportController::class, 'index'])->name('index');
        Route::post('/products',     [ImportController::class, 'importProducts'])->name('products');
        Route::post('/sales',        [ImportController::class, 'importSales'])->name('sales');
        Route::post('/stock',        [ImportController::class, 'importStock'])->name('stock');
        Route::get('/template/{type}', [ImportController::class, 'downloadTemplate'])->name('template');
    });
});

// ── Admin & Super-Admin ──────────────────────────────────────────
Route::middleware(['auth', 'role:admin|super-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                                        fn() => redirect()->route('admin.users.index'));
    Route::resource('users',  AdminUserController::class);
    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');
    Route::resource('stores', AdminStoreController::class);
});

Route::middleware(['auth', 'role:super-admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/overview',       [AdminStoreController::class, 'overview'])->name('overview');
    Route::post('/assign-admin',  [AdminUserController::class, 'assignAdmin'])->name('assign-admin');
});
