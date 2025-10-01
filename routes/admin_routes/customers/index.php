<?php
use App\Livewire\Admin\Customers\CustomerList;
use App\Livewire\Admin\Customers\CustomerCreate;
use App\Livewire\Admin\Customers\CustomerEdit;
use Illuminate\Support\Facades\Route;

Route::prefix('customers')->name('customers.')->group(function () {
    Route::get('/', CustomerList::class)->name('index');
    Route::get('/create', CustomerCreate::class)->name('create');
    Route::get('/{id}/edit', CustomerEdit::class)->name('edit');
});
