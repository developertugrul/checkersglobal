<?php

use App\Http\Controllers\Admin\Reservations\AdminReservationController;
use App\Http\Controllers\Admin\Reservations\AdminReservationRefundController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix' => 'reservations',
    'as' => 'reservations.',
], static function () {
    Route::get('/', [AdminReservationController::class, 'index'])->name('index');
    Route::get('/{id}', [AdminReservationController::class, 'show'])->name('show');
    Route::get('/{id}/details', [AdminReservationController::class, 'details'])->name('details');
    Route::delete('/{id}', [AdminReservationController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/refund', [AdminReservationRefundController::class, 'refund'])->name('refund');
});
