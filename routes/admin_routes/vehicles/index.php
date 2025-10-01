<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VehiclesController;

Route::prefix('vehicles')->name('vehicles.')->group(function () {
    Route::get('/', [VehiclesController::class, 'index'])->name('index');
    Route::get('/create', [VehiclesController::class, 'create'])->name('create');
    Route::post('/create', [VehiclesController::class, 'store'])->name('store');
    Route::get('/{id}/details', [VehiclesController::class, 'details'])->name('details');
    Route::get('/{id}', [VehiclesController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [VehiclesController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [VehiclesController::class, 'update'])->name('update');
    Route::delete('/{id}', [VehiclesController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/photos', [VehiclesController::class, 'photos'])->name('photos');
    Route::post('/{id}/photos', [VehiclesController::class, 'storePhotos'])->name('photos.store');
    Route::delete('/{id}/photos/{slot}', [VehiclesController::class, 'deletePhoto'])->name('photos.delete');
    Route::post('/{id}/toggle', [VehiclesController::class, 'toggleAvailability'])->name('toggle');
    Route::post('/{id}/assign-driver', [VehiclesController::class, 'assignDriver'])->name('assignDriver');
    Route::post('/{id}/unassign-driver', [VehiclesController::class, 'unassignDriver'])->name('unassignDriver');
});
