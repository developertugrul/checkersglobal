<?php

use App\Http\Controllers\Admin\Settings\AdminGeneralSettingController;
use App\Http\Controllers\Admin\Settings\DepartmentController;
use App\Http\Controllers\Admin\Settings\PromoCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('general', [AdminGeneralSettingController::class, 'generalSetting'])->name('general');

    // Site Settings (logo, emails, phones, socials, slogan)
    Route::get('site', [\App\Http\Controllers\Admin\SiteSettingsController::class, 'edit'])->name('site');
    Route::put('site', [\App\Http\Controllers\Admin\SiteSettingsController::class, 'update'])->name('site.update');

    Route::prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::get('/{department}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::put('/{department}', [DepartmentController::class, 'update'])->name('update');
        Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('promo-codes')->name('promo-codes.')->group(function () {
        Route::get('/', [PromoCodeController::class, 'index'])->name('index');
        Route::get('/create', [PromoCodeController::class, 'create'])->name('create');
        Route::post('/', [PromoCodeController::class, 'store'])->name('store');
        Route::get('/{promoCode}/edit', [PromoCodeController::class, 'edit'])->name('edit');
        Route::get('/{promoCode}/details', [PromoCodeController::class, 'details'])->name('details');
        Route::put('/{promoCode}', [PromoCodeController::class, 'update'])->name('update');
        Route::delete('/{promoCode}', [PromoCodeController::class, 'destroy'])->name('destroy');
        Route::post('/{promoCode}/toggle', [PromoCodeController::class, 'toggle'])->name('toggle');
    });
});
