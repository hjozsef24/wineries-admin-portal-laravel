<?php

use App\Http\Controllers\NotFoundController;
use Illuminate\Support\Facades\Route;

Route::fallback([NotFoundController::class, 'index']);
