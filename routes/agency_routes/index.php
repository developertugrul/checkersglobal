<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'agency',
    'as' => 'agency.',
    'middleware' => [
        'auth',
        'verified',
        'check_user_type:agency',
        'ensure_agency_setup',
        'ensure_agency_approved'
    ]
], static function () {

    Route::view('dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
    Route::view('waiting', 'agency.waiting')->name('waiting');
    require_once __DIR__ . '/reservations/index.php';
    require_once __DIR__ . '/settings/index.php';
    require_once __DIR__ . '/wallet/index.php';
    require_once __DIR__ . '/referrals/index.php';
    require_once __DIR__ . '/referrals/commissions.php';
});
