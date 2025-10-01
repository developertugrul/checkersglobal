<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'commissions',
    'as' => 'commissions.',
], static function () {
    Route::get('/', [\App\Http\Controllers\Agency\Commissions\AgencyCommissionController::class, 'index'])->name('index');
});


