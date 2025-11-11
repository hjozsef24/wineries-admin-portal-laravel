<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

// Login
Route::get('belepes', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('belepes', [LoginController::class, 'login']);

// Logout
Route::post('kijelentkezes', [LoginController::class, 'logout'])->name('logout');

// Registration
Route::get('regisztracio', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::get('sikeres-regisztracio', [RegisterController::class, 'successRegistration'])->name('register.success');
Route::post('regisztracio', [RegisterController::class, 'register']);
