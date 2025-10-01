<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'taxi-provider',
    'as' => 'taxi_provider.',
    'middleware' => [
        'auth',
        'verified',
        'check_user_type:taxi_provider',
        'ensure_provider_setup',
        'ensure_provider_approved'
    ]
], static function () {

    Route::view('dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
    require_once __DIR__ . '/reservations/index.php';
    require_once __DIR__ . '/settings/index.php';
    Route::view('waiting', 'taxi_provider.waiting')->name('waiting');
    require_once __DIR__ . '/prices/index.php';
});
