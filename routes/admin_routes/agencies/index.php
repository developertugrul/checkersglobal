<?php

use App\Http\Controllers\Admin\AgencyController;
use Illuminate\Support\Facades\Route;

Route::prefix('agencies')->name('agencies.')->group(function () {
    Route::get('/', [AgencyController::class, 'index'])->name('index');
    Route::get('/create', [AgencyController::class, 'create'])->name('create');
    Route::post('/', [AgencyController::class, 'store'])->name('store');
    Route::get('/{agency}', [AgencyController::class, 'show'])->name('show');
    Route::get('/{agency}/edit', [AgencyController::class, 'edit'])->name('edit');
    Route::put('/{agency}', [AgencyController::class, 'update'])->name('update');
    Route::delete('/{agency}', [AgencyController::class, 'destroy'])->name('destroy');
    Route::patch('/{agency}/toggle-status', [AgencyController::class, 'toggleStatus'])->name('toggle-status');
    Route::patch('/{agency}/approve', [AgencyController::class, 'approve'])->name('approve');
    Route::get('/{agency}/commissions', [\App\Http\Controllers\Admin\AgencyCommissionController::class, 'index'])->name('commissions');
});
