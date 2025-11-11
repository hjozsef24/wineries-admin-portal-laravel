<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminSettingsController extends Controller
{
    public function showDashboard()
    {
        return view("admin.dashboard");
    }

    public function showSettingsPage()
    {
        $currentUserId = Auth::id();
        return view("admin.settings", compact('currentUserId'));
    }
}
