<?php
use App\Livewire\Admin\Products\ProductList;
use App\Livewire\Admin\Products\ProductCreate;
use App\Livewire\Admin\Products\ProductEdit;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\ProductCategoriesController;

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductsController::class, 'index'])->name('index');
    Route::get('/create', [ProductsController::class, 'create'])->name('create');
    Route::post('/create', [ProductsController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProductsController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [ProductsController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductsController::class, 'destroy'])->name('destroy');
});

Route::prefix('product-categories')->name('product-categories.')->group(function () {
    Route::get('/', [ProductCategoriesController::class, 'index'])->name('index');
    Route::get('/create', [ProductCategoriesController::class, 'create'])->name('create');
    Route::post('/create', [ProductCategoriesController::class, 'store'])->name('store');
    Route::get('/{id}/edit', [ProductCategoriesController::class, 'edit'])->name('edit');
    Route::post('/{id}/update', [ProductCategoriesController::class, 'update'])->name('update');
    Route::delete('/{id}', [ProductCategoriesController::class, 'destroy'])->name('destroy');
});
