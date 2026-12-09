<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FolioController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\HousekeepingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::resource('rooms', RoomController::class);
Route::resource('guests', GuestController::class);
Route::resource('reservations', ReservationController::class);

Route::controller(ReservationController::class)
    ->prefix('reservations/{reservation}')
    ->name('reservations.')
    ->group(function () {
        Route::post('confirm', 'confirm')->name('confirm');
        Route::post('check-in', 'checkIn')->name('check-in');
        Route::post('check-out', 'checkOut')->name('check-out');
        Route::post('cancel', 'cancel')->name('cancel');
    });

Route::prefix('folios/{folio}')->name('folios.')->group(function () {
    Route::get('/', [FolioController::class, 'show'])->name('show');
    Route::post('items', [FolioController::class, 'storeItem'])->name('items.store');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
});

Route::get('housekeeping', [HousekeepingController::class, 'index'])->name('housekeeping.index');
Route::patch('housekeeping/{task}/complete', [HousekeepingController::class, 'complete'])->name('housekeeping.complete');