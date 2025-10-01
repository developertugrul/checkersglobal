<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Customer\Reservations\CustomerReservationController;

Route::group([
    'prefix' => 'reservations',
    'as' => 'reservations.',
], static function () {
    Route::get('/', [CustomerReservationController::class, 'index'])->name('index');
    Route::get('/create', [CustomerReservationController::class, 'create'])->name('create');
    Route::post('/', [CustomerReservationController::class, 'store'])->name('store');
    Route::get('/history', [CustomerReservationController::class, 'history'])->name('history');
    Route::post('/{id}/cancel', [CustomerReservationController::class, 'requestCancel'])->name('cancel');
});
