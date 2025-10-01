<?php

use App\Http\Controllers\Agency\Wallet\AgencyWalletController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'wallet',
    'as' => 'wallet.',
], static function () {
    Route::get('/', [AgencyWalletController::class, 'index'])->name('index');
});


