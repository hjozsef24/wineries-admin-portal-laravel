<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        $user = Auth::user();

        if ($user->role === 'superadmin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('profile.welcome');
    });
});
