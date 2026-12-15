<?php

use App\Http\Controllers\AttendanceCheckInController;
use App\Http\Controllers\DemoLoginController;
use App\Http\Controllers\ExpenseReceiptController;
use App\Http\Controllers\InvoiceDocumentController;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Support\Facades\Route;

if (config('demo.enabled')) {
    Route::view('/', 'site.home')->name('site.home');
    Route::view('/features', 'site.features')->name('site.features');
    Route::post('/demo', DemoLoginController::class)->middleware('throttle:20,1')->name('demo.login');
}

Route::get('/attendance/check-in', [AttendanceCheckInController::class, 'create'])
    ->middleware('signed:relative')
    ->name('attendance.check-in.create');

Route::post('/attendance/check-in', [AttendanceCheckInController::class, 'store'])
    ->middleware(['signed:relative', 'throttle:attendance-check-in'])
    ->name('attendance.check-in.store');

Route::middleware([Authenticate::class])
    ->group(function (): void {
        Route::get('/expenses/{expense}/receipt/preview', [ExpenseReceiptController::class, 'preview'])
            ->name('expenses.receipts.preview');

        Route::get('/expenses/{expense}/receipt/download', [ExpenseReceiptController::class, 'download'])
            ->name('expenses.receipts.download');

        Route::get('/invoices/{invoice}/preview', [InvoiceDocumentController::class, 'preview'])
            ->name('invoices.preview');

        Route::get('/invoices/{invoice}/download', [InvoiceDocumentController::class, 'download'])
            ->name('invoices.download');
    });
