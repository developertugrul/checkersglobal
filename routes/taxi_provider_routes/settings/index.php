<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaxiProvider\Settings\TaxiProviderSettingsController;

Route::group([
    'prefix' => 'settings',
    'as' => 'settings.',
], static function () {
    Route::get('/company', [TaxiProviderSettingsController::class, 'company'])->name('company');
    Route::put('/company', [TaxiProviderSettingsController::class, 'updateCompany'])->name('company.update');
});
