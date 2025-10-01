<?php

use App\Http\Controllers\Agency\Referrals\AgencyReferralController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'referrals',
    'as' => 'referrals.',
], static function () {
    Route::get('/', [AgencyReferralController::class, 'index'])->name('index');
});


