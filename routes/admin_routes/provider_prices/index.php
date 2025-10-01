<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Provider\ProviderPriceChangesController;

Route::prefix('provider-prices')->name('provider-prices.')->group(function () {
    Route::get('/changes', [ProviderPriceChangesController::class, 'index'])->name('changes');
    Route::post('/bulk', [ProviderPriceChangesController::class, 'bulkUpdate'])->name('bulk');
    Route::get('/{combo}/details', [ProviderPriceChangesController::class, 'details'])->name('details');
});


