<?php

use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'admin',
    'as' => 'admin.',
    'middleware' => [
        'auth',
        'verified',
        'check_user_type:admin'
    ]
], static function () {

    Route::view('dashboard', 'dashboard')->name('dashboard');
    require_once __DIR__ . '/agencies/index.php';
    require_once __DIR__ . '/customers/index.php';
    require_once __DIR__ . '/destinations/index.php';
    require_once __DIR__ . '/individual_customers/index.php';
    require_once __DIR__ . '/price_list/index.php';
    require_once __DIR__ . '/products/index.php';
    require_once __DIR__ . '/reservations/index.php';
    // CMS Pages
    if (is_file(__DIR__ . '/pages/index.php')) {
        require_once __DIR__ . '/pages/index.php';
    }
    require_once __DIR__ . '/provider_prices/index.php';
    require_once __DIR__ . '/settings/index.php';
    require_once __DIR__ . '/taxi-providers/index.php';
    require_once __DIR__ . '/users/index.php';
    require_once __DIR__ . '/vehicle_types/index.php';
    require_once __DIR__ . '/vehicles/index.php';
});
