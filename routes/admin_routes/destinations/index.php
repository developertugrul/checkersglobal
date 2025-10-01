<?php

use App\Http\Controllers\Admin\DestinationController;
use Illuminate\Support\Facades\Route;

Route::prefix('destinations')->name('destinations.')->group(function () {
    Route::get('/', [DestinationController::class, 'index'])->name('index');
    Route::get('/nominatim', [DestinationController::class, 'nominatim'])->name('nominatim');
    Route::get('/create', [DestinationController::class, 'create'])->name('create');
    Route::post('/', [DestinationController::class, 'store'])->name('store');
    Route::get('/{destination}', [DestinationController::class, 'show'])->name('show');
    Route::get('/{destination}/edit', [DestinationController::class, 'edit'])->name('edit');
    Route::put('/{destination}', [DestinationController::class, 'update'])->name('update');
    Route::delete('/{destination}', [DestinationController::class, 'destroy'])->name('destroy');
});
