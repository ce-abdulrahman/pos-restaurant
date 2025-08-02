<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\Menu\CategoryController;
use App\Http\Controllers\Menu\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TableController;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    //Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Menu management (managers and cashiers)
    Route::middleware('role')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('products',  ProductController::class);
    });

    // Table & Order (waiter & cashier)
    Route::middleware('role')->group(function () {
        Route::resource('tables',  TableController::class);
        Route::resource('orders',  OrderController::class);
    });

    // Payments (cashier)
    Route::middleware('role')->group(function () {
        Route::resource('payments', PaymentController::class);
    });

    // Reports & Settings (manager only)
    Route::middleware('role')->group(function () {
        Route::resource('reports',  ReportController::class)->only(['index']);
        Route::resource('settings', SettingsController::class);
    });
});

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');
    // … other routes …
});

Route::middleware(['auth'])->group(function() {
    Route::get('reports',   [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
});

Route::middleware(['auth'])->group(function(){
  Route::get('kitchen', [KitchenController::class,'index']);
  Route::post('kitchen/complete/{order}', [KitchenController::class,'complete']);
});
