<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaxiProvider\Prices\TaxiProviderPriceController;

Route::group([
    'prefix' => 'prices',
    'as' => 'prices.',
], static function () {
    Route::get('/', [TaxiProviderPriceController::class, 'index'])->name('index');
    Route::post('/bulk', [TaxiProviderPriceController::class, 'bulkUpdate'])->name('bulk');
    Route::get('/{comboId}/details', [TaxiProviderPriceController::class, 'details'])->name('details');
});


