<?php

use App\Http\Controllers\Admin\PriceListController;
use App\Http\Controllers\Admin\PriceListsController;
use Illuminate\Support\Facades\Route;

Route::prefix('price-list')->name('price-list.')->group(function () {
    Route::get('/', [PriceListController::class, 'index'])->name('index');
    Route::get('/create', [PriceListController::class, 'create'])->name('create');
    Route::post('/', [PriceListController::class, 'store'])->name('store');
    Route::get('/{priceList}/edit', [PriceListController::class, 'edit'])->name('edit');
    Route::put('/{priceList}', [PriceListController::class, 'update'])->name('update');
    Route::delete('/{priceList}', [PriceListController::class, 'destroy'])->name('destroy');

    // Extended endpoints handled by PriceListsController (matrix, bulk, details, meta)
    Route::post('/bulk', [PriceListsController::class, 'bulkUpdate'])->name('bulk');
    Route::get('/{id}/details', [PriceListsController::class, 'details'])->name('details');
    Route::post('/{id}/meta', [PriceListsController::class, 'updateMeta'])->name('meta');
});
