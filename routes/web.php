<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/table/{table}/order', [CustomerController::class, 'order'])->name('customer.order');
Route::post('/order/review', [CustomerController::class, 'reviewOrder'])->name('customer.review');
Route::get('/order/review', [CustomerController::class, 'showReview'])->name('customer.review.show');
Route::post('/order/submit', [CustomerController::class, 'submitOrder'])->name('customer.submit');
Route::get('/order/success/{order}', [CustomerController::class, 'success'])->name('customer.success');
Route::get('/order/status/{order}', [CustomerController::class, 'checkStatus'])->name('customer.status');


// Route untuk melihat pesanan berdasarkan session
Route::get('/my-orders', [CustomerController::class, 'myOrders'])->name('customer.my-orders');
// Route untuk menghapus pesanan
Route::delete('/my-orders/{order}', [CustomerController::class, 'destroy'])
    ->name('customer.order.delete');

Route::get('/customer/check-active-orders/{table}', [CustomerController::class, 'checkActiveOrders'])->name('customer.check-active-orders');
Route::get('/customer/table/{table}/status', [CustomerController::class, 'checkTableStatus'])->name('customer.table-status');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('menus', MenuController::class);
    
    // PERBAIKI ROUTE TABLES DI SINI
    Route::resource('tables', TableController::class)->except(['show', 'edit', 'update']);
    
    // Pastikan route reset-status menggunakan nama yang konsisten
    Route::post('/tables/reset-status', [TableController::class, 'resetStatus'])
        ->name('tables.reset-status'); // Hapus 'admin.' karena sudah ada prefix name
    
    Route::post('tables/{table}/regenerate-qr', [TableController::class, 'regenerate'])->name('tables.regenerate');
    Route::get('tables/{table}/download-qr', [TableController::class, 'downloadQr'])->name('tables.download');
    Route::get('tables/download-all-qr', [TableController::class, 'downloadAllQr'])->name('tables.download-all');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('orders/{order}/receipt-data', [OrderController::class, 'getReceiptData'])->name('orders.receipt-data');
    Route::get('orders/{order}/kitchen-receipt-data', [OrderController::class, 'getKitchenReceiptData'])
    ->name('orders.kitchen-receipt-data');

    Route::patch('orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])
        ->name('orders.update-payment-status');
    Route::patch('orders/{order}/reset-payment', [OrderController::class, 'resetPayment'])
        ->name('orders.reset-payment');

    Route::patch('orders/{order}/update-order-status', [OrderController::class, 'updateOrderStatus'])
        ->name('orders.update-order-status');

    Route::post('orders/reset-today', [OrderController::class, 'resetTodayOrders'])
        ->name('orders.reset-today');
    Route::get('export-today', [OrderController::class, 'downloadTodayExport'])
        ->name('orders.export-today');
});