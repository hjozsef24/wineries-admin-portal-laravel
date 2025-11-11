<?php

use App\Http\Controllers\Admin\AdminBasicDataController;
use App\Http\Controllers\Admin\AdminChangePasswordController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminFinalizingController;
use App\Http\Controllers\Admin\AdminLocationController;
use App\Http\Controllers\Admin\AdminOpeningHoursController;
use App\Http\Controllers\Admin\AdminServicesController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminStatisticsController;
use App\Http\Controllers\Admin\AdminSuperAdminController;
use App\Http\Controllers\Admin\AdminWineriesController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth', 'superadmin'])->group(function () {
    Route::name('admin.')
        ->group(function () {
            Route::get('/', [AdminSettingsController::class, 'showDashboard'])
                ->name('dashboard');

            Route::get('/beallitasok', [AdminSettingsController::class, 'showSettingsPage'])
                ->name('settings');

            Route::post('/jelszo-megvaltoztatasa', [AdminChangePasswordController::class, 'update'])
                ->name('password.update');

            Route::resource('superadmins', AdminSuperAdminController::class)
                ->only(['index', 'store', 'destroy'])
                ->names('superadmins');
        });

    Route::prefix('boraszatok')
        ->name('admin.wineries.')
        ->group(function () {
            Route::get('/', [AdminWineriesController::class, 'index'])->name('index');
            Route::post('/', [AdminWineriesController::class, 'store'])->name('store');
            Route::get("/uj", [AdminWineriesController::class, 'create'])->name('create');
            Route::get('/{user}/szerkesztes', [AdminWineriesController::class, 'edit'])->name('edit');
            Route::delete('/{user}', [AdminWineriesController::class, 'destroy'])->name('destroy');
        });

    Route::prefix('boraszatok/{user}')
        ->name('admin.wineries.')
        ->group(function () {
            Route::post('/alapadatok', [AdminBasicDataController::class, 'update'])->name('basicData.update');
            Route::post('/elhelyezkedes', [AdminLocationController::class, 'update'])->name('location.update');
            Route::post('/nyitvatartas', [AdminOpeningHoursController::class, 'update'])->name('openingHours.update');
            Route::post('/elerhetosegek', [AdminContactController::class, 'update'])->name('contact.update');
            Route::post('/szolgaltatasok', [AdminServicesController::class, 'update'])->name('services.update');
            Route::post('/statisztikak', [AdminStatisticsController::class, 'update'])->name('statistics.update');
            Route::post('/veglegesites', [AdminFinalizingController::class, 'update'])->name('finalizing.update');
        });
});
