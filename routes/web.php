<?php

use App\Http\Controllers\Frontend\PageController;
use App\Http\Controllers\Api\PriceListController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\Payments\GarantiPaymentController;
use App\Http\Controllers\Reservations\ReservationVoucherController;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/test', static function() {
    $service = app(App\Services\Products\ProductService::class);
    $categories = $service->getCategoriesWithProducts();
    $products = $service->getAllActiveProducts();
    return response()->json([
        'categories_count' => $categories->count(),
        'products_count' => $products->count(),
        'categories' => $categories->toArray(),
        'products' => $products->toArray()
    ]);
});

Route::get('/support', [PageController::class, 'support'])->name('support');
Route::get('/locale/{locale}', [App\Http\Controllers\LocaleController::class, 'switchLocale'])->name('locale.switch');
Route::get('/currency/{currency}', [App\Http\Controllers\LocaleController::class, 'switchCurrency'])->name('currency.switch');



Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    Volt::route('settings/api-tokens', 'api-tokens')->name('settings.api-tokens');
});

require __DIR__.'/auth.php';
require __DIR__.'/admin_routes/index.php';
require __DIR__.'/agency_routes/index.php';
require __DIR__.'/customer_routes/index.php';
require __DIR__.'/employee_routes/index.php';
require __DIR__.'/taxi_provider_routes/index.php';

// Payment routes (Garanti)
Route::post('/payment/3d/form', [GarantiPaymentController::class, 'init3d'])->name('payment.3d.form');
Route::match(['GET','POST'], '/payment/3d/response', [\App\Http\Controllers\Api\PaymentController::class, 'handle3DResponse'])
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class])
    ->name('payment.3d.response');

// Reservation voucher (PDF)
Route::get('/reservations/{id}/voucher', [ReservationVoucherController::class, 'show'])->name('reservations.voucher');

// Dynamic CMS pages (must be last, with exclusions for app routes)
Route::get('/{slug}', [PageController::class, 'show'])
    ->where('slug', '^(?!admin|settings|api|payment|reservations|locale|currency|login|register|password|email|up).*$')
    ->name('page.show');

