<?php

use App\Http\Controllers\Agency\Reservations\AgencyReservationController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'reservations',
    'as' => 'reservations.',
], static function () {
    Route::get('/', [AgencyReservationController::class, 'index'])->name('index');
    Route::get('/{id}', [AgencyReservationController::class, 'show'])->name('show');
});
