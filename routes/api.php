<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Invoices\InvoiceController;
use App\Http\Controllers\Api\Notifications\NotificationController;
use Illuminate\Support\Facades\Route;
use Ramsey\Uuid\Validator\GenericValidator;

Route::pattern('action', '^[a-zA-Z]+$');
Route::pattern('uuid', (new GenericValidator)->getPattern());

Route::get('/notification/hook/{action}/{uuid}', [NotificationController::class, 'hook'])
    ->name('notification.hook');

Route::prefix('invoices')->group(function () {
    Route::get('/', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/{uuid}', [InvoiceController::class, 'show'])->name('invoices.index');
    Route::post('/', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::post('/send', [InvoiceController::class, 'send'])->name('invoices.send');
});
