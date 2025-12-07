<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // === DASHBOARD (GUNAKAN CONTROLLER) ===
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // === PROFILE ===
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // === EXPORT PDF ===
    Route::get('/dashboard/export/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.export.pdf');

    // === TRANSACTIONS ===
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::delete('/transactions', [TransactionController::class, 'destroyAll'])->name('transactions.destroyAll');
    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');

    // === BUDGET (GUNAKAN RESOURCE ATAU CUSTOM, TIDAK KEDUANYA) ===
    Route::resource('budget', BudgetController::class);
    // Atau hapus line di atas dan gunakan yang custom di bawah ini jika perlu custom
    // Jika butuh custom route name, tambahkan seperti ini:
    // Route::get('/budget/{budget}/report', [BudgetController::class, 'report'])->name('budget.report');
});

require __DIR__ . '/auth.php';
