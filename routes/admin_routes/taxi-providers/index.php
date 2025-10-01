<?php

use App\Http\Controllers\Admin\TaxiProviderController;
use Illuminate\Support\Facades\Route;

Route::prefix('taxi-providers')->name('taxi-providers.')->group(function () {
    Route::get('/', [TaxiProviderController::class, 'index'])->name('index');
    Route::get('/create', [TaxiProviderController::class, 'create'])->name('create');
    Route::post('/', [TaxiProviderController::class, 'store'])->name('store');
    Route::get('/{taxiProvider}', [TaxiProviderController::class, 'show'])->name('show');
    Route::get('/{taxiProvider}/edit', [TaxiProviderController::class, 'edit'])->name('edit');
    Route::put('/{taxiProvider}', [TaxiProviderController::class, 'update'])->name('update');
    Route::delete('/{taxiProvider}', [TaxiProviderController::class, 'destroy'])->name('destroy');
    Route::patch('/{taxiProvider}/toggle-status', [TaxiProviderController::class, 'toggleStatus'])->name('toggle-status');
    Route::patch('/{taxiProvider}/approve', [TaxiProviderController::class, 'approve'])->name('approve');
    Route::get('/{taxiProvider}/details', [TaxiProviderController::class, 'details'])->name('details');
});
