<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\PendingFeesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Students
    Route::resource('students', StudentController::class);

    // Fee Structures (assigned per student)
    Route::get('students/{student}/fee-structures/create', [FeeStructureController::class, 'create'])
        ->name('fee_structures.create');
    Route::resource('fee-structures', FeeStructureController::class)
        ->except(['create', 'index'])
        ->parameters(['fee-structures' => 'fee_structure']);

    // Payments
    Route::get('payments/history', [FeePaymentController::class, 'index'])->name('payments.history');
    Route::resource('payments', FeePaymentController::class)
        ->only(['index', 'create', 'store', 'show', 'destroy'])
        ->parameters(['payments' => 'payment']);

    // Pending fees list
    Route::get('pending-fees', PendingFeesController::class)->name('pending.index');

    // Receipt printable view
    Route::get('receipts/{payment}', [ReceiptController::class, 'show'])->name('receipts.show');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
