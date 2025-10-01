<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\VehicleTypesController;
use App\Http\Controllers\Admin\VehicleTypeCategoriesController;

Route::prefix('vehicle-types')->name('vehicle-types.')->group(function () {
    Route::get('/', [VehicleTypesController::class, 'index'])->name('index');
    Route::get('/create', [VehicleTypesController::class, 'create'])->name('create');
    Route::post('/create', [VehicleTypesController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [VehicleTypesController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [VehicleTypesController::class, 'update'])->name('update');
    Route::delete('/{id}', [VehicleTypesController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/photos', [VehicleTypesController::class, 'photos'])->name('photos');
    Route::post('/{id}/photos', [VehicleTypesController::class, 'storePhoto'])->name('photos.store');
    Route::delete('/{id}/photos/{photoId}', [VehicleTypesController::class, 'deletePhoto'])->name('photos.delete');
    Route::post('/{id}/gallery', [VehicleTypesController::class, 'storeGallery'])->name('gallery.store');
    Route::delete('/{id}/gallery/{galleryId}', [VehicleTypesController::class, 'deleteGalleryPhoto'])->name('gallery.delete');
    Route::get('/{id}/details', [VehicleTypesController::class, 'details'])->name('details');
    Route::post('/vehicle/{vehicleId}/toggle-availability', [VehicleTypesController::class, 'toggleVehicleAvailability'])->name('vehicle.toggle');
});

// Vehicle Type Categories CRUD
Route::prefix('vehicle-type-categories')->name('vehicle-type-categories.')->group(function () {
    Route::get('/', [VehicleTypeCategoriesController::class, 'index'])->name('index');
    Route::get('/create', [VehicleTypeCategoriesController::class, 'create'])->name('create');
    Route::post('/', [VehicleTypeCategoriesController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [VehicleTypeCategoriesController::class, 'edit'])->name('edit');
    Route::put('/{id}', [VehicleTypeCategoriesController::class, 'update'])->name('update');
    Route::delete('/{id}', [VehicleTypeCategoriesController::class, 'destroy'])->name('destroy');
});

