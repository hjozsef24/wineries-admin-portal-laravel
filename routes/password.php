<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use Illuminate\Support\Facades\Route;

// Forgotten password
Route::get('elfelejtett-jelszo', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('elfelejtett-jelszo', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Reset password
Route::get('jelszo-visszaallitas/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('jelszo-visszaallitas', [ResetPasswordController::class, 'reset'])->name('password.update');

// Fix for GET access to reset without token
Route::match(['get'], '/jelszo-visszaallitas', function () {
    abort(404);
});
