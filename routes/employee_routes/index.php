<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'employee',
    'as' => 'employee.',
    'middleware' => [
        'auth:sanctum',
        'verified',
        'check_user_type:employee'
    ]
], static function () {

    Route::view('dashboard', 'dashboard')->middleware(['auth', 'verified'])->name('dashboard');
    require_once __DIR__ . '/reservations/index.php';
    require_once __DIR__ . '/settings/index.php';
});
