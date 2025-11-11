<?php

use App\Http\Controllers\AdminApprovalController;
use Illuminate\Support\Facades\Route;

Route::get('/admin-jovahagyas/{token}', [AdminApprovalController::class, 'showApprovalForm'])
    ->name('admin.approve.form');

Route::post('/admin-jovahagyas/{token}', [AdminApprovalController::class, 'handleApproval'])
    ->name('admin.approve.handle');
