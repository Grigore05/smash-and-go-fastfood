<?php

use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\ProductManagementController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentWebhookController;

Route::get('/', [MenuController::class, 'index'])->name('menu.index');

Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])->name('orders.show');

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user && in_array($user->role, ['admin', 'kitchen'], true)) {
        return redirect()->route('admin.orders.index');
    }

    return redirect()->route('menu.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin,kitchen'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
        Route::patch('/orders/{order}/status', [OrderManagementController::class, 'updateStatus'])->name('orders.status');

        Route::middleware('role:admin')->group(function () {
            Route::get('/products', [ProductManagementController::class, 'index'])->name('products.index');
            Route::post('/products', [ProductManagementController::class, 'store'])->name('products.store');
            Route::patch('/products/{product}/toggle', [ProductManagementController::class, 'toggleAvailability'])->name('products.toggle');
        });
    });

Route::get('/orders/{orderNumber}/pay', [PaymentController::class, 'checkout'])->name('orders.pay');
Route::post('/webhooks/payment', [PaymentWebhookController::class, 'handle'])->name('webhooks.payment');

require __DIR__.'/auth.php';