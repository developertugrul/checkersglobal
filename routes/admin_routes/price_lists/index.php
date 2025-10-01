<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PriceListsController;

Route::prefix('price-lists')->name('price-lists.')->group(function () {
    Route::get('/', [PriceListsController::class, 'index'])->name('index');
    Route::post('/', [PriceListsController::class, 'store'])->name('store');
    Route::post('/bulk', [PriceListsController::class, 'bulkUpdate'])->name('bulk');
    Route::get('/{id}/details', [PriceListsController::class, 'details'])->name('details');
    Route::post('/{id}/meta', [PriceListsController::class, 'updateMeta'])->name('meta');
});


