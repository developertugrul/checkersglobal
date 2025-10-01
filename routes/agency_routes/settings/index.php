<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agency\Settings\AgencySettingsController;

Route::group([
    'prefix' => 'settings',
    'as' => 'settings.',
], static function () {
    Route::get('/company', [AgencySettingsController::class, 'company'])->name('company');
    Route::put('/company', [AgencySettingsController::class, 'updateCompany'])->name('company.update');
});
