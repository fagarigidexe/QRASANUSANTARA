<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/beranda', [MenuController::class, 'beranda'])->name('beranda');

Route::post('/set-payment-method', [PaymentMethodController::class, 'setPaymentMethod'])->name('payment.set');
Route::get('/clear-payment-method', [PaymentMethodController::class, 'clearPaymentMethod'])->name('payment.clear');
Route::get('/api/payment-method', [OrderController::class, 'getSessionPaymentMethod'])->name('api.payment-method');

Route::get('/qris', function () {
    return redirect()->route('beranda');
})->name('qris');

Route::get('/cash', function () {
    return redirect()->route('beranda');
})->name('cash');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ORDER API ROUTES
|--------------------------------------------------------------------------
*/
Route::post('/api/orders', [OrderController::class, 'create'])->name('api.orders.create');
Route::post('/api/orders/{order}/complete-payment', [OrderController::class, 'completePayment'])->name('api.orders.complete-payment');
Route::post('/api/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('api.orders.cancel');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Kasir actions: update stock and accept orders
    Route::post('/kasir/menu/{menu}/stock', [DashboardController::class, 'updateStock'])->name('kasir.menu.updateStock');
    Route::post('/kasir/orders/{order}/accept', [DashboardController::class, 'acceptOrder'])->name('kasir.orders.accept');

    // Orders management for kasir
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

    // Admin Menu Management
    Route::middleware(['auth', 'admin'])->prefix('admin/menu')->name('admin.menu.')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('/create', [MenuController::class, 'create'])->name('create');
        Route::post('/', [MenuController::class, 'store'])->name('store');
        Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
        Route::patch('/{menu}', [MenuController::class, 'update'])->name('update');
        Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
        Route::patch('/{menu}/toggle-featured', [MenuController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::patch('/{menu}/toggle-active', [MenuController::class, 'toggleActive'])->name('toggle-active');
    });

    Route::get('/menu-management', function () {
        if (! auth()->user() || auth()->user()->role !== 'admin') {
            abort(403);
        }

        return redirect()->route('admin.menu.index');
    })->name('menu-management');

    Route::get('/pesanan', function () {
        if (! auth()->user() || auth()->user()->role !== 'kasir') {
            abort(403);
        }

        return "Kasir";
    })->name('pesanan');
});
