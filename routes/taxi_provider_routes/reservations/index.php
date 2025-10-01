<?php

use App\Http\Controllers\TaxiProvider\Reservations\TaxiProviderReservationController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'reservations',
    'as' => 'reservations.',
], static function () {
    Route::get('/', [TaxiProviderReservationController::class, 'index'])->name('index');
    Route::post('/{id}/accept', [TaxiProviderReservationController::class, 'accept'])->name('accept');
    Route::post('/{id}/reject', [TaxiProviderReservationController::class, 'reject'])->name('reject');
});
