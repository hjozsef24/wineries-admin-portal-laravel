<?php

use App\Http\Controllers\EventApplicationApprovalController;
use App\Http\Controllers\EventApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('esemeny')->middleware('auth')->group(function () {
    Route::get('{event}/jelentkezes', [EventApplicationController::class, 'create'])->name('eventApplication.create');
    Route::post('{event}/jelentkezes', [EventApplicationController::class, 'store'])->name('eventApplication.store');
});

Route::get('esemeny/jovahagyas/{token}', [EventApplicationApprovalController::class, 'showApprovalForm'])->name('eventApplication.approve');
Route::post('esemeny/jovahagyas/{token}', [EventApplicationApprovalController::class, 'handleApproval'])->name('eventApplication.handle');
