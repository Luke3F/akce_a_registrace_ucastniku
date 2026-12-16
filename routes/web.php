<?php

use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\EventCatalogController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Veřejná část
Route::get('/', [EventCatalogController::class, 'index'])->name('events.index');
Route::get('/akce/{event}', [EventCatalogController::class, 'show'])->name('events.show');
Route::post('/akce/{event}/registrace', [RegistrationController::class, 'store'])->name('registrations.store');

// Správa akcí (CRUD)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', EventController::class);
});
