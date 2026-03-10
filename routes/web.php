<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RestaurantTableController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Route (Controller Version)
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class,'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('categories', CategoryController::class)->middleware('auth');

    Route::resource('customers', CustomerController::class);

    Route::resource('tables', RestaurantTableController::class);

    Route::resource('products', ProductController::class)->middleware('auth');

    Route::resource('orders',OrderController::class);

    Route::resource('payments', PaymentController::class);

    Route::post('/payments/store', [PaymentController::class,'store'])->name('payment.store');

    Route::put('/orders/{id}/status',[OrderController::class,'updateStatus'])
      ->name('orders.updateStatus');

      Route::get('/invoice/{id}',[OrderController::class,'invoice'])
      ->name('orders.invoice');

      Route::get('/sales-report',[ReportController::class,'salesReport'])
      ->name('sales.report');

});

require __DIR__.'/auth.php';
