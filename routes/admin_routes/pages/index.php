<?php

use Illuminate\Support\Facades\Route;

Route::group([
	'prefix' => 'pages',
	'as' => 'pages.'
], static function () {
	Route::get('/', [\App\Http\Controllers\Admin\PagesController::class, 'index'])->name('index');
	Route::get('/create', [\App\Http\Controllers\Admin\PagesController::class, 'create'])->name('create');
	Route::post('/', [\App\Http\Controllers\Admin\PagesController::class, 'store'])->name('store');
	Route::get('/{page}/edit', [\App\Http\Controllers\Admin\PagesController::class, 'edit'])->name('edit');
	Route::put('/{page}', [\App\Http\Controllers\Admin\PagesController::class, 'update'])->name('update');
	Route::delete('/{page}', [\App\Http\Controllers\Admin\PagesController::class, 'destroy'])->name('destroy');

	// Page details (blocks)
	Route::post('/{page}/details', [\App\Http\Controllers\Admin\PageDetailsController::class, 'store'])->name('details.store');
	Route::put('/details/{detail}', [\App\Http\Controllers\Admin\PageDetailsController::class, 'update'])->name('details.update');
	Route::delete('/details/{detail}', [\App\Http\Controllers\Admin\PageDetailsController::class, 'destroy'])->name('details.destroy');
});
