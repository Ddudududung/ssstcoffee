<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IgEventController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');

// Public checkout + tracking
Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
Route::get('/menu/{menuItem}/klik/{channel}', [TrackingController::class, 'menuClick'])->name('menu.click');
Route::get('/merch/{product}/klik', [TrackingController::class, 'merchClick'])->name('merch.click');
Route::post('/webhook/payment', [PaymentWebhookController::class, 'handle'])->name('webhook.payment');

// Admin auth
Route::get('/admin/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:10,1'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->middleware('auth')->name('admin.logout');

// Admin panel
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('menu-items', MenuItemController::class)->except('show');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('ig-events', IgEventController::class)->except('show');
    Route::resource('outlets', OutletController::class)->except('show');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/shipping', [AdminOrderController::class, 'updateShipping'])->name('orders.shipping');
    Route::put('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
});
