<?php

use App\Http\Controllers\CallbackController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentTemplateController;
use App\Http\Controllers\ProviderController;
use App\Http\Middleware\VerifySaltEdgeCallback;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('customers.index');
});

// Customer routes
Route::resource('customers', CustomerController::class)->only([
    'index', 'create', 'store', 'show',
]);

// Payment routes
Route::resource('payments', PaymentController::class)->only([
    'index', 'create', 'store', 'show',
]);
Route::get('/payments/{payment}/duplicate', [PaymentController::class, 'duplicate'])->name('payments.duplicate');
Route::get('/payments/return', [PaymentController::class, 'return'])->name('payments.return');

// Provider routes
Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');

// Payment template routes
Route::get('/payment-templates', [PaymentTemplateController::class, 'index'])->name('payment-templates.index');
Route::get('/payment-templates/{identifier}', [PaymentTemplateController::class, 'show'])->name('payment-templates.show');

// Salt Edge callback routes (protected by signature verification middleware)
Route::middleware(['web', VerifySaltEdgeCallback::class])->prefix('callbacks')->group(function () {
    Route::post('/success', [CallbackController::class, 'success'])->name('callbacks.success');
    Route::post('/failure', [CallbackController::class, 'failure'])->name('callbacks.failure');
    Route::post('/notify', [CallbackController::class, 'notify'])->name('callbacks.notify');
});
