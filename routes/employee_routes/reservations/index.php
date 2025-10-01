<?php

use App\Http\Controllers\Admin\Reservations\AdminReservationController;
use App\Http\Controllers\Employee\Reservations\EmployeeReservationController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'reservations',
    'as' => 'reservations.',
], static function () {
    Route::get('/', [EmployeeReservationController::class, 'index'])->name('index');
});
