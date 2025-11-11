<?php

use App\Http\Controllers\BasicDataController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FinalizingController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OpeningHoursController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\StatisticsController;
use App\Http\Controllers\WelcomePageController;
use Illuminate\Support\Facades\Route;

Route::prefix('profil')->middleware(['auth', 'winery'])->group(function () {

    // Welcome page
    Route::get('/', [WelcomePageController::class, 'index'])->name("profile.welcome");

    // Basic data
    Route::get('/alapadatok', [BasicDataController::class, 'index'])->name('profile.basicData.index');
    Route::post('/alapadatok', [BasicDataController::class, 'store'])->name('profile.basicData.store');

    // Location
    Route::get('/elhelyezkedes', [LocationController::class, 'index'])->name('profile.location.index');
    Route::post('/elhelyezkedes', [LocationController::class, 'store'])->name('profile.location.store');

    // Opening hours
    Route::get('/nyitvatartas', [OpeningHoursController::class, 'index'])->name('profile.openingHours.index');
    Route::post('/nyitvatartas', [OpeningHoursController::class, 'store'])->name('profile.openingHours.store');

    // Contact
    Route::get('/elerhetosegek', [ContactController::class, 'index'])->name('profile.contact.index');
    Route::post('/elerhetosegek', [ContactController::class, 'store'])->name('profile.contact.store');

    // Services
    Route::get('/szolgaltatasok', [ServicesController::class, 'index'])->name('profile.services.index');
    Route::post('/szolgaltatasok', [ServicesController::class, 'store'])->name('profile.services.store');

    // Statistics
    Route::get('/statisztikak', [StatisticsController::class, 'index'])->name('profile.statistics.index');
    Route::post('/statisztikak', [StatisticsController::class, 'store'])->name('profile.statistics.store');

    // Finalizing
    Route::get('/veglegesites', [FinalizingController::class, 'index'])->name('profile.finalizing.index');
    Route::post('/veglegesites', [FinalizingController::class, 'store'])->name('profile.finalizing.store');
});
